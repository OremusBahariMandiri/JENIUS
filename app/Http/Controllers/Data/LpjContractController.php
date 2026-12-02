<?php

namespace App\Http\Controllers\Data;

use App\Helpers\IdGenerator;
use App\Http\Controllers\Controller;
use App\Models\Data\LpjContract;
use App\Models\Data\LpjKasbon;
use App\Models\Data\LpjContractItem;
use App\Models\Data\JoContract;
use App\Models\Data\JoContractItem;
use App\Models\Data\KasbonContract;
use App\Models\Data\KasbonContractItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Exports\Data\LpjContractExport;
use App\Traits\LogsActivity;
use App\Models\Master\ChartOfAccount;

class LpjContractController extends Controller
{
    use LogsActivity;

    // ========================================
    // INDEX
    // ========================================

    public function index(Request $request)
    {
        try {
            $query = LpjContract::with(['joContract.contract.customer', 'kasbons.kasbonContract', 'items']);

            if ($request->filled('id_jo_cont'))  $query->where('id_jo_cont', $request->id_jo_cont);
            if ($request->filled('no_lpj_cont')) $query->where('no_lpj_cont', 'like', '%' . $request->no_lpj_cont . '%');
            if ($request->filled('date_from'))   $query->where('date', '>=', $request->date_from);
            if ($request->filled('date_to'))     $query->where('date', '<=', $request->date_to);
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('no_lpj_cont', 'like', "%{$search}%")
                        ->orWhere('note', 'like', "%{$search}%")
                        ->orWhereHas('joContract', function ($q) use ($search) {
                            $q->where('no_jo_cont', 'like', "%{$search}%")
                                ->orWhere('title', 'like', "%{$search}%");
                        });
                });
            }

            $query->orderBy($request->get('sort_by', 'created_at'), $request->get('sort_order', 'desc'));
            $lpjContracts = $query->get();

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'data' => $lpjContracts]);
            }

            $joContracts    = JoContract::orderBy('no_jo_cont')->get();
            $currentFilters = [
                'id_jo_cont'  => $request->get('id_jo_cont', ''),
                'no_lpj_cont' => $request->get('no_lpj_cont', ''),
                'date_from'   => $request->get('date_from', ''),
                'date_to'     => $request->get('date_to', ''),
            ];

            return view('data.lpj-contract.index', compact('lpjContracts', 'joContracts', 'currentFilters'));
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Error retrieving LPJ contracts: ' . $e->getMessage());
        }
    }

    // ========================================
    // CREATE
    // ========================================

    public function create()
    {
        $joContracts  = JoContract::with(['contract', 'area'])->orderBy('no_jo_cont')->get();
        $previewNoLpj = IdGenerator::generateLpjNo('d01_lpj_cont', 'no_lpj_cont');

        return view('data.lpj-contract.create', compact('joContracts', 'previewNoLpj'));
    }

    // ========================================
    // STORE HEADER
    // kasbon_ids dipilih manual oleh user dari create view
    // ========================================

    public function storeHeader(Request $request)
    {
        Log::info('=== LpjContract Store Header START ===', ['data' => $request->all()]);

        try {
            $validator = Validator::make($request->all(), [
                'id_jo_cont'   => 'required|exists:b01_jo_cont,id_jo_cont',
                'date'         => 'required|date',
                'note'         => 'nullable|string',
                'evidence'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'kasbon_ids'   => 'required|array|min:1',
                'kasbon_ids.*' => 'required|exists:c01_kasbon_cont,id_kasbon_cont',
            ], [
                'kasbon_ids.required' => 'Please select at least 1 Cash Advance.',
                'kasbon_ids.min'      => 'Please select at least 1 Cash Advance.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            DB::beginTransaction();

            $idLpjCont    = IdGenerator::generate('D01', 'd01_lpj_cont', 'id_lpj_cont');
            $noLpjCont    = IdGenerator::generateLpjNo('d01_lpj_cont', 'no_lpj_cont');
            $evidencePath = null;

            if ($request->hasFile('evidence')) {
                $evidencePath = $request->file('evidence')->store('lpj/evidence', 'public');
            }

            // Amount dihitung hanya dari kasbon yang dipilih
            $amount = KasbonContractItem::whereHas('kasbonContract', function ($q) use ($request) {
                $q->whereIn('id_kasbon_cont', $request->kasbon_ids);
            })->sum('nilai_kasbon');

            $lpj = LpjContract::create([
                'id_lpj_cont' => $idLpjCont,
                'no_lpj_cont' => $noLpjCont,
                'id_jo_cont'  => $request->id_jo_cont,
                'date'        => $request->date,
                'amount'      => $amount,
                'note'        => $request->note,
                'evidence'    => $evidencePath,
            ]);

            // Insert hanya kasbon yang dipilih user — tidak semua kasbon JO
            foreach ($request->kasbon_ids as $kasbonContId) {
                LpjKasbon::create([
                    'id_lpj_kasbon'  => IdGenerator::generate('D02', 'd02_lpj_kasbon', 'id_lpj_kasbon'),
                    'id_lpj_cont'    => $idLpjCont,
                    'id_kasbon_cont' => $kasbonContId,
                ]);
            }

            DB::commit();
            Log::info('LpjContract Header Created', ['id_lpj_cont' => $idLpjCont]);

            return response()->json([
                'success'      => true,
                'message'      => 'LPJ header saved successfully',
                'redirect_url' => route('lpj-contract.edit', $lpj->id),
                'data'         => ['id' => $lpj->id, 'id_lpj_cont' => $idLpjCont],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LpjContract Store Header Failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to save LPJ header: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ========================================
    // EDIT
    // ========================================

    public function edit($id)
    {
        try {
            $lpj = LpjContract::with([
                'joContract.contract',
                'joContract.area',
                'kasbons.kasbonContract.items.joContractItem.invoice',
                'kasbons.kasbonContract.items.joContractPajak',
                'items',
            ])->findOrFail($id);

            $joContracts = JoContract::with(['contract', 'area'])->orderBy('no_jo_cont')->get();
            $invoices    = \App\Models\Master\Invoice::where('jo_ctg', 'contract')
                ->orderBy('invoice_ctg')->orderBy('invoice_typ')->get();

            $coaList = \App\Models\Master\ChartOfAccount::orderBy('no_account')->get();

            $joKurs = JoContractItem::where('id_jo_cont', $lpj->id_jo_cont)
                ->where('kurs_usd', '>', 0)
                ->orderBy('created_at', 'asc')
                ->select('kurs_usd', 'tgl_kurs_usd')
                ->first();

            $lpjItemsMap = $lpj->items->keyBy('id_kasbon_cont_item');
            $mergedItems = [];

            foreach ($lpj->kasbons as $lpjKasbon) {
                $kasbon = $lpjKasbon->kasbonContract;
                if (!$kasbon) continue;

                foreach ($kasbon->items as $kasbonItem) {
                    $isTaxRow   = ($kasbonItem->item_type ?? 'item') === 'tax';
                    $joContItem = $kasbonItem->joContractItem;
                    $joPajak    = $kasbonItem->joContractPajak;
                    $lpjItem    = $lpjItemsMap->get($kasbonItem->id_kasbon_cont_item);

                    if ($isTaxRow) {
                        // ── Tax / Pajak row ──
                        $mergedItems[] = [
                            'id_kasbon_cont_item'    => $kasbonItem->id_kasbon_cont_item,
                            'id_kasbon_cont'         => $kasbonItem->id_kasbon_cont,
                            'id_jo_cont_item'        => null,
                            'id_jo_cont_pajak'       => $kasbonItem->id_jo_cont_pajak,
                            'item_type'              => 'tax',
                            'id_kasbon_cont_no'      => $kasbon->id_kasbon_cont,
                            'invoice_typ'            => $joPajak?->nama_pajak ?? $kasbonItem->id_kasbon_cont_item,
                            'invoice_ctg'            => 'Tax',
                            'nilai_hpp_cont_item'    => (float) $kasbonItem->nilai_hpp_cont_item,
                            'nilai_kasbon'           => (float) $kasbonItem->nilai_kasbon,
                            'total_kasbon'           => (float) $kasbonItem->total_kasbon,
                            'id_lpj_cont_item'       => $lpjItem?->id ?? null,
                            'amount_lpj'             => $lpjItem ? (float) $lpjItem->amount_lpj : 0.0,
                            'has_lpj'                => $lpjItem !== null,
                            'id_md_chart_of_account' => $lpjItem?->id_md_chart_of_account ?? null,
                            'coa_no'                 => $lpjItem?->chartOfAccount?->no_account ?? null,
                            'coa_name'               => $lpjItem?->chartOfAccount?->account_name ?? null,
                            'origin_lpj_cont'        => null,
                            'is_orphaned'            => false,
                        ];
                    } else {
                        // ── Regular item row ──
                        $mergedItems[] = [
                            'id_kasbon_cont_item'    => $kasbonItem->id_kasbon_cont_item,
                            'id_kasbon_cont'         => $kasbonItem->id_kasbon_cont,
                            'id_jo_cont_item'        => $kasbonItem->id_jo_cont_item,
                            'id_jo_cont_pajak'       => null,
                            'item_type'              => 'item',
                            'id_kasbon_cont_no'      => $kasbon->id_kasbon_cont,
                            'invoice_typ'            => $joContItem?->invoice?->invoice_typ ?? '-',
                            'invoice_ctg'            => $joContItem?->invoice?->invoice_ctg ?? '-',
                            'nilai_hpp_cont_item'    => (float) $kasbonItem->nilai_hpp_cont_item,
                            'nilai_kasbon'           => (float) $kasbonItem->nilai_kasbon,
                            'total_kasbon'           => (float) $kasbonItem->total_kasbon,
                            'id_lpj_cont_item'       => $lpjItem?->id ?? null,
                            'amount_lpj'             => $lpjItem ? (float) $lpjItem->amount_lpj : 0.0,
                            'has_lpj'                => $lpjItem !== null,
                            'id_md_chart_of_account' => $lpjItem?->id_md_chart_of_account ?? null,
                            'coa_no'                 => $lpjItem?->chartOfAccount?->no_account ?? null,
                            'coa_name'               => $lpjItem?->chartOfAccount?->account_name ?? null,
                            'origin_lpj_cont'        => $joContItem?->origin_lpj_cont ?? null,
                            'is_orphaned'            => $joContItem === null,
                        ];
                    }
                }
            }

            return view('data.lpj-contract.edit', compact(
                'lpj',
                'joContracts',
                'invoices',
                'mergedItems',
                'joKurs',
                'coaList'
            ));
        } catch (\Exception $e) {
            Log::error('LpjContract Edit Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Error loading LPJ: ' . $e->getMessage());
        }
    }

    // ========================================
    // UPDATE HEADER
    // ========================================

    public function updateHeader(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'date'     => 'required|date',
                'note'     => 'nullable|string',
                'evidence' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            DB::beginTransaction();

            $lpj          = LpjContract::findOrFail($id);
            $evidencePath = $lpj->evidence;

            if ($request->hasFile('evidence')) {
                if ($evidencePath) Storage::disk('public')->delete($evidencePath);
                $evidencePath = $request->file('evidence')->store('lpj/evidence', 'public');
            }

            $lpj->update([
                'date'     => $request->date,
                'note'     => $request->note,
                'evidence' => $evidencePath,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'LPJ header updated successfully', 'data' => $lpj]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LpjContract Update Header Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to update LPJ header: ' . $e->getMessage()], 500);
        }
    }

    // ========================================
    // BULK SAVE ITEMS
    // Validasi: amount_lpj tidak boleh melebihi nilai_kasbon item tersebut
    // ========================================

    public function bulkSaveItems(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'items'                          => 'required|array',
            'items.*.id_kasbon_cont_item'    => 'required',
            'items.*.id_jo_cont_item'        => 'nullable',
            'items.*.item_type'              => 'nullable|in:item,tax',
            'items.*.amount_lpj'             => 'required|numeric|min:0',
            'items.*.id_md_chart_of_account' => 'nullable|exists:a13_md_chart_of_account,id_md_chart_of_account',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        try {
            $lpj = LpjContract::findOrFail($id);
            DB::beginTransaction();

            foreach ($request->items as $itemData) {
                $amountLpj  = (float) $itemData['amount_lpj'];
                $coa        = $itemData['id_md_chart_of_account'] ?? null;
                $isTaxRow   = ($itemData['item_type'] ?? 'item') === 'tax';
                $joContItem = $isTaxRow ? null : ($itemData['id_jo_cont_item'] ?? null);


                $existing = LpjContractItem::where('id_lpj_cont', $lpj->id_lpj_cont)
                    ->where('id_kasbon_cont_item', $itemData['id_kasbon_cont_item'])
                    ->first();

                if ($existing) {
                    $oldAmount = (float) $existing->amount_lpj;
                    $oldCoa    = $existing->id_md_chart_of_account;
                    if ($amountLpj > 0) {
                        $existing->update(['amount_lpj' => $amountLpj, 'id_md_chart_of_account' => $coa]);
                        // Sinkronisasi COA: LPJ = pengeluaran → decrement
                        if ($oldCoa !== $coa) {
                            if ($oldCoa && $oldAmount > 0) ChartOfAccount::where('id_md_chart_of_account', $oldCoa)->increment('current_balance', $oldAmount);
                            if ($coa && $amountLpj > 0) ChartOfAccount::where('id_md_chart_of_account', $coa)->decrement('current_balance', $amountLpj);
                        } elseif ($coa) {
                            $diff = $amountLpj - $oldAmount;
                            if ($diff > 0) ChartOfAccount::where('id_md_chart_of_account', $coa)->decrement('current_balance', $diff);
                            elseif ($diff < 0) ChartOfAccount::where('id_md_chart_of_account', $coa)->increment('current_balance', abs($diff));
                        }
                    } else {
                        if ($oldCoa && $oldAmount > 0) ChartOfAccount::where('id_md_chart_of_account', $oldCoa)->increment('current_balance', $oldAmount);
                        $existing->delete();
                    }
                } elseif ($amountLpj > 0) {
                    LpjContractItem::create([
                        'id_lpj_cont_item'       => IdGenerator::generate('D03', 'd03_lpj_cont_item', 'id_lpj_cont_item'),
                        'id_lpj_cont'            => $lpj->id_lpj_cont,
                        'id_kasbon_cont_item'    => $itemData['id_kasbon_cont_item'],
                        'id_jo_cont_item'        => $joContItem,
                        'item_type'              => $isTaxRow ? 'tax' : 'item',
                        'amount_lpj'             => $amountLpj,
                        'id_md_chart_of_account' => $coa,
                    ]);
                    if ($coa) ChartOfAccount::where('id_md_chart_of_account', $coa)->decrement('current_balance', $amountLpj);
                }
            }

            // Recompute amount dari kasbon yang terkait LPJ ini
            $kasbonIds = $lpj->kasbons->pluck('id_kasbon_cont');
            $amount    = KasbonContractItem::whereIn('id_kasbon_cont', $kasbonIds)->sum('nilai_kasbon');
            $lpj->update(['amount' => $amount]);

            DB::commit();

            $totals = LpjContractItem::where('id_lpj_cont', $lpj->id_lpj_cont)
                ->selectRaw('SUM(amount_lpj) as total_amount_lpj')->first();

            return response()->json(['success' => true, 'message' => 'Items saved successfully', 'totals' => $totals]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LpjContract bulkSaveItems failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to save items: ' . $e->getMessage()], 500);
        }
    }

    // ========================================
    // STORE NEW ITEM FROM LPJ
    // ========================================

    public function storeNewItem(Request $request, $id)
    {
        Log::info('=== LpjContract Store New Item START ===', ['data' => $request->all()]);

        $validator = Validator::make($request->all(), [
            'id_md_invoice'          => 'required|exists:a04_md_invoice,id_md_invoice',
            'invoice_ctg'            => 'required|string',
            'id_kasbon_cont'         => 'required|exists:c01_kasbon_cont,id_kasbon_cont',
            'pendapatan_idr'         => 'nullable|numeric|min:0',
            'pendapatan_usd'         => 'nullable|numeric|min:0',
            'hpp_ops'                => 'nullable|numeric|min:0',
            'nilai_kasbon'           => 'required|numeric|min:0',
            'amount_lpj'             => 'required|numeric|min:0',
            'id_md_chart_of_account' => 'nullable|exists:a13_md_chart_of_account,id_md_chart_of_account',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }


        try {
            $lpj = LpjContract::findOrFail($id);
            DB::beginTransaction();

            $pendapatanIDR = (float) ($request->pendapatan_idr ?? 0);
            $pendapatanUSD = (float) ($request->pendapatan_usd ?? 0);
            $hppOps        = (float) ($request->hpp_ops ?? 0);

            $joKursItem = JoContractItem::where('id_jo_cont', $lpj->id_jo_cont)
                ->where('kurs_usd', '>', 0)
                ->orderBy('created_at', 'asc')
                ->first();

            $kursUSD      = $joKursItem ? (float) $joKursItem->kurs_usd : 0;
            $tglKursUSD   = $joKursItem ? $joKursItem->tgl_kurs_usd : null;
            $hargajualIDR = $pendapatanIDR > 0 ? $pendapatanIDR : ($pendapatanUSD * $kursUSD);

            // 1. b02_jo_cont_item
            $maxJoItemId = DB::table('b02_jo_cont_item')
                ->lockForUpdate()
                ->selectRaw('MAX(CAST(id_jo_cont_item AS UNSIGNED)) as max_id')
                ->value('max_id');
            $newJoItemId = (string)(((int) $maxJoItemId) + 1);

            $joItem = JoContractItem::create([
                'id_jo_cont_item' => $newJoItemId,
                'id_jo_cont'      => $lpj->id_jo_cont,
                'id_md_invoice'   => $request->id_md_invoice,
                'pendapatan_idr'  => $pendapatanIDR,
                'pendapatan_usd'  => $pendapatanUSD,
                'kurs_usd'        => $pendapatanUSD > 0 ? $kursUSD : 0,
                'tgl_kurs_usd'    => $pendapatanUSD > 0 ? $tglKursUSD : null,
                'hpp_ops'         => $hppOps,
                'hargajual_idr'   => $hargajualIDR,
                'note'            => null,
                'origin_lpj_cont' => $lpj->id_lpj_cont,
            ]);

            // 2. c02_kasbon_cont_item
            $maxKasbonItemId = DB::table('c02_kasbon_cont_item')
                ->lockForUpdate()
                ->selectRaw('MAX(CAST(id_kasbon_cont_item AS UNSIGNED)) as max_id')
                ->value('max_id');
            $newKasbonItemId = (string)(((int) $maxKasbonItemId) + 1);
            $totalKasbon     = $hppOps - $nilaiKasbon;

            KasbonContractItem::create([
                'id_kasbon_cont_item' => $newKasbonItemId,
                'id_kasbon_cont'      => $request->id_kasbon_cont,
                'id_jo_cont_item'     => $newJoItemId,
                'nilai_hpp_cont_item' => $hppOps,
                'nilai_kasbon'        => $nilaiKasbon,
                'total_kasbon'        => $totalKasbon,
                'origin_lpj_cont'     => $lpj->id_lpj_cont,
            ]);

            // 3. d03_lpj_cont_item
            $lpjItem = LpjContractItem::create([
                'id_lpj_cont_item'       => IdGenerator::generate('D03', 'd03_lpj_cont_item', 'id_lpj_cont_item'),
                'id_lpj_cont'            => $lpj->id_lpj_cont,
                'id_kasbon_cont_item'    => $newKasbonItemId,
                'id_jo_cont_item'        => $newJoItemId,
                'amount_lpj'             => $amountLpj,
                'id_md_chart_of_account' => $request->id_md_chart_of_account ?? null,
            ]);

            // Sinkronisasi COA: LPJ = pengeluaran → decrement
            if ($request->id_md_chart_of_account && $amountLpj > 0) {
                ChartOfAccount::where('id_md_chart_of_account', $request->id_md_chart_of_account)
                    ->decrement('current_balance', $amountLpj);
            }

            // Recompute amount
            $kasbonIds = $lpj->kasbons->pluck('id_kasbon_cont');
            $amount    = KasbonContractItem::whereIn('id_kasbon_cont', $kasbonIds)->sum('nilai_kasbon');
            $lpj->update(['amount' => $amount]);

            DB::commit();
            Log::info('LpjContract New Item Stored', ['jo_item' => $newJoItemId, 'kasbon_item' => $newKasbonItemId]);

            return response()->json([
                'success' => true,
                'message' => 'New item added successfully',
                'data'    => [
                    'id_lpj_cont_item'       => $lpjItem->id,
                    'id_kasbon_cont_item'     => $newKasbonItemId,
                    'id_jo_cont_item'         => $newJoItemId,
                    'invoice_typ'             => $joItem->invoice?->invoice_typ ?? '-',
                    'invoice_ctg'             => $request->invoice_ctg,
                    'nilai_hpp_cont_item'     => $hppOps,
                    'nilai_kasbon'            => $nilaiKasbon,
                    'total_kasbon'            => $totalKasbon,
                    'amount_lpj'              => $amountLpj,
                    'id_kasbon_cont_no'       => $request->id_kasbon_cont,
                    'has_lpj'                 => true,
                    'hargajual_idr'           => $hargajualIDR,
                    'kurs_usd'                => $kursUSD,
                    'id_md_chart_of_account'  => $request->id_md_chart_of_account ?? null,
                    'coa_no'                  => null,
                    'coa_name'                => null,
                    'origin_lpj_cont'         => $lpj->id_lpj_cont,
                    'is_orphaned'             => false,
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LpjContract Store New Item Failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to add new item: ' . $e->getMessage()], 500);
        }
    }

    // ========================================
    // GET KURS DARI JO (readonly)
    // ========================================

    public function getJoKurs(Request $request)
    {
        try {
            $idJoCont = $request->get('id_jo_cont');
            if (!$idJoCont) {
                return response()->json(['success' => false, 'message' => 'id_jo_cont is required'], 422);
            }

            $kursItem = JoContractItem::where('id_jo_cont', $idJoCont)
                ->where('kurs_usd', '>', 0)
                ->orderBy('created_at', 'asc')
                ->select('kurs_usd', 'tgl_kurs_usd')
                ->first();

            if (!$kursItem) {
                return response()->json(['success' => true, 'has_kurs' => false, 'kurs_usd' => 0]);
            }

            return response()->json([
                'success'      => true,
                'has_kurs'     => true,
                'kurs_usd'     => (float) $kursItem->kurs_usd,
                'tgl_kurs_usd' => $kursItem->tgl_kurs_usd?->format('d/m/Y H:i'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ========================================
    // GET KASBONS BY JO
    // ========================================

    public function getKasbonsByJo(Request $request)
    {
        try {
            $idJoCont = $request->get('id_jo_cont');
            if (!$idJoCont) {
                return response()->json(['success' => false, 'message' => 'id_jo_cont is required'], 422);
            }

            $kasbons = KasbonContract::where('id_jo_cont', $idJoCont)
                ->with(['items.joContractItem.invoice'])
                ->get()
                ->map(fn($k) => [
                    'id_kasbon_cont' => $k->id_kasbon_cont,
                    'tgl_kasbon'     => $k->tgl_kasbon?->format('d/m/Y'),
                    'total_kasbon'   => (float) $k->items->sum('nilai_kasbon'),
                    'items_count'    => $k->items->count(),
                ]);

            $response = [
                'success'      => true,
                'data'         => $kasbons,
                'total_amount' => $kasbons->sum('total_kasbon'),
            ];

            $detailKasbonId = $request->get('detail_kasbon');
            if ($detailKasbonId) {
                $kasbon = KasbonContract::where('id_kasbon_cont', $detailKasbonId)
                    ->with(['items.joContractItem.invoice', 'items.joContractPajak'])
                    ->first();

                if ($kasbon) {
                    $response['kasbon_detail'] = [
                        'id_kasbon_cont' => $kasbon->id_kasbon_cont,
                        'tgl_kasbon'     => $kasbon->tgl_kasbon?->format('d/m/Y'),
                        'items'          => $kasbon->items->map(function ($item) {
                            $isTax   = ($item->item_type ?? 'item') === 'tax';
                            $joPajak = $item->joContractPajak;
                            return [
                                'id_kasbon_cont_item' => $item->id_kasbon_cont_item,
                                'item_type'           => $isTax ? 'tax' : 'item',
                                'invoice_typ'         => $isTax
                                    ? ($joPajak?->nama_pajak ?? '—')
                                    : ($item->joContractItem?->invoice?->invoice_typ ?? '—'),
                                'invoice_ctg'         => $isTax
                                    ? 'Tax'
                                    : ($item->joContractItem?->invoice?->invoice_ctg ?? '—'),
                                'nilai_hpp_cont_item' => (float) $item->nilai_hpp_cont_item,
                                'nilai_kasbon'        => (float) $item->nilai_kasbon,
                                'total_kasbon'        => (float) $item->total_kasbon,
                            ];
                        })->values(),
                    ];
                }
            }

            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ========================================
    // REFRESH KASBONS
    // ========================================

    public function refreshKasbons(Request $request, $id)
    {
        try {
            $lpj = LpjContract::with('kasbons')->findOrFail($id);

            $allKasbons  = KasbonContract::where('id_jo_cont', $lpj->id_jo_cont)
                ->with(['items'])->get();
            $existingIds = $lpj->kasbons->pluck('id_kasbon_cont')->toArray();

            $newKasbons = $allKasbons
                ->filter(fn($k) => !in_array($k->id_kasbon_cont, $existingIds))
                ->map(fn($k) => [
                    'id_kasbon_cont' => $k->id_kasbon_cont,
                    'tgl_kasbon'     => $k->tgl_kasbon?->format('d/m/Y'),
                    'total_kasbon'   => (float) $k->items->sum('nilai_kasbon'),
                    'items_count'    => $k->items->count(),
                ])->values();

            return response()->json([
                'success'     => true,
                'new_kasbons' => $newKasbons,
                'found'       => $newKasbons->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ========================================
    // ADD KASBONS TO EXISTING LPJ
    // ========================================

    public function addKasbons(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'kasbon_ids'   => 'required|array|min:1',
            'kasbon_ids.*' => 'required|exists:c01_kasbon_cont,id_kasbon_cont',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        try {
            $lpj = LpjContract::findOrFail($id);
            DB::beginTransaction();

            $added = 0;
            foreach ($request->kasbon_ids as $kasbonContId) {
                $exists = LpjKasbon::where('id_lpj_cont', $lpj->id_lpj_cont)
                    ->where('id_kasbon_cont', $kasbonContId)
                    ->exists();

                if (!$exists) {
                    LpjKasbon::create([
                        'id_lpj_kasbon'  => IdGenerator::generate('D02', 'd02_lpj_kasbon', 'id_lpj_kasbon'),
                        'id_lpj_cont'    => $lpj->id_lpj_cont,
                        'id_kasbon_cont' => $kasbonContId,
                    ]);
                    $added++;
                }
            }

            $lpj->load('kasbons');
            $kasbonIds = $lpj->kasbons->pluck('id_kasbon_cont');
            $amount    = KasbonContractItem::whereIn('id_kasbon_cont', $kasbonIds)->sum('nilai_kasbon');
            $lpj->update(['amount' => $amount]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "{$added} cash advance(s) added to this LPJ.",
                'added'   => $added,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LpjContract addKasbons Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ========================================
    // SHOW
    // ========================================

    public function show(Request $request, $id)
    {
        try {
            $lpj = LpjContract::with([
                'joContract.contract.customer',
                'joContract.area',
                'kasbons.kasbonContract.items.joContractItem.invoice',
                'kasbons.kasbonContract.items.joContractPajak',
                'items.chartOfAccount',
            ])->findOrFail($id);

            // Build mergedItems sama seperti edit — dipakai blade show
            $lpjItemsMap = $lpj->items->keyBy('id_kasbon_cont_item');
            $mergedItems = [];

            foreach ($lpj->kasbons as $lpjKasbon) {
                $kasbon = $lpjKasbon->kasbonContract;
                if (!$kasbon) continue;

                foreach ($kasbon->items as $kasbonItem) {
                    $isTaxRow   = ($kasbonItem->item_type ?? 'item') === 'tax';
                    $joContItem = $kasbonItem->joContractItem;
                    $joPajak    = $kasbonItem->joContractPajak;
                    $lpjItem    = $lpjItemsMap->get($kasbonItem->id_kasbon_cont_item);

                    if ($isTaxRow) {
                        $mergedItems[] = [
                            'id_kasbon_cont_no'   => $kasbon->id_kasbon_cont,
                            'invoice_ctg'         => 'Tax',
                            'invoice_typ'         => $joPajak?->nama_pajak ?? $kasbonItem->id_kasbon_cont_item,
                            'item_type'           => 'tax',
                            'nilai_hpp_cont_item' => (float) $kasbonItem->nilai_hpp_cont_item,
                            'nilai_kasbon'        => (float) $kasbonItem->nilai_kasbon,
                            'amount_lpj'          => $lpjItem ? (float) $lpjItem->amount_lpj : 0.0,
                            'has_lpj'             => $lpjItem !== null,
                            'coa_no'              => $lpjItem?->chartOfAccount?->no_account ?? null,
                            'coa_name'            => $lpjItem?->chartOfAccount?->account_name ?? null,
                            'is_orphaned'         => false,
                        ];
                    } else {
                        $mergedItems[] = [
                            'id_kasbon_cont_no'   => $kasbon->id_kasbon_cont,
                            'invoice_ctg'         => $joContItem?->invoice?->invoice_ctg ?? '-',
                            'invoice_typ'         => $joContItem?->invoice?->invoice_typ ?? '-',
                            'item_type'           => 'item',
                            'nilai_hpp_cont_item' => (float) $kasbonItem->nilai_hpp_cont_item,
                            'nilai_kasbon'        => (float) $kasbonItem->nilai_kasbon,
                            'amount_lpj'          => $lpjItem ? (float) $lpjItem->amount_lpj : 0.0,
                            'has_lpj'             => $lpjItem !== null,
                            'coa_no'              => $lpjItem?->chartOfAccount?->no_account ?? null,
                            'coa_name'            => $lpjItem?->chartOfAccount?->account_name ?? null,
                            'is_orphaned'         => $joContItem === null,
                        ];
                    }
                }
            }

            $summary = [
                'total_kasbon'     => $lpj->amount,
                'total_amount_lpj' => $lpj->items->sum('amount_lpj'),
                'total_items'      => count($mergedItems),
                'total_kasbons'    => $lpj->kasbons->count(),
            ];

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'data' => $lpj, 'summary' => $summary]);
            }

            return view('data.lpj-contract.show', compact('lpj', 'summary', 'mergedItems'));
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Error loading LPJ: ' . $e->getMessage());
        }
    }

    // ========================================
    // DESTROY
    // ========================================

    public function destroy(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $lpj      = LpjContract::findOrFail($id);
            $lpjItems = LpjContractItem::where('id_lpj_cont', $lpj->id_lpj_cont)->get();

            foreach ($lpjItems as $lpjItem) {
                // Reverse COA balance sebelum hapus
                if ($lpjItem->id_md_chart_of_account && $lpjItem->amount_lpj > 0) {
                    ChartOfAccount::where('id_md_chart_of_account', $lpjItem->id_md_chart_of_account)
                        ->increment('current_balance', (float) $lpjItem->amount_lpj);
                }
                $kasbonItem = KasbonContractItem::find($lpjItem->id_kasbon_cont_item);
                if ($kasbonItem && $kasbonItem->origin_lpj_cont === $lpj->id_lpj_cont) {
                    JoContractItem::where('id_jo_cont_item', $kasbonItem->id_jo_cont_item)
                        ->where('origin_lpj_cont', $lpj->id_lpj_cont)->delete();
                    $kasbonItem->delete();
                }
                $lpjItem->delete();
            }

            LpjKasbon::where('id_lpj_cont', $lpj->id_lpj_cont)->delete();
            if ($lpj->evidence) Storage::disk('public')->delete($lpj->evidence);
            $lpj->delete();

            DB::commit();
            \App\Models\ActivityLog::record('delete', 'Data LPJ Contract berhasil dihapus', 'LPJ Contract');

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'LPJ Contract deleted successfully']);
            }
            return redirect()->route('lpj-contract.index')->with('success', 'LPJ Contract deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LpjContract Destroy Failed', ['id' => $id, 'error' => $e->getMessage()]);
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Error deleting LPJ: ' . $e->getMessage());
        }
    }

    // ========================================
    // EXPORT PDF (single LPJ)
    // ========================================

    public function exportPdf($id)
    {
        try {
            $lpj = LpjContract::with([
                'joContract.contract',
                'joContract.area',
                'kasbons.kasbonContract.items.joContractItem.invoice',
                'kasbons.kasbonContract.items.joContractPajak',
                'items.kasbonContractItem',
                'items.chartOfAccount',
            ])->findOrFail($id);

            $totalLpj  = $lpj->items->sum('amount_lpj');
            $terbilang = $this->toTerbilang((int) round($totalLpj)) . ' Rupiah';

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'data.lpj-contract.pdf',
                compact('lpj', 'terbilang')
            )
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled'      => false,
                    'defaultFont'          => 'Arial',
                    'dpi'                  => 150,
                ]);

            // Add top margin on page 2+ via Dompdf callback (CSS @page unreliable in Dompdf)
            $dompdf = $pdf->getDomPDF();
            $dompdf->setCallbacks([
                [
                    'event' => 'begin_page_reflow',
                    'f'     => function ($frame, $canvas, $fontMetrics) {
                        if ($canvas->get_page_number() > 1) {
                            $cb     = $frame->get_containing_block();
                            $topPts = 56.69; // 20mm in points (1mm = 2.8346pt)
                            $frame->set_containing_block(
                                $cb['x'],
                                $cb['y'] + $topPts,
                                $cb['w'],
                                $cb['h'] - $topPts
                            );
                        }
                    },
                ],
            ]);

            $filename = 'LPJ-Contract-'
                . str_replace(['/', '\\'], '-', $lpj->no_lpj_cont ?? $id)
                . '.pdf';

            return $pdf->stream($filename);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'LPJ Contract not found'], 404);
            }
            return back()->with('error', 'LPJ Contract not found');
        } catch (\Exception $e) {
            Log::error('LPJ Contract Export PDF Failed', ['id' => $id, 'error' => $e->getMessage()]);
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to export PDF: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Failed to export PDF: ' . $e->getMessage());
        }
    }

    // ========================================
    // EXPORT LIST (excel / pdf)
    // ========================================

    public function export(Request $request)
    {
        try {
            $query = LpjContract::with(['joContract', 'kasbons', 'items']);

            if ($request->filled('id_jo_cont'))  $query->where('id_jo_cont', $request->id_jo_cont);
            if ($request->filled('no_lpj_cont')) $query->where('no_lpj_cont', 'like', '%' . $request->no_lpj_cont . '%');
            if ($request->filled('date_from'))   $query->where('date', '>=', $request->date_from);
            if ($request->filled('date_to'))     $query->where('date', '<=', $request->date_to);

            $lpjContracts = $query->orderBy('date', 'desc')->get();
            $format       = $request->get('format', 'excel');

            if ($format === 'pdf') {
                $filters = [
                    'no_lpj_cont' => $request->get('no_lpj_cont', ''),
                    'id_jo_cont'  => $request->get('id_jo_cont', ''),
                    'date_from'   => $request->get('date_from', ''),
                    'date_to'     => $request->get('date_to', ''),
                ];

                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                    'data.lpj-contract.export_pdf',
                    compact('lpjContracts', 'filters')
                )->setPaper('a4', 'landscape');

                return $pdf->stream('lpj_contract_' . date('Ymd_His') . '.pdf');
            }

            return (new LpjContractExport($lpjContracts))->download();
        } catch (\Exception $e) {
            Log::error('LPJ Contract Export Failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    // ========================================
    // DESTROY ORPHANED KASBON ITEM
    // ========================================

    public function destroyOrphanedKasbonItem(Request $request, $kasbonContItemId)
    {
        try {
            DB::beginTransaction();

            $kasbonItem  = KasbonContractItem::findOrFail($kasbonContItemId);
            $joItemExists = JoContractItem::where('id_jo_cont_item', $kasbonItem->id_jo_cont_item)->exists();

            if ($joItemExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'This item is not orphaned — its JO item still exists.',
                ], 422);
            }

            LpjContractItem::where('id_kasbon_cont_item', $kasbonContItemId)->delete();
            $kasbonItem->delete();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Orphaned item deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('destroyOrphanedKasbonItem failed', ['id' => $kasbonContItemId, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ========================================
    // TERBILANG — Indonesian number-to-words helper
    // ========================================

    private function toTerbilang(int $number): string
    {
        if ($number < 0) return 'minus ' . $this->toTerbilang(abs($number));

        $words = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];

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
}
