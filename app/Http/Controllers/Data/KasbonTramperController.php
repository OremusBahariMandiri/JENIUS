<?php

namespace App\Http\Controllers\Data;

use App\Helpers\IdGenerator;
use App\Http\Controllers\Controller;
use App\Models\Data\KasbonTramper;
use App\Models\Data\KasbonTramperItem;
use App\Models\Data\JoTramper;
use App\Models\Data\JoTramperItem;
use App\Models\Master\Area;
use App\Models\Master\Departemen;
use App\Models\Master\Branch;
use App\Models\Master\ReleaseTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\Data\LpjKasbonTramper;
use App\Models\Data\LpjTramper;
use App\Models\Data\LpjTramperItem;
use App\Traits\LogsActivity;

class KasbonTramperController extends Controller
{
    use LogsActivity;

    // ========================================
    // INDEX
    // ========================================

    public function index(Request $request)
    {
        try {
            $query = KasbonTramper::with(['joTramper.customer', 'joTramper.items', 'joTramper.pajakItems', 'departemen', 'cabang', 'release', 'items']);

            if ($request->filled('id_jo_tram')) {
                $query->where('id_jo_tram', $request->id_jo_tram);
            }
            if ($request->filled('id_md_dep')) {
                $query->where('id_md_dep', $request->id_md_dep);
            }
            if ($request->filled('id_md_cabang')) {
                $query->where('id_md_cabang', $request->id_md_cabang);
            }
            if ($request->filled('tgl_kasbon_from')) {
                $query->where('tgl_kasbon', '>=', $request->tgl_kasbon_from);
            }
            if ($request->filled('tgl_kasbon_to')) {
                $query->where('tgl_kasbon', '<=', $request->tgl_kasbon_to);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('id_kasbon_tram', 'like', "%{$search}%")
                        ->orWhere('note', 'like', "%{$search}%")
                        ->orWhereHas('joTramper', function ($q) use ($search) {
                            $q->where('no_jo_tram', 'like', "%{$search}%");
                        })
                        ->orWhereHas('departemen', function ($q) use ($search) {
                            $q->where('nama_dep', 'like', "%{$search}%");
                        })
                        ->orWhereHas('cabang', function ($q) use ($search) {
                            $q->where('nama_branch', 'like', "%{$search}%");
                        });
                });
            }

            $sortBy    = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $kasbonTrampers = $query->get();

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'data' => $kasbonTrampers]);
            }

            $joTrampers  = JoTramper::orderBy('no_jo_tram')->get();
            $departemens = Departemen::orderBy('nama_dep')->get();
            $cabangs     = Branch::orderBy('nama_branch')->get();
            $releases    = ReleaseTo::orderBy('id_md_release')->get();

            $currentFilters = [
                'id_jo_tram'      => $request->get('id_jo_tram', ''),
                'id_md_dep'       => $request->get('id_md_dep', ''),
                'id_md_cabang'    => $request->get('id_md_cabang', ''),
                'tgl_kasbon_from' => $request->get('tgl_kasbon_from', ''),
                'tgl_kasbon_to'   => $request->get('tgl_kasbon_to', ''),
            ];

            return view('data.kasbon-tramper.index', compact(
                'kasbonTrampers',
                'joTrampers',
                'departemens',
                'cabangs',
                'releases',
                'currentFilters'
            ));
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error retrieving kasbon trampers: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Error retrieving kasbon trampers: ' . $e->getMessage());
        }
    }

    // ========================================
    // CREATE
    // ========================================

    public function create()
    {
        $joTrampers      = JoTramper::with(['customer', 'port'])->orderBy('no_jo_tram')->get();
        $departemens     = Departemen::orderBy('nama_dep')->get();
        $cabangs         = Branch::orderBy('nama_branch')->get();
        $areas           = Area::orderBy('area')->get();
        $releases        = ReleaseTo::orderBy('id_md_release')->get();
        $previewNoKasbon = IdGenerator::generateCaNo('c03_kasbon_tram', 'id_kasbon_tram');

        return view('data.kasbon-tramper.create', compact(
            'joTrampers',
            'departemens',
            'cabangs',
            'areas',
            'releases',
            'previewNoKasbon'
        ));
    }

    // ========================================
    // STORE HEADER (Realtime Auto-save AJAX)
    // ========================================

    public function storeHeader(Request $request)
    {
        Log::info('=== KasbonTramper Store Header START ===', ['data' => $request->all()]);

        try {
            $validator = Validator::make($request->all(), [
                'id_jo_tram'        => 'required|exists:b03_jo_tram,id_jo_tram',
                'id_md_dep'         => 'required|exists:a08_md_dep,id_md_dep',
                'id_md_cabang'      => 'required|exists:a09_md_branch,id_md_branch',
                'id_md_area'        => 'nullable|exists:a03_md_area,id_md_area',
                'id_md_release'     => 'required|exists:a10_md_release_to,id_md_release',
                'tgl_kasbon'        => 'required|date',
                'tgl_release'       => 'nullable|date',
                'note'              => 'nullable|string',
                'priority'          => 'required|in:urgent,high,normal',
                'due_date'          => 'nullable|date_format:Y-m-d\TH:i',
                'ca_release_status' => 'nullable|in:pending,release',
                'ca_release_date'   => 'nullable|date',
            ], [
                'id_jo_tram.required'    => 'Job Order Tramper is required',
                'id_jo_tram.exists'      => 'Selected Job Order Tramper does not exist',
                'id_md_dep.required'     => 'Departemen is required',
                'id_md_cabang.required'  => 'Branch is required',
                'id_md_release.required' => 'Release To is required',
                'tgl_kasbon.required'    => 'Cash Advance Date is required',
                'priority.required'      => 'Priority is required',
            ]);

            if ($validator->fails()) {
                Log::error('KasbonTramper Header Validation Failed', ['errors' => $validator->errors()->toArray()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $idKasbonTram = IdGenerator::generateCaNo('c03_kasbon_tram', 'id_kasbon_tram');

            $lastKasbon = KasbonTramper::orderBy('id', 'desc')->first();
            $newNomor   = $lastKasbon ? $lastKasbon->nomor + 1 : 1;

            $caReleaseStatus = $request->ca_release_status ?: 'pending';

            $kasbonTramper = KasbonTramper::create([
                'id_kasbon_tram'    => $idKasbonTram,
                'id_jo_tram'        => $request->id_jo_tram,
                'id_md_dep'         => $request->id_md_dep,
                'id_md_cabang'      => $request->id_md_cabang,
                'id_md_area'        => $request->id_md_area ?: null,
                'id_md_release'     => $request->id_md_release,
                'nomor'             => $newNomor,
                'tgl_kasbon'        => $request->tgl_kasbon,
                'tgl_release'       => $request->tgl_release,
                'note'              => $request->note,
                'priority'          => $request->priority ?? 'normal',
                'due_date'          => $request->due_date ?: null,
                'ca_release_status' => $caReleaseStatus,
                'ca_release_date'   => $caReleaseStatus === 'release' ? $request->ca_release_date : null,
            ]);

            DB::commit();

            $kasbonTramper->load(['joTramper', 'departemen', 'cabang', 'area', 'release']);

            Log::info('KasbonTramper Header Created', ['id' => $kasbonTramper->id, 'id_kasbon_tram' => $idKasbonTram]);

            return response()->json([
                'success'      => true,
                'message'      => 'Kasbon Tramper header saved successfully',
                'redirect_url' => route('kasbon-tramper.edit', $kasbonTramper->id),
                'data' => [
                    'id'                => $kasbonTramper->id,
                    'id_kasbon_tram'    => $kasbonTramper->id_kasbon_tram,
                    'id_jo_tram'        => $kasbonTramper->id_jo_tram,
                    'id_md_dep'         => $kasbonTramper->id_md_dep,
                    'id_md_cabang'      => $kasbonTramper->id_md_cabang,
                    'id_md_release'     => $kasbonTramper->id_md_release,
                    'nomor'             => $kasbonTramper->nomor,
                    'tgl_kasbon'        => $kasbonTramper->tgl_kasbon,
                    'tgl_release'       => $kasbonTramper->tgl_release,
                    'note'              => $kasbonTramper->note,
                    'priority'          => $kasbonTramper->priority,
                    'due_date'          => $kasbonTramper->due_date,
                    'ca_release_status' => $kasbonTramper->ca_release_status,
                    'ca_release_date'   => $kasbonTramper->ca_release_date,
                    'joTramper'         => $kasbonTramper->joTramper,
                    'departemen'        => $kasbonTramper->departemen,
                    'cabang'            => $kasbonTramper->cabang,
                    'release'           => $kasbonTramper->release,
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('KasbonTramper Store Header Failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to save Kasbon Tramper header',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // UPDATE HEADER (Realtime Auto-save AJAX)
    // ========================================

    public function updateHeader(Request $request, $id)
    {
        Log::info('=== KasbonTramper Update Header START ===', ['id' => $id, 'data' => $request->all()]);

        try {
            $validator = Validator::make($request->all(), [
                'id_jo_tram'        => 'required|exists:b03_jo_tram,id_jo_tram',
                'id_md_dep'         => 'required|exists:a08_md_dep,id_md_dep',
                'id_md_cabang'      => 'required|exists:a09_md_branch,id_md_branch',
                'id_md_area'        => 'nullable|exists:a03_md_area,id_md_area',
                'id_md_release'     => 'required|exists:a10_md_release_to,id_md_release',
                'tgl_kasbon'        => 'required|date',
                'tgl_release'       => 'nullable|date',
                'note'              => 'nullable|string',
                'priority'          => 'required|in:urgent,high,normal',
                'due_date'          => 'nullable|date_format:Y-m-d\TH:i',
                'ca_release_status' => 'nullable|in:pending,release',
                'ca_release_date'   => 'nullable|date',
            ], [
                'id_jo_tram.required'    => 'Job Order Tramper is required',
                'id_md_dep.required'     => 'Departemen is required',
                'id_md_cabang.required'  => 'Branch is required',
                'id_md_release.required' => 'Release To is required',
                'tgl_kasbon.required'    => 'Cash Advance Date is required',
                'priority.required'      => 'Priority is required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $kasbonTramper = KasbonTramper::findOrFail($id);
            $caReleaseStatus = $request->ca_release_status ?: 'pending';

            $kasbonTramper->update([
                'id_jo_tram'        => $request->id_jo_tram,
                'id_md_dep'         => $request->id_md_dep,
                'id_md_cabang'      => $request->id_md_cabang,
                'id_md_area'        => $request->id_md_area ?: null,
                'id_md_release'     => $request->id_md_release,
                'tgl_kasbon'        => $request->tgl_kasbon,
                'tgl_release'       => $request->tgl_release,
                'note'              => $request->note,
                'priority'          => $request->priority,
                'due_date'          => $request->due_date ?: null,
                'ca_release_status' => $caReleaseStatus,
                'ca_release_date'   => $caReleaseStatus === 'release' ? ($request->ca_release_date ?: null) : null,
            ]);

            DB::commit();

            $kasbonTramper->load(['joTramper', 'departemen', 'cabang', 'area', 'release']);

            Log::info('KasbonTramper Header Updated', ['id' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Kasbon Tramper header updated successfully',
                'data'    => $kasbonTramper
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('KasbonTramper Update Header Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update Kasbon Tramper header',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    // ========================================
    // STORE ITEM (Realtime Auto-save AJAX)
    // ========================================

    public function storeItem(Request $request)
    {
        Log::info('=== KasbonTramper Store Item START ===', ['data' => $request->all()]);

        try {
            $validator = Validator::make($request->all(), [
                'id_kasbon_tram'  => 'required|exists:c03_kasbon_tram,id_kasbon_tram',
                'id_jo_tram_item' => 'required|exists:b04_jo_tram_item,id_jo_tram_item',
                'nilai_kasbon'    => 'required|numeric|min:0',
            ], [
                'id_kasbon_tram.required'  => 'Kasbon Tramper is required',
                'id_jo_tram_item.required' => 'Job Order Tramper Item is required',
                'nilai_kasbon.required'    => 'Advance Number Amount is required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            // ── FIX: CAST ke UNSIGNED agar MAX numerik, bukan lexicographic ──
            $maxId = DB::table('c04_kasbon_tram_item')
                ->lockForUpdate()
                ->selectRaw('MAX(CAST(id_kasbon_tram_item AS UNSIGNED)) as max_id')
                ->value('max_id');

            $newIdKasbonTramItem = (string) (((int) $maxId) + 1);

            $joTramItem  = JoTramperItem::find($request->id_jo_tram_item);
            $nilaiHpp    = $joTramItem ? (float) $joTramItem->hpp_ops : 0;
            $nilaiKasbon = (float) $request->nilai_kasbon;

            // ── Validasi budget: total semua kasbon untuk item ini ≤ HPP ──
            $totalPaidOther = KasbonTramperItem::where('id_jo_tram_item', $request->id_jo_tram_item)
                ->where('id_kasbon_tram', '!=', $request->id_kasbon_tram)
                ->whereNull('deleted_at')
                ->sum('nilai_kasbon');

            $maxAllowed = $nilaiHpp - (float) $totalPaidOther;

            if ($nilaiKasbon > $maxAllowed) {
                DB::rollBack();
                $invoiceTyp = $joTramItem?->invoice?->invoice_typ ?? $request->id_jo_tram_item;
                return response()->json([
                    'success'          => false,
                    'message'          => "CA amount for \"{$invoiceTyp}\" exceeds the remaining budget. "
                        . "Paid in other CAs: IDR " . number_format((float) $totalPaidOther, 2, ',', '.')
                        . ". Max allowed: IDR " . number_format($maxAllowed, 2, ',', '.'),
                    'max_allowed'      => $maxAllowed,
                    'total_paid_other' => (float) $totalPaidOther,
                ], 422);
            }

            $totalKasbon = $nilaiHpp - $nilaiKasbon;

            $item = KasbonTramperItem::create([
                'id_kasbon_tram_item' => $newIdKasbonTramItem,
                'id_kasbon_tram'      => $request->id_kasbon_tram,
                'id_jo_tram_item'     => $request->id_jo_tram_item,
                'nilai_hpp_tram_item' => $nilaiHpp,
                'nilai_kasbon'        => $nilaiKasbon,
                'total_kasbon'        => $totalKasbon,
            ]);

            $item->load('joTramperItem');

            DB::commit();

            Log::info('KasbonTramper Item Created', ['id' => $item->id, 'id_kasbon_tram_item' => $item->id_kasbon_tram_item]);

            return response()->json([
                'success' => true,
                'message' => 'Item added successfully',
                'data'    => [
                    'id'                  => $item->id,
                    'id_kasbon_tram_item' => $item->id_kasbon_tram_item,
                    'id_kasbon_tram'      => $item->id_kasbon_tram,
                    'id_jo_tram_item'     => $item->id_jo_tram_item,
                    'nilai_hpp_tram_item' => (float) $item->nilai_hpp_tram_item,
                    'nilai_kasbon'        => (float) $item->nilai_kasbon,
                    'total_kasbon'        => (float) $item->total_kasbon,
                    'jo_tram_item'        => $item->joTramperItem,
                ]
            ], 201);
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) DB::rollBack();
            Log::error('KasbonTramper Store Item Failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to add item',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    // ── METHOD 2: bulkSaveItems ──────────────────────────────────

    public function bulkSaveItems(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'items'                => 'required|array',
            'items.*.nilai_kasbon' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        try {
            $kasbonTramper = KasbonTramper::findOrFail($id);

            DB::beginTransaction();

            foreach ($request->items as $itemData) {
                $itemType    = $itemData['item_type'] ?? 'item';
                $nilaiKasbon = (float) $itemData['nilai_kasbon'];

                if ($itemType === 'tax') {
                    // ── Tax row: keyed by id_jo_tram_pajak ──
                    $joTramPajak = \App\Models\Data\JoTramperPajak::find($itemData['id_jo_tram_pajak'] ?? null);
                    $nilaiHpp    = $joTramPajak && $joTramPajak->include_hpp ? (float) $joTramPajak->nominal_pajak_hpp : 0;
                    $totalKasbon = $nilaiHpp - $nilaiKasbon;

                    $existing = KasbonTramperItem::where('id_kasbon_tram', $kasbonTramper->id_kasbon_tram)
                        ->where('item_type', 'tax')
                        ->where('id_jo_tram_pajak', $itemData['id_jo_tram_pajak'])
                        ->first();

                    if ($existing) {
                        $existing->update([
                            'nilai_hpp_tram_item' => $nilaiHpp,
                            'nilai_kasbon'        => $nilaiKasbon,
                            'total_kasbon'        => $totalKasbon,
                        ]);
                    } else {
                        if ($nilaiKasbon > 0) {
                            $maxId = DB::table('c04_kasbon_tram_item')
                                ->selectRaw('MAX(CAST(id_kasbon_tram_item AS UNSIGNED)) as max_id')
                                ->value('max_id');

                            KasbonTramperItem::create([
                                'id_kasbon_tram_item' => (string) (((int) $maxId) + 1),
                                'item_type'           => 'tax',
                                'id_kasbon_tram'      => $kasbonTramper->id_kasbon_tram,
                                'id_jo_tram_item'     => null,
                                'id_jo_tram_pajak'    => $itemData['id_jo_tram_pajak'],
                                'nilai_hpp_tram_item' => $nilaiHpp,
                                'nilai_kasbon'        => $nilaiKasbon,
                                'total_kasbon'        => $totalKasbon,
                            ]);
                        }
                    }
                } else {
                    // ── Regular item row ──
                    $joTramItem  = JoTramperItem::find($itemData['id_jo_tram_item'] ?? null);
                    $nilaiHpp    = $joTramItem ? (float) $joTramItem->hpp_ops : 0;
                    $totalKasbon = $nilaiHpp - $nilaiKasbon;

                    $existing = KasbonTramperItem::where('id_kasbon_tram', $kasbonTramper->id_kasbon_tram)
                        ->where('item_type', 'item')
                        ->where('id_jo_tram_item', $itemData['id_jo_tram_item'])
                        ->first();

                    if (!$existing) {
                        // fallback: match by id_jo_tram_item without item_type filter (backward compat)
                        $existing = KasbonTramperItem::where('id_kasbon_tram', $kasbonTramper->id_kasbon_tram)
                            ->where('id_jo_tram_item', $itemData['id_jo_tram_item'])
                            ->whereNull('item_type')
                            ->orWhere(fn($q) => $q->where('id_kasbon_tram', $kasbonTramper->id_kasbon_tram)
                                ->where('id_jo_tram_item', $itemData['id_jo_tram_item'])
                                ->where('item_type', 'item'))
                            ->first();
                    }

                    // ── Validasi budget kumulatif ──
                    $totalPaidOther = (float) KasbonTramperItem::where('id_jo_tram_item', $itemData['id_jo_tram_item'])
                        ->where('id_kasbon_tram', '!=', $kasbonTramper->id_kasbon_tram)
                        ->whereNull('deleted_at')
                        ->sum('nilai_kasbon');

                    $maxAllowed = $nilaiHpp - $totalPaidOther;

                    if ($nilaiKasbon > 0 && $nilaiKasbon > $maxAllowed) {
                        DB::rollBack();
                        $invoiceTyp = $joTramItem?->invoice?->invoice_typ ?? $itemData['id_jo_tram_item'];
                        return response()->json([
                            'success'          => false,
                            'message'          => "CA amount for \"{$invoiceTyp}\" exceeds the remaining budget. "
                                . "Paid in other CAs: IDR " . number_format($totalPaidOther, 2, ',', '.')
                                . ". Max allowed for this CA: IDR " . number_format($maxAllowed, 2, ',', '.'),
                            'max_allowed'      => $maxAllowed,
                            'total_paid_other' => $totalPaidOther,
                        ], 422);
                    }

                    // ── Blokir clear jika item masih dipakai LPJ ──
                    if ($nilaiKasbon == 0 && $existing) {
                        $lpjCount = \App\Models\Data\LpjTramperItem::where(
                            'id_kasbon_tram_item',
                            $existing->id_kasbon_tram_item
                        )
                            ->where('amount_lpj', '>', 0)
                            ->count();

                        if ($lpjCount > 0) {
                            DB::rollBack();
                            $invoiceTyp = $joTramItem?->invoice?->invoice_typ ?? $itemData['id_jo_tram_item'];
                            return response()->json([
                                'success' => false,
                                'message' => "Cannot clear CA amount for \"{$invoiceTyp}\" because it is still used in {$lpjCount} LPJ item(s). Please remove the LPJ amount first."
                            ], 422);
                        }
                    }

                    if ($existing) {
                        $existing->update([
                            'item_type'           => 'item',
                            'nilai_hpp_tram_item' => $nilaiHpp,
                            'nilai_kasbon'        => $nilaiKasbon,
                            'total_kasbon'        => $totalKasbon,
                        ]);
                    } else {
                        if ($nilaiKasbon > 0) {
                            $maxId = DB::table('c04_kasbon_tram_item')
                                ->selectRaw('MAX(CAST(id_kasbon_tram_item AS UNSIGNED)) as max_id')
                                ->value('max_id');

                            KasbonTramperItem::create([
                                'id_kasbon_tram_item' => (string) (((int) $maxId) + 1),
                                'item_type'           => 'item',
                                'id_kasbon_tram'      => $kasbonTramper->id_kasbon_tram,
                                'id_jo_tram_item'     => $itemData['id_jo_tram_item'],
                                'nilai_hpp_tram_item' => $nilaiHpp,
                                'nilai_kasbon'        => $nilaiKasbon,
                                'total_kasbon'        => $totalKasbon,
                            ]);
                        }
                    }
                }
            }

            // ── Sync LPJ amount_lpj jika kasbon item nilainya berubah ──
            if ($existing) {
                $lpjItems = LpjTramperItem::where('id_kasbon_tram_item', $existing->id_kasbon_tram_item)->get();
                foreach ($lpjItems as $lpjItem) {
                    $currentLpj = (float) $lpjItem->amount_lpj;
                    $cap        = $nilaiKasbon; // LPJ tidak boleh melebihi nilai kasbon yang baru

                    if ($currentLpj > $cap) {
                        $diff = $currentLpj - $cap;
                        // kembalikan selisih ke saldo COA
                        if ($lpjItem->id_md_chart_of_account && $diff > 0) {
                            \App\Models\Master\ChartOfAccount::where('id_md_chart_of_account', $lpjItem->id_md_chart_of_account)
                                ->increment('current_balance', $diff);
                        }
                        $lpjItem->update(['amount_lpj' => $cap]);
                        Log::info('LpjItem synced after CA bulkSave', [
                            'id_lpj_tram_item'   => $lpjItem->id_lpj_tram_item,
                            'old_amount_lpj'     => $currentLpj,
                            'new_amount_lpj'     => $cap,
                        ]);
                    }
                }
            }

            // Recalculate LpjTramper.amount untuk semua LPJ yang terhubung ke kasbon ini
            $lpjLinks = LpjKasbonTramper::where('id_kasbon_tram', $kasbonTramper->id_kasbon_tram)->get();
            foreach ($lpjLinks as $lpjLink) {
                $lpj = LpjTramper::with('kasbons')->where('id_lpj_tram', $lpjLink->id_lpj_tram)->first();
                if (!$lpj) continue;

                $kasbonIds = $lpj->kasbons->pluck('id_kasbon_tram');
                $newAmount = $kasbonIds->isNotEmpty()
                    ? KasbonTramperItem::whereIn('id_kasbon_tram', $kasbonIds)->sum('nilai_kasbon')
                    : 0;
                $lpj->update(['amount' => $newAmount]);
            }

            DB::commit();

            $totals = KasbonTramperItem::where('id_kasbon_tram', $kasbonTramper->id_kasbon_tram)
                ->selectRaw('SUM(nilai_hpp_tram_item) as total_hpp, SUM(nilai_kasbon) as total_kasbon, SUM(total_kasbon) as total_remaining')
                ->first();

            return response()->json([
                'success' => true,
                'message' => 'Items saved successfully',
                'totals'  => $totals,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('bulkSaveItems KasbonTramper failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to save items: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // UPDATE ITEM (Realtime Auto-save AJAX)
    // ========================================

    public function updateItem(Request $request, $id)
    {
        Log::info('=== KasbonTramper Update Item START ===', ['id' => $id, 'data' => $request->all()]);

        try {
            $validator = Validator::make($request->all(), [
                'id_jo_tram_item' => 'required|exists:b04_jo_tram_item,id_jo_tram_item',
                'nilai_kasbon'    => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $item       = KasbonTramperItem::findOrFail($id);
            $joTramItem = JoTramperItem::find($request->id_jo_tram_item);
            $nilaiHpp   = $joTramItem ? (float) $joTramItem->hpp_ops : (float) $item->nilai_hpp_tram_item;

            $nilaiKasbon = (float) $request->nilai_kasbon;

            // ── Validasi budget ──
            $totalPaidOther = KasbonTramperItem::where('id_jo_tram_item', $request->id_jo_tram_item)
                ->where('id_kasbon_tram', '!=', $item->id_kasbon_tram)
                ->whereNull('deleted_at')
                ->sum('nilai_kasbon');

            $maxAllowed = $nilaiHpp - (float) $totalPaidOther;

            if ($nilaiKasbon > $maxAllowed) {
                DB::rollBack();
                $invoiceTyp = $joTramItem?->invoice?->invoice_typ ?? $request->id_jo_tram_item;
                return response()->json([
                    'success'          => false,
                    'message'          => "CA amount for \"{$invoiceTyp}\" exceeds the remaining budget. "
                        . "Max allowed: IDR " . number_format($maxAllowed, 2, ',', '.'),
                    'max_allowed'      => $maxAllowed,
                    'total_paid_other' => (float) $totalPaidOther,
                ], 422);
            }

            $totalKasbon = $nilaiHpp - $nilaiKasbon;

            $item->update([
                'id_jo_tram_item'     => $request->id_jo_tram_item,
                'nilai_hpp_tram_item' => $nilaiHpp,
                'nilai_kasbon'        => $nilaiKasbon,
                'total_kasbon'        => $totalKasbon,
            ]);

            $item->refresh();
            $item->load('joTramperItem');

            DB::commit();

            Log::info('KasbonTramper Item Updated', ['id' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Item updated successfully',
                'data'    => [
                    'id'                  => $item->id,
                    'id_kasbon_tram_item' => $item->id_kasbon_tram_item,
                    'id_kasbon_tram'      => $item->id_kasbon_tram,
                    'id_jo_tram_item'     => $item->id_jo_tram_item,
                    'nilai_hpp_tram_item' => (float)$item->nilai_hpp_tram_item,
                    'nilai_kasbon'        => (float)$item->nilai_kasbon,
                    'total_kasbon'        => (float)$item->total_kasbon,
                    'jo_tram_item'        => $item->joTramperItem,
                ]
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('KasbonTramper Update Item Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update item',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    // ========================================
    // GET ITEMS (Load existing data)
    // ========================================

    public function getItems($kasbonTramperId)
    {
        Log::info('=== KasbonTramper Get Items START ===', ['kasbon_tramper_id' => $kasbonTramperId]);

        try {
            $items = KasbonTramperItem::where('id_kasbon_tram', $kasbonTramperId)
                ->with('joTramperItem')
                ->orderBy('created_at')
                ->get();

            $formattedItems = $items->map(function ($item) {
                return [
                    'id'                  => $item->id,
                    'id_kasbon_tram_item' => $item->id_kasbon_tram_item,
                    'id_kasbon_tram'      => $item->id_kasbon_tram,
                    'id_jo_tram_item'     => $item->id_jo_tram_item,
                    'nilai_hpp_tram_item' => (float)$item->nilai_hpp_tram_item,
                    'nilai_kasbon'        => (float)$item->nilai_kasbon,
                    'total_kasbon'        => (float)$item->total_kasbon,
                    'jo_tram_item'        => $item->joTramperItem,
                ];
            });

            Log::info('KasbonTramper Items Retrieved', ['count' => $items->count()]);

            return response()->json([
                'success' => true,
                'data'    => $formattedItems
            ], 200);
        } catch (\Exception $e) {
            Log::error('KasbonTramper Get Items Failed', ['kasbon_tramper_id' => $kasbonTramperId, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch items',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // SHOW ITEM (for edit modal)
    // ========================================

    public function showItem($id)
    {
        try {
            $item = KasbonTramperItem::with('joTramperItem')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data'    => [
                    'id'                  => $item->id,
                    'id_kasbon_tram_item' => $item->id_kasbon_tram_item,
                    'id_jo_tram_item'     => $item->id_jo_tram_item,
                    'nilai_hpp_tram_item' => (float)$item->nilai_hpp_tram_item,
                    'nilai_kasbon'        => (float)$item->nilai_kasbon,
                    'total_kasbon'        => (float)$item->total_kasbon,
                    'jo_tram_item'        => $item->joTramperItem,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('KasbonTramper Show Item Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Item not found: ' . $e->getMessage()
            ], 404);
        }
    }

    // ========================================
    // STORE (Traditional fallback)
    // ========================================

    public function store(Request $request)
    {
        Log::info('KasbonTramper Store Request', ['all_data' => $request->all()]);

        $validator = Validator::make($request->all(), [
            'id_jo_tram'                   => 'required|exists:b03_jo_tram,id_jo_tram',
            'id_md_dep'                    => 'required|exists:a08_md_dep,id_md_dep',
            'id_md_cabang'                 => 'required|exists:a09_md_branch,id_md_branch',
            'id_md_area'                   => 'nullable|exists:a03_md_area,id_md_area',
            'id_md_release'                => 'required|exists:a10_md_release_to,id_md_release',
            'tgl_kasbon'                   => 'required|date',
            'tgl_release'                  => 'nullable|date',
            'note'                         => 'nullable|string',
            'items'                        => 'required|array|min:1',
            'items.*.id_jo_tram_item'      => 'required|exists:b04_jo_tram_item,id_jo_tram_item',
            'items.*.nilai_kasbon'         => 'required|numeric|min:0',
            'priority'                     => 'required|in:urgent,high,normal',
            'due_date'                     => 'nullable|date_format:Y-m-d\TH:i',
            'ca_release_status' => 'nullable|in:pending,release',
            'ca_release_date'   => 'nullable|date',
        ], [
            'id_jo_tram.required'    => 'Job Order Tramper is required',
            'id_md_dep.required'     => 'Departemen is required',
            'id_md_cabang.required'  => 'Branch is required',
            'id_md_release.required' => 'Release To is required',
            'priority.required'      => 'Priority is required',
            'tgl_kasbon.required'    => 'Cash Advance Date is required',
            'items.required'         => 'At least one item is required',
            'items.min'              => 'At least one item is required',
        ]);

        if ($validator->fails()) {
            Log::error('KasbonTramper Validation Failed', ['errors' => $validator->errors()->toArray()]);
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $idKasbonTram = IdGenerator::generateCaNo('c03_kasbon_tram', 'id_kasbon_tram');

            $lastKasbon = KasbonTramper::orderBy('id', 'desc')->first();
            $newNomor   = $lastKasbon ? $lastKasbon->nomor + 1 : 1;

            $caReleaseStatus = $request->ca_release_status ?: 'pending';

            $kasbonTramper = KasbonTramper::create([
                'id_kasbon_tram'    => $idKasbonTram,
                'id_jo_tram'        => $request->id_jo_tram,
                'id_md_dep'         => $request->id_md_dep,
                'id_md_cabang'      => $request->id_md_cabang,
                'id_md_area'        => $request->id_md_area ?: null,
                'id_md_release'     => $request->id_md_release,
                'nomor'             => $newNomor,
                'tgl_kasbon'        => $request->tgl_kasbon,
                'tgl_release'       => $request->tgl_release,
                'note'              => $request->note,
                'priority'          => $request->priority ?? 'normal',
                'due_date'          => $request->due_date ?: null,
                'ca_release_status' => $caReleaseStatus,
                'ca_release_date'   => $caReleaseStatus === 'release' ? $request->ca_release_date : null,
            ]);

            foreach ($request->items as $itemData) {
                $joTramItem  = JoTramperItem::find($itemData['id_jo_tram_item']);
                $nilaiHpp    = $joTramItem ? (float)$joTramItem->hpp_ops : 0;
                $nilaiKasbon = (float)$itemData['nilai_kasbon'];
                $totalKasbon = $nilaiHpp - $nilaiKasbon;

                KasbonTramperItem::create([
                    'id_kasbon_tram'      => $idKasbonTram,
                    'id_jo_tram_item'     => $itemData['id_jo_tram_item'],
                    'nilai_hpp_tram_item' => $nilaiHpp,
                    'nilai_kasbon'        => $nilaiKasbon,
                    'total_kasbon'        => $totalKasbon,
                ]);
            }

            DB::commit();
            \App\Models\ActivityLog::record('create', 'Data CA Tramper berhasil ditambahkan', 'CA Tramper');

            Log::info('KasbonTramper Store Success', ['id' => $kasbonTramper->id, 'total_items' => count($request->items)]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kasbon Tramper successfully added',
                    'data'    => $kasbonTramper->load('items')
                ], 201);
            }

            return redirect()
                ->route('kasbon-tramper.index')
                ->with('success', 'Kasbon Tramper successfully added with ' . count($request->items) . ' item(s)');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('KasbonTramper Store Failed', [
                'error_message' => $e->getMessage(),
                'error_line'    => $e->getLine(),
                'error_file'    => $e->getFile(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating Kasbon Tramper: ' . $e->getMessage(),
                ], 500);
            }

            return back()->withInput()->with('error', 'Error creating Kasbon Tramper: ' . $e->getMessage());
        }
    }

    // ========================================
    // SHOW
    // ========================================

    public function show(Request $request, $id)
    {
        Log::info('=== KasbonTramper Show START ===', ['id' => $id]);

        try {
            $kasbonTramper = KasbonTramper::with([
                'joTramper.vessel',
                'departemen',
                'cabang',
                'area',
                'release',
                'items.joTramperItem.invoice',
                'items.joTramperPajak',
            ])->findOrFail($id);

            // Build $displayRows: all JO items + pajak, merged with kasbon amounts
            $joItems   = \App\Models\Data\JoTramperItem::where('id_jo_tram', $kasbonTramper->id_jo_tram)
                            ->with('invoice')->get();
            $pajakRows = \App\Models\Data\JoTramperPajak::where('id_jo_tram', $kasbonTramper->id_jo_tram)->get();

            $kasbonItemsByJoItem = $kasbonTramper->items->where('item_type', 'item')
                                        ->keyBy('id_jo_tram_item');
            $kasbonItemsByPajak  = $kasbonTramper->items->where('item_type', 'tax')
                                        ->keyBy('id_jo_tram_pajak');

            $displayRows = collect();

            foreach ($joItems as $joItem) {
                $kasbonItem  = $kasbonItemsByJoItem->get($joItem->id_jo_tram_item);
                $nilaiKasbon = $kasbonItem ? $kasbonItem->nilai_kasbon : null;

                // Hanya tampilkan item yang sudah di-kasbon (nilai_kasbon > 0)
                if (!$nilaiKasbon || (float) $nilaiKasbon <= 0) continue;

                $displayRows->push((object)[
                    'type'          => 'item',
                    'id'            => $joItem->id_jo_tram_item,
                    'name'          => optional($joItem->invoice)->invoice_typ ?? '-',
                    'category'      => optional($joItem->invoice)->invoice_ctg ?? '-',
                    'hargajual_idr' => $joItem->hargajual_idr ?? 0,
                    'nilai_hpp'     => $joItem->hpp_ops ?? 0,
                    'nilai_kasbon'  => $nilaiKasbon,
                ]);
            }

            foreach ($pajakRows as $pajak) {
                $kasbonItem  = $kasbonItemsByPajak->get($pajak->id_jo_tram_pajak);
                $nilaiKasbon = $kasbonItem ? $kasbonItem->nilai_kasbon : null;

                // Hanya tampilkan tax yang sudah di-kasbon (nilai_kasbon > 0)
                if (!$nilaiKasbon || (float) $nilaiKasbon <= 0) continue;

                $displayRows->push((object)[
                    'type'          => 'tax',
                    'id'            => $pajak->id_jo_tram_pajak,
                    'name'          => ($pajak->nama_pajak ?? 'Tax') . ' (' . ($pajak->persentase ?? 0) . '%)',
                    'category'      => 'Tax',
                    'hargajual_idr' => $pajak->nominal_pajak ?? 0,
                    'nilai_hpp'     => $pajak->nominal_pajak_hpp ?? 0,
                    'nilai_kasbon'  => $nilaiKasbon,
                ]);
            }

            $summary = [
                'total_items'        => $displayRows->count(),
                'total_selling'      => $displayRows->sum('hargajual_idr'),
                'total_hpp'          => $displayRows->sum('nilai_hpp'),
                'total_nilai_kasbon' => $displayRows->sum(fn($r) => $r->nilai_kasbon ?? 0),
            ];

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'data' => $kasbonTramper, 'summary' => $summary]);
            }

            return view('data.kasbon-tramper.show', compact('kasbonTramper', 'summary', 'displayRows'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('KasbonTramper Not Found', ['id' => $id]);
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Kasbon Tramper not found'], 404);
            }
            return back()->with('error', 'Kasbon Tramper not found');
        } catch (\Exception $e) {
            Log::error('KasbonTramper Show Failed', ['id' => $id, 'error' => $e->getMessage()]);
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error loading Kasbon Tramper: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Error loading Kasbon Tramper: ' . $e->getMessage());
        }
    }

    // ========================================
    // EDIT
    // ========================================

    public function edit($id)
    {
        $kasbonTramper = KasbonTramper::with([
            'items.joTramperItem.invoice'
        ])->findOrFail($id);

        // Ambil semua JO Tramper Items berdasarkan JO yang dipilih
        $joTramperItems = JoTramperItem::where('id_jo_tram', $kasbonTramper->id_jo_tram)
            ->with('invoice')
            ->get();

        // Map: gabungkan jo_tram_item dengan kasbon_item yang sudah ada
        $mergedItems = $joTramperItems->map(function ($joItem) use ($kasbonTramper) {
            $kasbonItem = $kasbonTramper->items
                ->firstWhere('id_jo_tram_item', $joItem->id_jo_tram_item);

            // Cek LPJ
            $hasLpjAmount = false;
            if ($kasbonItem) {
                $hasLpjAmount = \App\Models\Data\LpjTramperItem::where('id_kasbon_tram_item', $kasbonItem->id_kasbon_tram_item)
                    ->where('amount_lpj', '>', 0)
                    ->exists();
            }

            $hpp = (float) $joItem->hpp_ops;

            // ── Total yang sudah dibayar di kasbon LAIN untuk item ini ──
            $totalPaidOther = (float) KasbonTramperItem::where('id_jo_tram_item', $joItem->id_jo_tram_item)
                ->where('id_kasbon_tram', '!=', $kasbonTramper->id_kasbon_tram)
                ->whereNull('deleted_at')
                ->sum('nilai_kasbon');

            // ── Sisa yang boleh diisi di kasbon INI ──
            $maxAllowed = max(0.0, $hpp - $totalPaidOther);

            return [
                'id_jo_tram_item'          => $joItem->id_jo_tram_item,
                'invoice_typ'              => $joItem->invoice->invoice_typ ?? $joItem->id_jo_tram_item,
                'invoice_ctg'              => $joItem->invoice->invoice_ctg ?? '-',
                'hargajual_idr'            => (float) $joItem->hargajual_idr,
                'hpp_ops'                  => $hpp,
                'id_kasbon_tram_item'      => $kasbonItem?->id_kasbon_tram_item ?? null,
                'nilai_hpp_tram_item'      => $kasbonItem ? (float) $kasbonItem->nilai_hpp_tram_item : $hpp,
                'nilai_kasbon'             => $kasbonItem ? (float) $kasbonItem->nilai_kasbon : 0,
                'total_kasbon'             => $kasbonItem ? (float) $kasbonItem->total_kasbon : $hpp,
                'has_kasbon'               => $kasbonItem !== null && $kasbonItem->nilai_kasbon > 0,
                'has_lpj_amount'           => $hasLpjAmount,
                'origin_lpj_tram'          => $joItem->origin_lpj_tram ?? null,
                'total_paid_other_kasbons' => $totalPaidOther,
                'max_allowed'              => $maxAllowed,
            ];
        });

        $joTrampers  = JoTramper::orderBy('no_jo_tram')->get();
        $departemens = Departemen::orderBy('nama_dep')->get();
        $cabangs     = Branch::orderBy('nama_branch')->get();
        $areas       = Area::orderBy('area')->get();
        $releases    = ReleaseTo::orderBy('id_md_release')->get();

        // Merge pajak items (editable tax rows) into mergedItems
        $joTramperPajakItems = \App\Models\Data\JoTramperPajak::where('id_jo_tram', $kasbonTramper->id_jo_tram)->get();
        $pajakKasbonItems    = $kasbonTramper->items->where('item_type', 'tax');

        $pajakMerged = $joTramperPajakItems->map(function ($pajak) use ($kasbonTramper, $pajakKasbonItems) {
            $kasbonItem = $pajakKasbonItems->first(
                fn($i) => $i->id_jo_tram_pajak == $pajak->id_jo_tram_pajak
            );
            $nilaiHpp = $pajak->include_hpp ? (float) $pajak->nominal_pajak_hpp : 0;

            // ── Total yang sudah dibayar di kasbon LAIN untuk pajak ini ──
            $totalPaidOtherPajak = (float) KasbonTramperItem::where('id_jo_tram_pajak', $pajak->id_jo_tram_pajak)
                ->where('id_kasbon_tram', '!=', $kasbonTramper->id_kasbon_tram)
                ->whereNull('deleted_at')
                ->sum('nilai_kasbon');

            $maxAllowedPajak = max(0.0, $nilaiHpp - $totalPaidOtherPajak);

            return [
                'id_jo_tram_item'          => null,
                'item_type'                => 'tax',
                'id_jo_tram_pajak'         => $pajak->id_jo_tram_pajak,
                'invoice_typ'              => $pajak->nama_pajak . ($pajak->persentase > 0 ? ' (' . (float)$pajak->persentase . '%)' : ''),
                'invoice_ctg'              => 'Tax',
                'hargajual_idr'            => $pajak->include_selling ? (float) $pajak->nominal_pajak : 0,
                'hpp_ops'                  => $nilaiHpp,
                'id_kasbon_tram_item'      => $kasbonItem?->id_kasbon_tram_item ?? null,
                'nilai_hpp_tram_item'      => $nilaiHpp,
                'nilai_kasbon'             => $kasbonItem ? (float) $kasbonItem->nilai_kasbon : 0,
                'total_kasbon'             => $kasbonItem ? (float) $kasbonItem->total_kasbon : $nilaiHpp,
                'has_kasbon'               => $kasbonItem !== null && $kasbonItem->nilai_kasbon > 0,
                'has_lpj_amount'           => false,
                'origin_lpj_tram'          => null,
                'total_paid_other_kasbons' => $totalPaidOtherPajak,
                'max_allowed'              => $maxAllowedPajak,
            ];
        });

        $mergedItems = $mergedItems->concat($pajakMerged)->values();

        return view('data.kasbon-tramper.edit', compact(
            'kasbonTramper',
            'joTrampers',
            'departemens',
            'cabangs',
            'areas',
            'releases',
            'mergedItems'
        ));
    }

    // ========================================
    // UPDATE (Traditional fallback)
    // ========================================

    public function update(Request $request, $id)
    {
        Log::info('KasbonTramper Update Request', ['id' => $id, 'all_data' => $request->all()]);

        $validator = Validator::make($request->all(), [
            'id_jo_tram'                   => 'required|exists:b03_jo_tram,id_jo_tram',
            'id_md_dep'                    => 'required|exists:a08_md_dep,id_md_dep',
            'id_md_cabang'                 => 'required|exists:a09_md_branch,id_md_branch',
            'id_md_area'                   => 'nullable|exists:a03_md_area,id_md_area',
            'id_md_release'                => 'required|exists:a10_md_release_to,id_md_release',
            'tgl_kasbon'                   => 'required|date',
            'tgl_release'                  => 'nullable|date',
            'note'                         => 'nullable|string',
            'items'                        => 'required|array|min:1',
            'items.*.id_jo_tram_item'      => 'required|exists:b04_jo_tram_item,id_jo_tram_item',
            'items.*.nilai_kasbon'         => 'required|numeric|min:0',
            'priority'                     => 'required|in:urgent,high,normal',
            'due_date'                     => 'nullable|date_format:Y-m-d\TH:i',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $kasbonTramper = KasbonTramper::findOrFail($id);

            $caReleaseStatus = $request->ca_release_status ?: 'pending';

            $kasbonTramper->update([
                'id_jo_tram'        => $request->id_jo_tram,
                'id_md_dep'         => $request->id_md_dep,
                'id_md_cabang'      => $request->id_md_cabang,
                'id_md_area'        => $request->id_md_area ?: null,
                'id_md_release'     => $request->id_md_release,
                'tgl_kasbon'        => $request->tgl_kasbon,
                'tgl_release'       => $request->tgl_release,
                'note'              => $request->note,
                'priority'          => $request->priority,
                'due_date'          => $request->due_date ?: null,
                'ca_release_status' => $caReleaseStatus,
                'ca_release_date'   => $caReleaseStatus === 'release' ? $request->ca_release_date : null,
            ]);

            foreach ($kasbonTramper->items as $oldItem) {
                $oldItem->delete();
            }

            foreach ($request->items as $itemData) {
                $joTramItem  = JoTramperItem::find($itemData['id_jo_tram_item']);
                $nilaiHpp    = $joTramItem ? (float)$joTramItem->hpp_ops : 0;
                $nilaiKasbon = (float)$itemData['nilai_kasbon'];
                $totalKasbon = $nilaiHpp - $nilaiKasbon;

                KasbonTramperItem::create([
                    'id_kasbon_tram'      => $kasbonTramper->id_kasbon_tram,
                    'id_jo_tram_item'     => $itemData['id_jo_tram_item'],
                    'nilai_hpp_tram_item' => $nilaiHpp,
                    'nilai_kasbon'        => $nilaiKasbon,
                    'total_kasbon'        => $totalKasbon,
                ]);
            }

            DB::commit();
            \App\Models\ActivityLog::record('update', 'Data CA Tramper berhasil diubah', 'CA Tramper');

            Log::info('KasbonTramper Update Success', ['id' => $id]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kasbon Tramper successfully updated',
                    'data'    => $kasbonTramper->fresh()->load('items')
                ]);
            }

            return redirect()
                ->route('kasbon-tramper.index')
                ->with('success', 'Kasbon Tramper successfully updated with ' . count($request->items) . ' item(s)');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('KasbonTramper Update Failed', ['id' => $id, 'error' => $e->getMessage()]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating Kasbon Tramper: ' . $e->getMessage(),
                ], 500);
            }

            return back()->withInput()->with('error', 'Error updating Kasbon Tramper: ' . $e->getMessage());
        }
    }

    // ========================================
    // DESTROY
    // ========================================

    public function destroy(Request $request, $id)
    {
        Log::info('=== KasbonTramper Delete START ===', ['id' => $id]);

        DB::beginTransaction();
        try {
            $kasbonTramper = KasbonTramper::findOrFail($id);

            $lpjCount = LpjKasbonTramper::where('id_kasbon_tram', $kasbonTramper->id_kasbon_tram)->count();
            if ($lpjCount > 0) {
                DB::rollBack();
                $msg = "Cannot delete: this Cash Advance is still referenced by {$lpjCount} LPJ record(s). Please delete the related LPJ(s) first.";
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            $itemsCount = $kasbonTramper->items()->count();
            foreach ($kasbonTramper->items as $item) {
                $item->delete();
            }
            $kasbonTramper->delete();
            DB::commit();
            \App\Models\ActivityLog::record('delete', 'Data CA Tramper berhasil dihapus', 'CA Tramper');

            Log::info('KasbonTramper Deleted', ['id' => $id, 'deleted_items_count' => $itemsCount]);

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Cash Advance deleted successfully']);
            }
            return redirect()->route('kasbon-tramper.index')
                ->with('success', "Cash Advance deleted successfully along with {$itemsCount} item(s).");
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Cash Advance not found'], 404);
            }
            return back()->with('error', 'Cash Advance not found');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('KasbonTramper Delete Failed', ['id' => $id, 'error' => $e->getMessage()]);
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error deleting Cash Advance: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Error deleting Cash Advance: ' . $e->getMessage());
        }
    }

    // ========================================
    // GET FOR SELECT (API dropdown)
    // ========================================

    public function getForSelect(Request $request)
    {
        try {
            $query = KasbonTramper::with(['joTramper', 'departemen']);

            if ($request->filled('id_jo_tram')) {
                $query->where('id_jo_tram', $request->id_jo_tram);
            }
            if ($request->filled('id_md_dep')) {
                $query->where('id_md_dep', $request->id_md_dep);
            }

            $kasbonTrampers = $query->orderBy('id', 'desc')
                ->get()
                ->map(function ($kasbon) {
                    return [
                        'id'             => $kasbon->id,
                        'id_kasbon_tram' => $kasbon->id_kasbon_tram,
                        'text'           => $kasbon->id_kasbon_tram . ' - ' . ($kasbon->joTramper->no_jo_tram ?? '-'),
                        'jo_tramper'     => $kasbon->joTramper ? $kasbon->joTramper->no_jo_tram : null,
                        'departemen'     => $kasbon->departemen ? $kasbon->departemen->nama_dep : null,
                    ];
                });

            return response()->json(['success' => true, 'data' => $kasbonTrampers]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error retrieving kasbon trampers: ' . $e->getMessage()], 500);
        }
    }

    // ========================================
    // GET JO TRAMPER ITEMS BY JO TRAM (API)
    // ========================================

    public function getJoTramperItems(Request $request)
    {
        try {
            $idJoTram = $request->get('id_jo_tram');

            if (!$idJoTram) {
                return response()->json(['success' => false, 'message' => 'id_jo_tram is required'], 422);
            }

            // Regular items
            $items = JoTramperItem::where('id_jo_tram', $idJoTram)
                ->with('invoice')
                ->get()
                ->map(function ($item) {
                    return [
                        'id_jo_tram_item' => $item->id_jo_tram_item,
                        'id_jo_tram_pajak'=> null,
                        'item_type'       => 'item',
                        'text'            => $item->invoice ? $item->invoice->invoice_typ : $item->id_jo_tram_item,
                        'invoice_typ'     => $item->invoice ? $item->invoice->invoice_typ : null,
                        'invoice_ctg'     => $item->invoice ? $item->invoice->invoice_ctg : null,
                        'hpp_ops'         => (float) $item->hpp_ops,
                        'hargajual_idr'   => (float) $item->hargajual_idr,
                    ];
                });

            // Append tax rows
            $pajakItems = \App\Models\Data\JoTramperPajak::where('id_jo_tram', $idJoTram)
                ->get()
                ->map(function ($p) {
                    return [
                        'id_jo_tram_item' => null,
                        'id_jo_tram_pajak'=> $p->id_jo_tram_pajak,
                        'item_type'       => 'tax',
                        'text'            => $p->nama_pajak,
                        'invoice_typ'     => $p->nama_pajak . ' (' . number_format($p->persentase, 2) . '%)',
                        'invoice_ctg'     => 'Tax',
                        'hpp_ops'         => (float) $p->nominal_pajak_hpp,
                        'hargajual_idr'   => (float) $p->nominal_pajak,
                    ];
                });

            return response()->json(['success' => true, 'data' => $items->concat($pajakItems)->values()]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error retrieving JO tramper items: ' . $e->getMessage()], 500);
        }
    }

    // ========================================
    // GET JO TRAMPER PAJAK ITEMS (API — untuk create/edit page)
    // ========================================

    public function getJoPajakItems(Request $request)
    {
        try {
            $idJoTram = $request->get('id_jo_tram');

            if (!$idJoTram) {
                return response()->json(['success' => false, 'message' => 'id_jo_tram is required'], 422);
            }

            $items = \App\Models\Data\JoTramperPajak::where('id_jo_tram', $idJoTram)
                ->get()
                ->map(function ($item) {
                    return [
                        'id_jo_tram_pajak' => $item->id_jo_tram_pajak,
                        'nama_pajak'       => $item->nama_pajak,
                        'persentase'       => (float) $item->persentase,
                        'nominal_pajak'    => (float) $item->nominal_pajak,
                        'nominal_pajak_hpp'=> (float) $item->nominal_pajak_hpp,
                        'include_selling'  => (bool) $item->include_selling,
                        'include_hpp'      => (bool) $item->include_hpp,
                    ];
                });

            return response()->json(['success' => true, 'data' => $items]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error retrieving JO tramper pajak items: ' . $e->getMessage()], 500);
        }
    }

    // ========================================
    // BULK DELETE
    // ========================================

    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'required|integer|exists:c03_kasbon_tram,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $kasbonTrampers = KasbonTramper::whereIn('id', $request->ids)->get();

            foreach ($kasbonTrampers as $kasbon) {
                foreach ($kasbon->items as $item) {
                    $item->delete();
                }
                $kasbon->delete();
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Kasbon Trampers successfully deleted']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error deleting kasbon trampers: ' . $e->getMessage()], 500);
        }
    }

    public function exportPdf($id)
    {
        try {
            $kasbonTramper = KasbonTramper::with([
                'joTramper.vessel',
                'joTramper.items.invoice',   // semua JO items (sumber baris tabel)
                'departemen',
                'cabang',
                'area',
                'release',
                'items',                     // kasbon items (lookup nilai_kasbon)
            ])->findOrFail($id);

            // Hitung total CA Amount persis seperti footerTotalCA di edit view:
            // iterasi seluruh joTramper->items, join ke kasbonLookup by id_jo_tram_item
            $kasbonLookup = $kasbonTramper->items->keyBy('id_jo_tram_item');
            $joItems      = $kasbonTramper->joTramper
                ? $kasbonTramper->joTramper->items
                : collect();

            $totalCA = $joItems->sum(function ($joItem) use ($kasbonLookup) {
                $k = $kasbonLookup->get($joItem->id_jo_tram_item);
                return $k ? (float) $k->nilai_kasbon : 0;
            });

            $terbilang = $this->toTerbilang((int) round($totalCA)) . ' Rupiah';

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'data.kasbon-tramper.pdf',   // resources/views/data/kasbon-tramper/pdf.blade.php
                compact('kasbonTramper', 'terbilang')
            )
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled'      => false,
                    'defaultFont'          => 'Arial',
                    'dpi'                  => 150,
                ]);

            $filename = 'Kasbon-Tramper-'
                . str_replace(['/', '\\'], '-', $kasbonTramper->id_kasbon_tram ?? $id)
                . '.pdf';

            return $pdf->stream($filename);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Kasbon Tramper not found'], 404);
            }
            return back()->with('error', 'Kasbon Tramper not found');
        } catch (\Exception $e) {
            Log::error('Kasbon Tramper Export PDF Failed', ['id' => $id, 'error' => $e->getMessage()]);
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to export PDF: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Failed to export PDF: ' . $e->getMessage());
        }
    }

    /**
     * Simple Indonesian number-to-words (terbilang) helper.
     * Identical to the one in JoTramperController.
     */
    private function toTerbilang(int $number): string
    {
        if ($number < 0) return 'minus ' . $this->toTerbilang(abs($number));

        $words = [
            '',
            'Satu',
            'Dua',
            'Tiga',
            'Empat',
            'Lima',
            'Enam',
            'Tujuh',
            'Delapan',
            'Sembilan',
            'Sepuluh',
            'Sebelas',
        ];

        if ($number === 0)  return 'Nol';
        if ($number < 12)   return $words[$number];
        if ($number < 20)   return $this->toTerbilang($number - 10) . ' Belas';
        if ($number < 100)  return $words[(int) ($number / 10)] . ' Puluh'
            . ($number % 10 ? ' ' . $this->toTerbilang($number % 10) : '');
        if ($number < 200)  return 'Seratus'
            . ($number % 100 ? ' ' . $this->toTerbilang($number % 100) : '');
        if ($number < 1000) return $words[(int) ($number / 100)] . ' Ratus'
            . ($number % 100 ? ' ' . $this->toTerbilang($number % 100) : '');
        if ($number < 2000) return 'Seribu'
            . ($number % 1000 ? ' ' . $this->toTerbilang($number % 1000) : '');
        if ($number < 1_000_000)
            return $this->toTerbilang((int) ($number / 1000)) . ' Ribu'
                . ($number % 1000 ? ' ' . $this->toTerbilang($number % 1000) : '');
        if ($number < 1_000_000_000)
            return $this->toTerbilang((int) ($number / 1_000_000)) . ' Juta'
                . ($number % 1_000_000 ? ' ' . $this->toTerbilang($number % 1_000_000) : '');
        if ($number < 1_000_000_000_000)
            return $this->toTerbilang((int) ($number / 1_000_000_000)) . ' Miliar'
                . ($number % 1_000_000_000 ? ' ' . $this->toTerbilang($number % 1_000_000_000) : '');

        return $this->toTerbilang((int) ($number / 1_000_000_000_000)) . ' Triliun'
            . ($number % 1_000_000_000_000 ? ' ' . $this->toTerbilang($number % 1_000_000_000_000) : '');
    }

    public function export(Request $request)
    {
        $format         = $request->get('format', 'excel');
        $kasbonTrampers = $this->buildExportQuery($request)->get();

        if ($format === 'pdf') {
            $filters = $this->activeFilters($request);

            if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                    'data.kasbon-tramper.export_pdf',
                    compact('kasbonTrampers', 'filters')
                )->setPaper('a4', 'landscape')->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled'      => false,
                    'defaultFont'          => 'Arial',
                    'dpi'                  => 150,
                ]);
                return $pdf->stream('kasbon_tramper_' . date('Ymd_His') . '.pdf');
            }

            $html = view('data.kasbon-tramper.export_pdf', compact('kasbonTrampers', 'filters'))->render();
            return response($html, 200, [
                'Content-Type'        => 'text/html; charset=UTF-8',
                'Content-Disposition' => 'inline; filename="kasbon_tramper_' . date('Ymd_His') . '.pdf"',
            ]);
        }

        return (new \App\Exports\Data\KasbonTramperExport($kasbonTrampers))->download();
    }

    private function buildExportQuery(Request $request)
    {
        $query = KasbonTramper::with(['joTramper', 'departemen', 'cabang', 'release', 'items']);

        if ($request->filled('id_jo_tram'))    $query->where('id_jo_tram', $request->id_jo_tram);
        if ($request->filled('id_md_dep'))     $query->where('id_md_dep', $request->id_md_dep);
        if ($request->filled('id_md_cabang'))  $query->where('id_md_cabang', $request->id_md_cabang);
        if ($request->filled('tgl_kasbon_from')) $query->where('tgl_kasbon', '>=', $request->tgl_kasbon_from);
        if ($request->filled('tgl_kasbon_to'))   $query->where('tgl_kasbon', '<=', $request->tgl_kasbon_to);

        return $query->orderBy('tgl_kasbon', 'desc')->orderBy('id', 'desc');
    }

    private function activeFilters(Request $request): array
    {
        $filters = [];

        if ($request->filled('id_jo_tram')) {
            $jo = \App\Models\Data\JoTramper::find($request->id_jo_tram);
            $filters['jo_label'] = $jo ? $jo->no_jo_tram : $request->id_jo_tram;
        }
        if ($request->filled('id_md_dep')) {
            $dep = \App\Models\Master\Departemen::find($request->id_md_dep);
            $filters['dep_label'] = $dep ? $dep->nama_dep : $request->id_md_dep;
        }
        if ($request->filled('id_md_cabang')) {
            $cabang = \App\Models\Master\Branch::find($request->id_md_cabang);
            $filters['cabang_label'] = $cabang ? $cabang->nama_branch : $request->id_md_cabang;
        }
        if ($request->filled('tgl_kasbon_from')) $filters['tgl_kasbon_from'] = $request->tgl_kasbon_from;
        if ($request->filled('tgl_kasbon_to'))   $filters['tgl_kasbon_to']   = $request->tgl_kasbon_to;

        return $filters;
    }

    // ========================================
    // CHECK ITEM CONFLICT
    // ========================================
    public function checkItemConflict(Request $request)
    {
        try {
            $idJoTramItem = $request->get('id_jo_tram_item');
            $idKasbonTram = $request->get('id_kasbon_tram');

            if (!$idJoTramItem) {
                return response()->json(['success' => false, 'message' => 'id_jo_tram_item is required'], 422);
            }

            // Conflict hanya terjadi jika budget sudah habis (max_allowed = 0).
            // Jika masih ada sisa budget, item boleh di-kasbon di beberapa CA sekaligus
            // (seperti perilaku CA Contract).
            $joTramItem     = \App\Models\Data\JoTramperItem::find($idJoTramItem);
            $hpp            = $joTramItem ? (float) $joTramItem->hpp_ops : 0;
            $totalPaidOther = (float) KasbonTramperItem::where('id_jo_tram_item', $idJoTramItem)
                ->where('id_kasbon_tram', '!=', $idKasbonTram)
                ->whereNull('deleted_at')
                ->sum('nilai_kasbon');
            $maxAllowed     = max(0.0, $hpp - $totalPaidOther);

            // Jika masih ada ruang → tidak conflict
            if ($maxAllowed > 0) {
                return response()->json(['success' => true, 'has_conflict' => false]);
            }

            // Budget habis → cari kasbon lain yang bisa di-clear
            $conflict = KasbonTramperItem::where('id_jo_tram_item', $idJoTramItem)
                ->where('id_kasbon_tram', '!=', $idKasbonTram)
                ->where('nilai_kasbon', '>', 0)
                ->whereNull('deleted_at')
                ->first();

            if ($conflict) {
                return response()->json([
                    'success'      => true,
                    'has_conflict' => true,
                    'conflict'     => [
                        'id_kasbon_tram'      => $conflict->id_kasbon_tram,
                        'nilai_kasbon'        => (float) $conflict->nilai_kasbon,
                        'id_kasbon_tram_item' => $conflict->id_kasbon_tram_item,
                    ]
                ]);
            }

            return response()->json(['success' => true, 'has_conflict' => false]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ========================================
    // CLEAR CONFLICT ITEM
    // ========================================
    public function clearConflictItem(Request $request)
    {
        try {
            $idJoTramItem = $request->get('id_jo_tram_item');
            $idKasbonTram = $request->get('id_kasbon_tram');

            if (!$idJoTramItem) {
                return response()->json(['success' => false, 'message' => 'id_jo_tram_item is required'], 422);
            }

            DB::beginTransaction();

            KasbonTramperItem::where('id_jo_tram_item', $idJoTramItem)
                ->where('id_kasbon_tram', '!=', $idKasbonTram)
                ->where('nilai_kasbon', '>', 0)
                ->each(function ($item) {
                    $item->update([
                        'nilai_kasbon' => 0,
                        'total_kasbon' => $item->nilai_hpp_tram_item,
                    ]);
                });

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Conflict cleared successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('clearConflictItem KasbonTramper failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
