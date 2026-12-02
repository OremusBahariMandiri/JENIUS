<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Data\JoTramper;
use App\Models\Data\JoTramperItem;
use App\Models\Master\Customer;
use App\Models\Master\Port;
use App\Models\Master\Invoice;
use App\Helpers\IdGenerator;
use App\Models\Data\KasbonTramperItem;
use App\Models\Data\LpjTramper;
use App\Models\Data\LpjTramperItem;
use App\Models\Master\Vessel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\Data\JoTramperPajak;
use App\Models\Master\Pajak;
use App\Traits\LogsActivity;
use App\Models\Data\InvoicePembayaranTramper;
use App\Models\Data\InvoicePembayaranTramperItem;
use App\Models\Data\MutasiPembayaranDetail;
use App\Models\Data\MutasiPenerimaanDetail;

class JoTramperController extends Controller
{
    use LogsActivity;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = JoTramper::with(['customer', 'port', 'vessel', 'items']);

            // ---- Filter: JO Number ----
            if ($request->filled('no_jo')) {
                $query->where('no_jo_tram', 'like', '%' . $request->no_jo . '%');
            }

            // ---- Filter: Customer (select) ----
            if ($request->filled('id_md_cust')) {
                $query->where('id_md_cust', $request->id_md_cust);
            }

            // ---- Filter: Vessel (select) ----
            if ($request->filled('id_md_vessel')) {
                $query->where('id_md_vessel', $request->id_md_vessel);
            }

            // ---- Filter: Port (select) ----
            if ($request->filled('id_md_port')) {
                $query->where('id_md_port', $request->id_md_port);
            }

            // ---- Filter: Title ----
            if ($request->filled('title')) {
                $query->where('title', 'like', '%' . $request->title . '%');
            }

            // ---- Legacy search (JSON API) ----
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('id_jo_tram', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('note', 'like', "%{$search}%")
                        ->orWhere('sts_proses', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($q) use ($search) {
                            $q->where('customer', 'like', "%{$search}%")
                                ->orWhere('no_customer', 'like', "%{$search}%");
                        })
                        ->orWhereHas('port', function ($q) use ($search) {
                            $q->where('name_port', 'like', "%{$search}%")
                                ->orWhere('no_port', 'like', "%{$search}%");
                        });
                });
            }

            $sortBy    = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $joTrampers = $query->get();

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'data' => $joTrampers]);
            }

            $customers = Customer::orderBy('customer')->get();
            $ports     = Port::orderBy('name_port')->get();
            $vessels   = Vessel::orderBy('vessel_name')->get();

            // Label filter aktif
            $currentFilters = [
                'no_jo'      => $request->get('no_jo', ''),
                'id_md_cust' => $request->get('id_md_cust', ''),
                'id_md_vessel' => $request->get('id_md_vessel', ''),
                'id_md_port' => $request->get('id_md_port', ''),
                'title'      => $request->get('title', ''),
            ];

            if (!empty($currentFilters['id_md_cust'])) {
                $c = $customers->firstWhere('id_md_cust', $currentFilters['id_md_cust']);
                $currentFilters['customer_label'] = $c ? $c->customer : $currentFilters['id_md_cust'];
            }
            if (!empty($currentFilters['id_md_vessel'])) {
                $v = $vessels->firstWhere('id_md_vessel', $currentFilters['id_md_vessel']);
                $currentFilters['vessel_label'] = $v ? $v->vessel_name : $currentFilters['id_md_vessel'];
            }
            if (!empty($currentFilters['id_md_port'])) {
                $p = $ports->firstWhere('id_md_port', $currentFilters['id_md_port']);
                $currentFilters['port_label'] = $p ? $p->name_port : $currentFilters['id_md_port'];
            }

            return view('data.jo-tramper.index', compact(
                'joTrampers',
                'customers',
                'ports',
                'vessels',
                'currentFilters'
            ));
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error retrieving JO Trampers: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Error retrieving JO Trampers: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('customer')->get();
        $ports     = Port::orderBy('name_port')->get();
        $invoices = Invoice::where('jo_ctg', 'tramper')->orderBy('invoice_ctg')->orderBy('invoice_typ')->get();
        $vessels = Vessel::orderBy('vessel_name')->get();
        $previewNoJot = IdGenerator::generateDocNo('b03_jo_tram', 'no_jo_tram');

        return view('data.jo-tramper.create', compact('customers', 'ports', 'invoices', 'vessels', 'previewNoJot'));
    }

    // =========================================================================
    // REALTIME AUTO-SAVE METHODS
    // =========================================================================

    /**
     * Store JO Tramper Header (Realtime Auto-save via AJAX)
     */
    public function storeHeader(Request $request)
    {
        Log::info('=== JO Tramper Store Header Request START ===', ['data' => $request->all()]);

        try {
            $validator = Validator::make($request->all(), [
                'id_md_cust' => 'required|exists:a01_md_customer,id_md_cust',
                'id_md_port' => 'required|exists:a06_md_port,id_md_port',
                'id_md_vessel' => 'nullable|exists:a05_md_vessel,id_md_vessel',
                'tgl_jo_tram'  => 'required|date',
                'date_start' => 'required|date',
                'date_end'   => 'required|date|after_or_equal:date_start',
                'title'      => 'required|string|max:255',
                'note'       => 'nullable|string',
            ], [
                'id_md_cust.required'     => 'Customer is required',
                'id_md_cust.exists'       => 'Selected customer does not exist',
                'id_md_port.required'     => 'Port is required',
                'id_md_port.exists'       => 'Selected port does not exist',
                'date_start.required'     => 'Start date is required',
                'date_end.required'       => 'End date is required',
                'date_end.after_or_equal' => 'End date must be after or equal to start date',
                'title.required'          => 'Title is required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $newJoTramId = IdGenerator::generate('B03', 'b03_jo_tram', 'id_jo_tram');
            $noJoTram = IdGenerator::generateDocNo('b03_jo_tram', 'no_jo_tram');

            DB::table('b03_jo_tram')->insert([
                'id_jo_tram' => $newJoTramId,
                'no_jo_tram'   => $noJoTram,
                'tgl_jo_tram'  => $request->tgl_jo_tram,
                'id_md_cust' => $request->id_md_cust,
                'id_md_port' => $request->id_md_port,
                'id_md_vessel' => $request->id_md_vessel,
                'date_start' => $request->date_start,
                'date_end'   => $request->date_end,
                'title'      => $request->title,
                'note'       => $request->note,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            Log::info('JO Tramper Header Created Successfully', ['id_jo_tram' => $newJoTramId]);

            return response()->json([
                'success'      => true,
                'message'      => 'JO Tramper header saved successfully',
                'redirect_url' => route('jo-tramper.edit', $newJoTramId),
                'data'         => [
                    'id'         => $newJoTramId,
                    'id_md_cust' => $request->id_md_cust,
                    'id_md_port' => $request->id_md_port,
                    'id_md_vessel' => $request->id_md_vessel,
                    'date_start' => $request->date_start,
                    'date_end'   => $request->date_end,
                    'title'      => $request->title,
                    'note'       => $request->note,
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('JO Tramper Store Header Failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to save JO Tramper header', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update JO Tramper Header (Realtime Auto-save via AJAX)
     */
    public function updateHeader(Request $request, $id)
    {
        Log::info('=== JO Tramper Update Header Request START ===', ['id' => $id, 'data' => $request->all()]);

        try {
            $validator = Validator::make($request->all(), [
                'id_md_cust' => 'required|exists:a01_md_customer,id_md_cust',
                'id_md_port' => 'required|exists:a06_md_port,id_md_port',
                'id_md_vessel' => 'nullable|exists:a05_md_vessel,id_md_vessel',
                'tgl_jo_tram'  => 'required|date',
                'date_start' => 'required|date',
                'date_end'   => 'required|date|after_or_equal:date_start',
                'title'      => 'required|string|max:255',
                'note'       => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            $joTramper = JoTramper::where('id_jo_tram', (string) $id)->firstOrFail();

            $joTramper->update([
                'tgl_jo_tram'  => $request->tgl_jo_tram,
                'id_md_cust' => $request->id_md_cust,
                'id_md_port' => $request->id_md_port,
                'id_md_vessel' => $request->id_md_vessel,
                'date_start' => $request->date_start,
                'date_end'   => $request->date_end,
                'title'      => $request->title,
                'note'       => $request->note,
            ]);

            DB::commit();

            $joTramper->load(['customer', 'port']);

            return response()->json([
                'success' => true,
                'message' => 'JO Tramper header updated successfully',
                'data'    => $joTramper
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('JO Tramper Update Header Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to update JO Tramper header', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store JO Tramper Item (Realtime Auto-save via AJAX)
     */
    public function storeItem(Request $request)
    {
        Log::info('=== JO Tramper Store Item Request START ===', ['data' => $request->all()]);

        try {
            $rules = [
                'id_jo_tram'    => 'required|exists:b03_jo_tram,id_jo_tram',
                'id_md_invoice' => 'required|exists:a04_md_invoice,id_md_invoice',
                'id_md_vessel' => 'nullable|exists:a05_md_vessel,id_md_vessel',
                'invoice_ctg'   => 'required|string',
                'pendapatan_idr' => 'nullable|numeric|min:0',
                'pendapatan_usd' => 'nullable|numeric|min:0',
                'hpp_ops'        => 'nullable|numeric|min:0',
                'note' => 'nullable|string',
            ];

            if ($request->pendapatan_usd && $request->pendapatan_usd > 0) {
                $rules['kurs_usd']     = 'required|numeric|min:0';
                $rules['tgl_kurs_usd'] = 'required|date';
            } else {
                $rules['kurs_usd']     = 'nullable|numeric|min:0';
                $rules['tgl_kurs_usd'] = 'nullable|date';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            $pendapatanIDR = $request->pendapatan_idr ?? 0;
            $pendapatanUSD = $request->pendapatan_usd ?? 0;
            $kursUSD       = $request->kurs_usd ?? 0;
            $hppOps        = $request->hpp_ops ?? 0;

            $hargajualIDR = $pendapatanIDR > 0
                ? $pendapatanIDR
                : ($pendapatanUSD * $kursUSD);

            $item = JoTramperItem::create([
                'id_jo_tram'     => $request->id_jo_tram,
                'id_md_invoice'  => $request->id_md_invoice,
                'id_md_vessel' => $request->id_md_vessel,
                'pendapatan_idr' => $pendapatanIDR,
                'pendapatan_usd' => $pendapatanUSD,
                'kurs_usd'       => $kursUSD,
                'tgl_kurs_usd'   => $request->tgl_kurs_usd,
                'hpp_ops'        => $hppOps,
                'hargajual_idr'  => $hargajualIDR,
                'note' => $request->note,
            ]);

            $item->load('invoice');

            DB::commit();

            // Auto-sync: tambahkan item ke semua invoice tramper yang terkait JO ini
            try {
                $invoices = InvoicePembayaranTramper::where('id_jo_tram', $request->id_jo_tram)->get();
                foreach ($invoices as $inv) {
                    $exists = InvoicePembayaranTramperItem::where('id_invoice_tramper', $inv->id_invoice_tramper)
                        ->where('id_jo_tram_item', $item->id_jo_tram_item)
                        ->exists();
                    if (!$exists) {
                        InvoicePembayaranTramperItem::create([
                            'id_invoice_tramper'   => $inv->id_invoice_tramper,
                            'id_jo_tram_item'      => $item->id_jo_tram_item,
                            'item_type'            => 'regular',
                            'nominal_invoice'      => 0,
                            'nominal_invoice_usd'  => 0,
                            'is_reimbursement'     => false,
                        ]);
                    }
                }
                Log::info('Invoice items auto-synced for new JO tramper item', [
                    'id_jo_tram_item' => $item->id_jo_tram_item,
                    'invoice_count'   => $invoices->count(),
                ]);
            } catch (\Exception $syncEx) {
                Log::error('Invoice auto-sync failed (non-fatal)', ['error' => $syncEx->getMessage()]);
            }

            Log::info('JO Tramper Item Created Successfully', ['id_jo_tram_item' => $item->id_jo_tram_item]);

            return response()->json([
                'success' => true,
                'message' => 'Item added successfully',
                'data'    => [
                    'id'              => $item->id_jo_tram_item,
                    'id_jo_tram_item' => $item->id_jo_tram_item,
                    'id_jo_tram'      => $item->id_jo_tram,
                    'id_md_invoice'   => $item->id_md_invoice,
                    'invoice_ctg'     => $request->invoice_ctg,
                    'invoice_typ'     => $item->invoice ? $item->invoice->invoice_typ : null,
                    'pendapatan_idr'  => (float) $item->pendapatan_idr,
                    'pendapatan_usd'  => (float) $item->pendapatan_usd,
                    'kurs_usd'        => $item->kurs_usd ? (float) $item->kurs_usd : null,
                    'tgl_kurs_usd'    => $item->tgl_kurs_usd ? $item->tgl_kurs_usd->format('Y-m-d') : null,
                    'hpp_ops'         => (float) $item->hpp_ops,
                    'hargajual_idr'   => (float) $item->hargajual_idr,
                ]
            ], 201);
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) DB::rollBack();
            Log::error('JO Tramper Store Item Failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'message' => 'Failed to add item', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show single JO Tramper Item (for edit form)
     */
    public function showItem($id)
    {
        try {
            $item = JoTramperItem::with('invoice')->where('id_jo_tram_item', (string) $id)->firstOrFail();

            return response()->json([
                'success' => true,
                'data'    => [
                    'id_jo_tram_item' => $item->id_jo_tram_item,
                    'id_md_invoice'   => $item->id_md_invoice,
                    'invoice_ctg'     => $item->invoice->invoice_ctg,
                    'invoice_typ'     => $item->invoice->invoice_typ,
                    'pendapatan_idr'  => $item->pendapatan_idr,
                    'pendapatan_usd'  => $item->pendapatan_usd,
                    'hpp_ops'         => $item->hpp_ops,
                    'kurs_usd'        => $item->kurs_usd,
                    'tgl_kurs_usd'    => $item->tgl_kurs_usd ? $item->tgl_kurs_usd->format('Y-m-d') : null,
                    'hargajual_idr'   => $item->hargajual_idr,
                    'note'            => $item->note,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Item not found: ' . $e->getMessage()], 404);
        }
    }

    /**
     * Update JO Tramper Item (Realtime Auto-save via AJAX)
     */
    public function updateItem(Request $request, $id)
    {
        Log::info('=== JO Tramper Update Item Request START ===', ['id' => $id, 'data' => $request->all()]);

        try {
            $rules = [
                'id_jo_tram'     => 'required|exists:b03_jo_tram,id_jo_tram',
                'id_md_invoice'  => 'required|exists:a04_md_invoice,id_md_invoice',
                'invoice_ctg'    => 'required|string',
                'pendapatan_idr' => 'nullable|numeric|min:0',
                'pendapatan_usd' => 'nullable|numeric|min:0',
                'hpp_ops'        => 'nullable|numeric|min:0',
                'note'           => 'nullable|string',
            ];

            if ($request->pendapatan_usd && $request->pendapatan_usd > 0) {
                $rules['kurs_usd']     = 'required|numeric|min:0';
                $rules['tgl_kurs_usd'] = 'required';
            } else {
                $rules['kurs_usd']     = 'nullable|numeric|min:0';
                $rules['tgl_kurs_usd'] = 'nullable';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            $item = JoTramperItem::where('id_jo_tram_item', (string) $id)->firstOrFail();

            $pendapatanIDR = $request->pendapatan_idr ?? 0;
            $pendapatanUSD = $request->pendapatan_usd ?? 0;
            $kursUSD       = $request->kurs_usd ?? 0;
            $hppOps        = (float) ($request->hpp_ops ?? 0);

            $hargajualIDR = $pendapatanIDR > 0
                ? $pendapatanIDR
                : ($pendapatanUSD * $kursUSD);

            $item->update([
                'id_md_invoice'  => $request->id_md_invoice,
                'pendapatan_idr' => $pendapatanIDR,
                'pendapatan_usd' => $pendapatanUSD,
                'kurs_usd'       => $kursUSD,
                'tgl_kurs_usd'   => $request->tgl_kurs_usd ?? null,
                'hpp_ops'        => $hppOps,
                'hargajual_idr'  => $hargajualIDR,
                'note'           => $request->note,
            ]);

            // ── SINKRONISASI HPP KE KASBON & LPJ ── ← TAMBAH INI
            $this->syncHppToKasbonAndLpj($item, $hppOps);

            $item->refresh();
            $item->load('invoice');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item updated successfully',
                'data'    => [
                    'id'              => $item->id_jo_tram_item,
                    'id_jo_tram_item' => $item->id_jo_tram_item,
                    'id_jo_tram'      => $item->id_jo_tram,
                    'id_md_invoice'   => $item->id_md_invoice,
                    'invoice_ctg'     => $request->invoice_ctg,
                    'invoice_typ'     => $item->invoice ? $item->invoice->invoice_typ : null,
                    'pendapatan_idr'  => (float) $item->pendapatan_idr,
                    'pendapatan_usd'  => (float) $item->pendapatan_usd,
                    'kurs_usd'        => $item->kurs_usd ? (float) $item->kurs_usd : null,
                    'tgl_kurs_usd'    => $request->tgl_kurs_usd,
                    'hpp_ops'         => (float) $item->hpp_ops,
                    'hargajual_idr'   => (float) $item->hargajual_idr,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('JO Tramper Update Item Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to update item', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete JO Tramper Item (Realtime Auto-delete via AJAX)
     */
    public function destroyItem(Request $request, $id)
    {
        Log::info('=== JO Tramper Delete Item Request START ===', ['id' => $id]);

        try {
            DB::beginTransaction();

            $item = JoTramperItem::where('id_jo_tram_item', (string) $id)->firstOrFail();

            // Cek kasbon item dengan nilai > 0 saja
            $kasbonCount = KasbonTramperItem::where('id_jo_tram_item', (string) $id)
                ->where('nilai_kasbon', '>', 0)
                ->count();

            // Cek lpj item dengan amount > 0 saja
            $lpjCount = LpjTramperItem::where('id_jo_tram_item', (string) $id)
                ->where('amount_lpj', '>', 0)
                ->count();

            // Cek invoice items yang sudah terisi (nominal > 0)
            $invoiceItemCount = InvoicePembayaranTramperItem::where('id_jo_tram_item', (string) $id)
                ->where('nominal_invoice', '>', 0)
                ->count();

            if ($kasbonCount > 0 || $lpjCount > 0 || $invoiceItemCount > 0) {
                DB::rollBack();

                $parts = [];
                if ($kasbonCount > 0)      $parts[] = "{$kasbonCount} Cash Advance item(s)";
                if ($lpjCount > 0)         $parts[] = "{$lpjCount} LPJ item(s)";
                if ($invoiceItemCount > 0) $parts[] = "{$invoiceItemCount} Invoice item(s)";

                $msg = "Cannot delete: this item is still referenced by "
                    . implode(' and ', $parts)
                    . ". Please remove the related records first before deleting this item.";

                Log::warning('JO Tramper Delete Item blocked', [
                    'id_jo_tram_item'    => $id,
                    'kasbon_count'       => $kasbonCount,
                    'lpj_count'          => $lpjCount,
                    'invoice_item_count' => $invoiceItemCount,
                ]);

                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            // Hapus juga kasbon item yang nilai_kasbon = 0 (placeholder kosong)
            KasbonTramperItem::where('id_jo_tram_item', (string) $id)->delete();

            // Auto-sync: hapus invoice items yang nominal_invoice = 0 (belum diisi)
            // Invoice items yang sudah ada nominal tidak dihapus untuk menjaga history
            $deletedInvoiceItems = InvoicePembayaranTramperItem::where('id_jo_tram_item', (string) $id)
                ->where('nominal_invoice', 0)
                ->delete();
            Log::info('Invoice items auto-removed for deleted JO tramper item', [
                'id_jo_tram_item'     => $id,
                'deleted_invoice_items' => $deletedInvoiceItems,
            ]);

            $item->delete();
            DB::commit();

            Log::info('JO Tramper Item Deleted', ['id' => $id]);

            return response()->json(['success' => true, 'message' => 'Item deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('JO Tramper Delete Item Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete item',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all items for a JO Tramper
     */
    public function getItems($joTramperId)
    {
        try {
            $items = JoTramperItem::where('id_jo_tram', $joTramperId)
                ->with('invoice')
                ->orderBy('created_at')
                ->get();

            $formattedItems = $items->map(function ($item) {
                return [
                    'id'              => $item->id_jo_tram_item,
                    'id_jo_tram'      => $item->id_jo_tram,
                    'id_md_invoice'   => $item->id_md_invoice,
                    'invoice_typ'     => $item->invoice ? $item->invoice->invoice_typ : 'Unknown',
                    'invoice_ctg'     => $item->invoice ? $item->invoice->invoice_ctg : 'Unknown',
                    'pendapatan_idr'  => $item->pendapatan_idr,
                    'pendapatan_usd'  => $item->pendapatan_usd,
                    'kurs_usd'        => $item->kurs_usd,
                    'tgl_kurs_usd'    => $item->tgl_kurs_usd ? \Carbon\Carbon::parse($item->tgl_kurs_usd)->format('Y-m-d\\TH:i') : null,
                    'hpp_ops'         => $item->hpp_ops,
                    'hargajual_idr'   => $item->hargajual_idr,
                ];
            });

            return response()->json(['success' => true, 'data' => $formattedItems]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to fetch items', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Save All Changes (Header + Update all items with global kurs)
     */
    public function saveAllChanges(Request $request, $id)
    {
        Log::info('=== JO Tramper Save All Changes Request START ===', ['id' => $id, 'data' => $request->all()]);

        try {
            $validator = Validator::make($request->all(), [
                'id_md_cust'         => 'required|exists:a01_md_customer,id_md_cust',
                'id_md_port'         => 'required|exists:a06_md_port,id_md_port',
                'id_md_vessel' => 'nullable|exists:a05_md_vessel,id_md_vessel',
                'date_start'         => 'required|date',
                'date_end'           => 'required|date|after_or_equal:date_start',
                'title'              => 'required|string|max:255',
                'note'               => 'nullable|string',
                'global_tgl_kurs_usd' => 'nullable|date',
                'global_kurs_usd'    => 'nullable|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
            }

            DB::beginTransaction();

            $joTramper = JoTramper::where('id_jo_tram', (string) $id)->firstOrFail();

            $joTramper->update([
                'id_md_cust' => $request->id_md_cust,
                'id_md_port' => $request->id_md_port,
                'id_md_vessel' => $request->id_md_vessel,
                'date_start' => $request->date_start,
                'date_end'   => $request->date_end,
                'title'      => $request->title,
                'note'       => $request->note,
            ]);

            $globalKursUsd    = $request->global_kurs_usd;
            $globalTglKursUsd = $request->global_tgl_kurs_usd;

            $items = JoTramperItem::where('id_jo_tram', $id)->get();

            foreach ($items as $item) {
                if ($item->pendapatan_usd > 0 && $globalKursUsd) {
                    $hargajualIDR = $item->pendapatan_usd * $globalKursUsd;
                    $item->update([
                        'kurs_usd'     => $globalKursUsd,
                        'tgl_kurs_usd' => $globalTglKursUsd,
                        'hargajual_idr' => $hargajualIDR,
                    ]);
                }
            }

            DB::commit();

            Log::info('JO Tramper Save All Changes SUCCESS');

            return response()->json([
                'success' => true,
                'message' => 'All changes saved successfully',
                'data'    => [
                    'jo_tramper'          => $joTramper,
                    'updated_items_count' => $items->count()
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('JO Tramper Save All Changes Failed', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to save all changes', 'error' => $e->getMessage()], 500);
        }
    }

    // =========================================================================
    // TRADITIONAL METHODS
    // =========================================================================

    /**
     * Store a newly created resource in storage (traditional fallback).
     */
    public function store(Request $request)
    {
        Log::info('JO Tramper Store Request', ['all_data' => $request->all()]);

        $validator = Validator::make($request->all(), [
            'id_md_cust'             => 'required|exists:a01_md_customer,id_md_cust',
            'id_md_port'             => 'required|exists:a06_md_port,id_md_port',
            'date_start'             => 'required|date',
            'date_end'               => 'required|date|after_or_equal:date_start',
            'title'                  => 'required|string|max:255',
            'note'                   => 'nullable|string',
            'global_kurs_usd'        => 'nullable|numeric|min:0',
            'global_tgl_kurs_usd'    => 'nullable|date',
            'items'                  => 'nullable|array|min:1',
            'items.*.id_md_invoice'  => 'nullable|exists:a04_md_invoice,id_md_invoice',
            'items.*.pendapatan_idr' => 'nullable|numeric|min:0',
            'items.*.pendapatan_usd' => 'nullable|numeric|min:0',
            'items.*.hpp_ops'        => 'nullable|numeric|min:0',
            'items.*.hargajual_idr'  => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $newJoTramId = IdGenerator::generate('B03', 'b03_jo_tram', 'id_jo_tram');

            $joTramper = JoTramper::create([
                'id_jo_tram' => $newJoTramId,
                'id_md_cust' => $request->id_md_cust,
                'id_md_port' => $request->id_md_port,
                'date_start' => $request->date_start,
                'date_end'   => $request->date_end,
                'title'      => $request->title,
                'note'       => $request->note,
                'sts_proses' => null,
            ]);

            $globalKursUsd    = $request->global_kurs_usd;
            $globalTglKursUsd = $request->global_tgl_kurs_usd;

            foreach ($request->items ?? [] as $item) {
                JoTramperItem::create([
                    'id_jo_tram'     => $newJoTramId,
                    'id_md_invoice'  => $item['id_md_invoice'],
                    'pendapatan_idr' => $item['pendapatan_idr'],
                    'pendapatan_usd' => $item['pendapatan_usd'],
                    'kurs_usd'       => $globalKursUsd,
                    'tgl_kurs_usd'   => $globalTglKursUsd,
                    'hpp_ops'        => $item['hpp_ops'],
                    'hargajual_idr'  => $item['hargajual_idr'],
                ]);
            }

            DB::commit();
            \App\Models\ActivityLog::record('create', 'Data JO Tramper berhasil ditambahkan', 'JO Tramper');

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'JO Tramper successfully added', 'data' => $joTramper->load('items')], 201);
            }

            return redirect()->route('jo-tramper.index')->with('success', 'JO Tramper successfully added');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error creating JO Tramper: ' . $e->getMessage()], 500);
            }
            return back()->withInput()->with('error', 'Error creating JO Tramper: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        try {
            $joTramper = JoTramper::with(['customer', 'port', 'vessel', 'items.invoice', 'pajakItems'])
                ->where('id_jo_tram', (string) $id)->firstOrFail();

            $pajakItems = $joTramper->pajakItems;

            $summary = [
                'total_items'         => $joTramper->items->count(),
                'total_revenue_idr'   => $joTramper->items->sum('pendapatan_idr'),
                'total_revenue_usd'   => $joTramper->items->sum('pendapatan_usd'),
                'total_hpp_ops'       => $joTramper->items->sum('hpp_ops') + $pajakItems->where('include_hpp', true)->sum('nominal_pajak_hpp'),
                'total_selling_price' => $joTramper->items->sum('hargajual_idr') + $pajakItems->where('include_selling', true)->sum('nominal_pajak'),
            ];

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'data' => $joTramper, 'summary' => $summary]);
            }

            return view('data.jo-tramper.show', compact('joTramper', 'summary', 'pajakItems'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'JO Tramper not found'], 404);
            }
            return back()->with('error', 'JO Tramper not found');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error loading JO Tramper: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Error loading JO Tramper: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        Log::info('=== JO Tramper Edit Request START ===', ['id' => $id]);

        try {
            $joTramper = JoTramper::with(['items.invoice', 'pajakItems.masterPajak'])
                ->where('id_jo_tram', (string) $id)
                ->firstOrFail();

            $customers = Customer::orderBy('customer')->get();
            $ports     = Port::orderBy('name_port')->get();
            $invoices = Invoice::where('jo_ctg', 'tramper')->orderBy('invoice_ctg')->orderBy('invoice_typ')->get();
            $vessels = Vessel::orderBy('vessel_name')->get();

            if (!view()->exists('data.jo-tramper.edit')) {
                return back()->with('error', 'View file not found: data.jo-tramper.edit');
            }

            $pajakItems = $joTramper->pajakItems;
            return view('data.jo-tramper.edit', compact('joTramper', 'customers', 'ports', 'invoices', 'vessels', 'pajakItems'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->with('error', 'JO Tramper not found in database');
        } catch (\Exception $e) {
            Log::error('JO Tramper Edit Failed', ['id' => $id, 'error_message' => $e->getMessage()]);
            return back()->with('error', 'Error loading JO Tramper: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_md_cust'             => 'required|exists:a01_md_customer,id_md_cust',
            'id_md_port'             => 'required|exists:a06_md_port,id_md_port',
            'date_start'             => 'required|date',
            'date_end'               => 'required|date|after_or_equal:date_start',
            'title'                  => 'required|string|max:255',
            'note'                   => 'nullable|string',
            'global_kurs_usd'        => 'nullable|numeric|min:0',
            'global_tgl_kurs_usd'    => 'nullable|date',
            'items'                  => 'nullable|array|min:1',
            'items.*.id_md_invoice'  => 'nullable|exists:a04_md_invoice,id_md_invoice',
            'items.*.pendapatan_idr' => 'nullable|numeric|min:0',
            'items.*.pendapatan_usd' => 'nullable|numeric|min:0',
            'items.*.hpp_ops'        => 'nullable|numeric|min:0',
            'items.*.hargajual_idr'  => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $joTramper = JoTramper::where('id_jo_tram', (string) $id)->firstOrFail();

            $joTramper->update([
                'id_md_cust' => $request->id_md_cust,
                'id_md_port' => $request->id_md_port,
                'date_start' => $request->date_start,
                'date_end'   => $request->date_end,
                'title'      => $request->title,
                'note'       => $request->note,
            ]);

            foreach ($joTramper->items as $oldItem) {
                $oldItem->delete();
            }

            $globalKursUsd    = $request->global_kurs_usd;
            $globalTglKursUsd = $request->global_tgl_kurs_usd;

            foreach ($request->items ?? [] as $item) {
                JoTramperItem::create([
                    'id_jo_tram'     => $id,
                    'id_md_invoice'  => $item['id_md_invoice'],
                    'pendapatan_idr' => $item['pendapatan_idr'],
                    'pendapatan_usd' => $item['pendapatan_usd'],
                    'kurs_usd'       => $globalKursUsd,
                    'tgl_kurs_usd'   => $globalTglKursUsd,
                    'hpp_ops'        => $item['hpp_ops'],
                    'hargajual_idr'  => $item['hargajual_idr'],
                ]);
            }

            DB::commit();
            \App\Models\ActivityLog::record('update', 'Data JO Tramper berhasil diubah', 'JO Tramper');

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'JO Tramper successfully updated', 'data' => $joTramper->fresh()->load('items')]);
            }

            return redirect()->route('jo-tramper.index')->with('success', 'JO Tramper successfully updated');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error updating JO Tramper: ' . $e->getMessage()], 500);
            }
            return back()->withInput()->with('error', 'Error updating JO Tramper: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        Log::info('=== Delete JO Tramper Request START ===', ['id' => $id]);

        DB::beginTransaction();
        try {
            $joTramper = JoTramper::where('id_jo_tram', (string) $id)->firstOrFail();

            $kasbonCount = \App\Models\Data\KasbonTramper::where('id_jo_tram', $joTramper->id_jo_tram)->count();

            // Cek mutasi pembayaran
            $mutasiPembayaranCount = MutasiPembayaranDetail::where('id_jo_tram', $joTramper->id_jo_tram)
                ->where('nilai', '>', 0)
                ->count();

            // Cek mutasi penerimaan
            $mutasiPenerimaanCount = MutasiPenerimaanDetail::where('id_jo_tram', $joTramper->id_jo_tram)
                ->where('nilai', '>', 0)
                ->count();

            // Cek invoice pembayaran tramper
            $invoiceCount = InvoicePembayaranTramper::where('id_jo_tram', $joTramper->id_jo_tram)->count();

            // Cek invoice item yang sudah terisi
            $joTramItemIds = $joTramper->items()->pluck('id_jo_tram_item')->toArray();
            $invoiceItemCount = count($joTramItemIds) > 0
                ? InvoicePembayaranTramperItem::whereIn('id_jo_tram_item', $joTramItemIds)
                    ->where('nominal_invoice', '>', 0)
                    ->count()
                : 0;

            if ($kasbonCount > 0 || $mutasiPembayaranCount > 0 || $mutasiPenerimaanCount > 0 || $invoiceCount > 0 || $invoiceItemCount > 0) {
                DB::rollBack();

                $parts = [];
                if ($kasbonCount > 0)           $parts[] = "{$kasbonCount} Cash Advance record(s)";
                if ($mutasiPembayaranCount > 0) $parts[] = "{$mutasiPembayaranCount} Payment Mutation record(s)";
                if ($mutasiPenerimaanCount > 0) $parts[] = "{$mutasiPenerimaanCount} Receipt Mutation record(s)";
                if ($invoiceCount > 0)          $parts[] = "{$invoiceCount} Invoice record(s)";
                if ($invoiceItemCount > 0)      $parts[] = "{$invoiceItemCount} Invoice item(s) with filled data";

                $msg = "Cannot delete: JO Tramper is still used by "
                    . implode(' and ', $parts)
                    . ". Please remove the related data first.";

                Log::warning('JO Tramper Delete blocked — has related records', [
                    'id_jo_tram'            => $joTramper->id_jo_tram,
                    'kasbon_count'          => $kasbonCount,
                    'mutasi_bayar_count'    => $mutasiPembayaranCount,
                    'mutasi_terima_count'   => $mutasiPenerimaanCount,
                    'invoice_count'         => $invoiceCount,
                    'invoice_item_count'    => $invoiceItemCount,
                ]);

                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            $itemsCount = $joTramper->items()->count();
            foreach ($joTramper->items as $item) {
                $item->delete();
            }
            $joTramper->delete();
            DB::commit();
            \App\Models\ActivityLog::record('delete', 'Data JO Tramper berhasil dihapus', 'JO Tramper');

            Log::info('JO Tramper Deleted Successfully', ['id' => $id, 'deleted_items_count' => $itemsCount]);

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'JO Tramper deleted successfully']);
            }
            return redirect()->route('jo-tramper.index')
                ->with('success', "JO Tramper deleted successfully along with {$itemsCount} item(s).");
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'JO Tramper not found'], 404);
            }
            return back()->with('error', 'JO Tramper not found');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delete JO Tramper Failed', ['id' => $id, 'error' => $e->getMessage()]);
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error deleting JO Tramper: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Error deleting JO Tramper: ' . $e->getMessage());
        }
    }

    /**
     * Get JO Trampers for select dropdown (API)
     */
    public function getForSelect(Request $request)
    {
        try {
            $query = JoTramper::with(['customer', 'port']);

            if ($request->has('id_md_cust')) $query->where('id_md_cust', $request->id_md_cust);
            if ($request->has('id_md_port')) $query->where('id_md_port', $request->id_md_port);
            if ($request->has('sts_proses')) $query->where('sts_proses', $request->sts_proses);

            $joTrampers = $query->orderBy('id_jo_tram', 'desc')->get()->map(function ($joTramper) {
                return [
                    'id'       => $joTramper->id_jo_tram,
                    'text'     => $joTramper->no_jo_tram . ' - ' . $joTramper->title,
                    'customer' => $joTramper->customer ? $joTramper->customer->customer : null,
                    'port'     => $joTramper->port ? $joTramper->port->name_port : null,
                    'status'   => $joTramper->sts_proses,
                ];
            });

            return response()->json(['success' => true, 'data' => $joTrampers]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error retrieving JO Trampers: ' . $e->getMessage()], 500);
        }
    }


    /**
     * Bulk delete JO Trampers
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'required|exists:b03_jo_tram,id_jo_tram'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $joTrampers = JoTramper::whereIn('id_jo_tram', $request->ids)->get();
            foreach ($joTrampers as $joTramper) {
                foreach ($joTramper->items as $item) {
                    $item->delete();
                }
                $joTramper->delete();
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'JO Trampers successfully deleted']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error deleting JO Trampers: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Export JO Tramper as PDF
     *
     * Route: GET /data/jo-tramper/{id}/export-pdf
     * Name:  jo-tramper.export-pdf
     */
    public function exportPdf($id)
    {
        try {
            $joTramper = JoTramper::with([
                'customer',
                'port',
                'vessel',
                'items.invoice',
                'pajakItems',
            ])->where('id_jo_tram', (string) $id)->firstOrFail();

            // Terbilang (number-to-words) — uses a helper if available,
            // otherwise falls back to a simple inline conversion.
            $pajakItems = $joTramper->pajakItems;
            $totalSell = $joTramper->items->sum('hargajual_idr')
                       + $pajakItems->where('include_selling', true)->sum('nominal_pajak');
            $terbilang = $this->toTerbilang((int) round($totalSell)) . ' Rupiah';

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'data.jo-tramper.pdf',          // resources/views/data/jo-tramper/pdf.blade.php
                compact('joTramper', 'terbilang', 'pajakItems')
            )
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => false,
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

            $noJo = str_replace(['/', '\\'], '-', $joTramper->no_jo_tram ?? $id);
            $filename = 'JO-Tramper-' . $noJo . '.pdf';
            return $pdf->stream($filename);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'JO Tramper not found'], 404);
            }
            return back()->with('error', 'JO Tramper not found');
        } catch (\Exception $e) {
            Log::error('JO Tramper Export PDF Failed', ['id' => $id, 'error' => $e->getMessage()]);
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to export PDF: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Failed to export PDF: ' . $e->getMessage());
        }
    }

    // ========================================
    // SYNC HPP KE KASBON & LPJ
    // Dipanggil setiap kali HPP di JO item diupdate
    // ========================================
    private function syncHppToKasbonAndLpj(JoTramperItem $joItem, float $newHpp): void
    {
        Log::info('=== syncHpp START ===', [
            'id_jo_tram_item' => $joItem->id_jo_tram_item,
            'new_hpp'         => $newHpp,
        ]);

        // 1. Cari semua kasbon item yang terkait jo item ini
        $kasbonItems = KasbonTramperItem::where(
            'id_jo_tram_item',
            (string) $joItem->id_jo_tram_item
        )->get();

        Log::info('KasbonItems found', [
            'count' => $kasbonItems->count(),
            'ids'   => $kasbonItems->pluck('id_kasbon_tram_item'),
        ]);

        foreach ($kasbonItems as $kasbonItem) {
            $oldNilaiKasbon = (float) $kasbonItem->nilai_kasbon;

            // ── Jika HPP baru lebih kecil dari nilai_kasbon, cap nilai_kasbon ke HPP baru ──
            $newNilaiKasbon = $oldNilaiKasbon > $newHpp ? $newHpp : $oldNilaiKasbon;
            $totalKasbon    = $newHpp - $newNilaiKasbon;

            $kasbonItem->update([
                'nilai_hpp_tram_item' => $newHpp,
                'nilai_kasbon'        => $newNilaiKasbon,
                'total_kasbon'        => $totalKasbon,
            ]);

            Log::info('KasbonItem updated', [
                'id_kasbon_tram_item' => $kasbonItem->id_kasbon_tram_item,
                'nilai_hpp_tram_item' => $newHpp,
                'nilai_kasbon'        => $newNilaiKasbon,
                'total_kasbon'        => $totalKasbon,
            ]);

            // 2. Cari semua lpj item yang terkait kasbon item ini
            $lpjItems = LpjTramperItem::where(
                'id_kasbon_tram_item',
                (string) $kasbonItem->id_kasbon_tram_item
            )->get();

            Log::info('LpjItems found', [
                'id_kasbon_tram_item' => $kasbonItem->id_kasbon_tram_item,
                'count'               => $lpjItems->count(),
                'ids'                 => $lpjItems->pluck('id_lpj_tram_item'),
            ]);

            foreach ($lpjItems as $lpjItem) {
                // Clamp amount_lpj jika melebihi nilai_kasbon baru (yang sudah di-cap ke HPP baru)
                $currentLpj   = (float) $lpjItem->amount_lpj;
                $cappedAmount = min($currentLpj, $newNilaiKasbon);

                if ($currentLpj > $cappedAmount) {
                    $diff = $currentLpj - $cappedAmount;
                    // Kembalikan selisih ke COA
                    if ($lpjItem->id_md_chart_of_account && $diff > 0) {
                        \App\Models\Master\ChartOfAccount::where(
                            'id_md_chart_of_account', $lpjItem->id_md_chart_of_account
                        )->increment('current_balance', $diff);
                    }
                    $lpjItem->update(['amount_lpj' => $cappedAmount]);

                    Log::info('LpjItem clamped after JO HPP change', [
                        'id_lpj_tram_item' => $lpjItem->id_lpj_tram_item,
                        'old_amount_lpj'   => $currentLpj,
                        'new_amount_lpj'   => $cappedAmount,
                    ]);
                }
            }

            // ── Recalculate total amount LPJ yang terkait ──
            $lpjLinks = \App\Models\Data\LpjKasbonTramper::where('id_kasbon_tram', $kasbonItem->id_kasbon_tram)->get();
            foreach ($lpjLinks as $link) {
                $lpj = \App\Models\Data\LpjTramper::with('kasbons')->where('id_lpj_tram', $link->id_lpj_tram)->first();
                if (!$lpj) continue;
                $kasbonIds = $lpj->kasbons->pluck('id_kasbon_tram');
                $newAmount = KasbonTramperItem::whereIn('id_kasbon_tram', $kasbonIds)->sum('nilai_kasbon');
                $lpj->update(['amount' => $newAmount]);
            }
        }

        Log::info('=== syncHpp END ===');
    }

    /**
     * Simple Indonesian number-to-words (terbilang) helper.
     * Replace with your existing App\Helpers\Terbilang if you have one.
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
            'Sebelas'
        ];

        if ($number === 0)  return 'Nol';
        if ($number < 12)   return $words[$number];
        if ($number < 20)   return $this->toTerbilang($number - 10) . ' Belas';
        if ($number < 100)  return $words[(int)($number / 10)] . ' Puluh' .
            ($number % 10 ? ' ' . $this->toTerbilang($number % 10) : '');
        if ($number < 200)  return 'Seratus' .
            ($number % 100 ? ' ' . $this->toTerbilang($number % 100) : '');
        if ($number < 1000) return $words[(int)($number / 100)] . ' Ratus' .
            ($number % 100 ? ' ' . $this->toTerbilang($number % 100) : '');
        if ($number < 2000) return 'Seribu' .
            ($number % 1000 ? ' ' . $this->toTerbilang($number % 1000) : '');
        if ($number < 1_000_000)
            return $this->toTerbilang((int)($number / 1000)) . ' Ribu' .
                ($number % 1000 ? ' ' . $this->toTerbilang($number % 1000) : '');
        if ($number < 1_000_000_000)
            return $this->toTerbilang((int)($number / 1_000_000)) . ' Juta' .
                ($number % 1_000_000 ? ' ' . $this->toTerbilang($number % 1_000_000) : '');
        if ($number < 1_000_000_000_000)
            return $this->toTerbilang((int)($number / 1_000_000_000)) . ' Miliar' .
                ($number % 1_000_000_000 ? ' ' . $this->toTerbilang($number % 1_000_000_000) : '');

        return $this->toTerbilang((int)($number / 1_000_000_000_000)) . ' Triliun' .
            ($number % 1_000_000_000_000 ? ' ' . $this->toTerbilang($number % 1_000_000_000_000) : '');
    }

    public function export(Request $request)
    {
        $format     = $request->get('format', 'excel');
        $joTrampers = $this->buildExportQuery($request)->get();

        if ($format === 'pdf') {
            $filters = $this->activeFilters($request);

            if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                    'data.jo-tramper.export_pdf',
                    compact('joTrampers', 'filters')
                )
                    ->setPaper('a4', 'landscape')
                    ->setOptions([
                        'isHtml5ParserEnabled' => true,
                        'isRemoteEnabled'      => false,
                        'defaultFont'          => 'Arial',
                        'dpi'                  => 150,
                    ]);

                $filename = 'jo_tramper_' . date('Ymd_His') . '.pdf';
                return $pdf->stream($filename);
            }

            $filename = 'jo_tramper_' . date('Ymd_His') . '.pdf';
            $html     = view('data.jo-tramper.export_pdf', compact('joTrampers', 'filters'))->render();
            return response($html, 200, [
                'Content-Type'        => 'text/html; charset=UTF-8',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]);
        }

        return (new \App\Exports\Data\JoTramperExport($joTrampers))->download();
    }

    private function buildExportQuery(Request $request)
    {
        $query = JoTramper::with(['customer', 'port', 'vessel', 'items']);

        if ($request->filled('no_jo'))        $query->where('no_jo_tram', 'like', '%' . $request->no_jo . '%');
        if ($request->filled('id_md_cust'))   $query->where('id_md_cust', $request->id_md_cust);
        if ($request->filled('id_md_vessel')) $query->where('id_md_vessel', $request->id_md_vessel);
        if ($request->filled('id_md_port'))   $query->where('id_md_port', $request->id_md_port);
        if ($request->filled('title'))        $query->where('title', 'like', '%' . $request->title . '%');

        return $query->orderBy('tgl_jo_tram', 'desc')->orderBy('id_jo_tram', 'desc');
    }

    private function activeFilters(Request $request): array
    {
        $filters = [];

        if ($request->filled('no_jo'))   $filters['no_jo']   = $request->no_jo;
        if ($request->filled('title'))   $filters['title']   = $request->title;

        if ($request->filled('id_md_cust')) {
            $c = Customer::find($request->id_md_cust);
            $filters['customer_name'] = $c ? $c->customer : $request->id_md_cust;
        }
        if ($request->filled('id_md_vessel')) {
            $v = Vessel::find($request->id_md_vessel);
            $filters['vessel_name'] = $v ? $v->vessel_name : $request->id_md_vessel;
        }
        if ($request->filled('id_md_port')) {
            $p = Port::find($request->id_md_port);
            $filters['port_name'] = $p ? $p->name_port : $request->id_md_port;
        }

        return $filters;
    }

    public function checkRelations($id)
    {
        try {
            JoTramperItem::where('id_jo_tram_item', (string) $id)->firstOrFail();

            // Hanya hitung kasbon item yang BENAR-BENAR terisi (nilai_kasbon > 0)
            // Record dengan nilai_kasbon = 0 dianggap sudah dikosongkan / tidak aktif
            $kasbonCount = KasbonTramperItem::where('id_jo_tram_item', (string) $id)
                ->where('nilai_kasbon', '>', 0)
                ->count();

            // Hanya hitung lpj item yang BENAR-BENAR terisi (amount_lpj > 0)
            $lpjCount = LpjTramperItem::where('id_jo_tram_item', (string) $id)
                ->where('amount_lpj', '>', 0)
                ->count();

            return response()->json([
                'success'       => true,
                'has_relations' => ($kasbonCount > 0 || $lpjCount > 0),
                'kasbon_count'  => $kasbonCount,
                'lpj_count'     => $lpjCount,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Item not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    // ========================================
    // TAX (PAJAK) METHODS
    // ========================================

    public function updatePajak(Request $request, $id)
    {
        try {
            $record = JoTramperPajak::findOrFail($id);
            $joTram = $record->joTramper;

            $include_selling = $request->boolean('include_selling');
            $include_hpp     = $request->boolean('include_hpp');

            $dasarPengenaan    = 0;
            $dasarPengenaanHpp = 0;
            if ($include_selling) {
                $dasarPengenaan = $joTram->items->sum('hargajual_idr');
            }
            if ($include_hpp) {
                $dasarPengenaanHpp = $joTram->items->sum('hpp_ops');
            }

            $nominalPajak    = round($dasarPengenaan    * ($record->persentase / 100), 2);
            $nominalPajakHpp = round($dasarPengenaanHpp * ($record->persentase / 100), 2);

            $record->update([
                'include_selling'     => $include_selling,
                'include_hpp'         => $include_hpp,
                'dasar_pengenaan'     => $dasarPengenaan,
                'dasar_pengenaan_hpp' => $dasarPengenaanHpp,
                'nominal_pajak'       => $nominalPajak,
                'nominal_pajak_hpp'   => $nominalPajakHpp,
            ]);

            return response()->json(['success' => true, 'data' => [
                'id'              => $record->id_jo_tram_pajak,
                'nominal_pajak'   => $record->nominal_pajak,
                'nominal_pajak_hpp' => $record->nominal_pajak_hpp,
                'include_selling' => $record->include_selling,
                'include_hpp'     => $record->include_hpp,
            ]]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function storePajak(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_jo_tram'      => 'required|exists:b03_jo_tram,id_jo_tram',
            'id_md_pajak'     => 'required|exists:a14_md_pajak,id_md_pajak',
            'include_selling' => 'boolean',
            'include_hpp'     => 'boolean',
        ], [
            'id_md_pajak.required' => 'Pilih jenis pajak',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $joTramper = JoTramper::with('items')->findOrFail($request->id_jo_tram);
            $pajak     = Pajak::findOrFail($request->id_md_pajak);

            $existing = JoTramperPajak::where('id_jo_tram', $request->id_jo_tram)
                ->where('id_md_pajak', $request->id_md_pajak)
                ->first();

            if ($existing) {
                return response()->json(['success' => false, 'message' => 'Pajak ini sudah ditambahkan ke JO tersebut'], 422);
            }

            $dasarPengenaan    = (float) $joTramper->items->sum('hargajual_idr');
            $dasarPengenaanHpp = (float) $joTramper->items->sum('hpp_ops');
            $nominalPajak      = round($dasarPengenaan    * ($pajak->persentase / 100), 2);
            $nominalPajakHpp   = round($dasarPengenaanHpp * ($pajak->persentase / 100), 2);

            $record = JoTramperPajak::create([
                'id_jo_tram'          => $request->id_jo_tram,
                'id_md_pajak'         => $pajak->id_md_pajak,
                'nama_pajak'          => $pajak->nama_pajak,
                'persentase'          => $pajak->persentase,
                'dasar_pengenaan'     => $dasarPengenaan,
                'dasar_pengenaan_hpp' => $dasarPengenaanHpp,
                'nominal_pajak'       => $nominalPajak,
                'nominal_pajak_hpp'   => $nominalPajakHpp,
                'include_selling'     => (bool) $request->input('include_selling', true),
                'include_hpp'         => (bool) $request->input('include_hpp', false),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pajak berhasil ditambahkan',
                'data'    => [
                    'id'                => $record->id_jo_tram_pajak,
                    'id_md_pajak'       => $record->id_md_pajak,
                    'nama_pajak'        => $record->nama_pajak,
                    'persentase'        => number_format($record->persentase, 2),
                    'dasar_pengenaan'   => $record->dasar_pengenaan,
                    'nominal_pajak'     => $record->nominal_pajak,
                    'nominal_pajak_hpp' => $record->nominal_pajak_hpp,
                    'include_selling'   => (bool) $record->include_selling,
                    'include_hpp'       => (bool) $record->include_hpp,
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('storePajak tramper failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroyPajak(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $record = JoTramperPajak::findOrFail($id);
            $record->delete();
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Pajak berhasil dihapus']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateAllItemKurs(Request $request, $joTramId)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'kurs_usd'     => 'required|numeric|min:1',
            'tgl_kurs_usd' => 'required|date',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $joTram = JoTramper::with('items')->findOrFail($joTramId);
            $kurs   = (float) $request->kurs_usd;
            $tgl    = $request->tgl_kurs_usd;

            $updated = [];
            foreach ($joTram->items as $item) {
                if ((float) $item->pendapatan_usd > 0) {
                    $newHargajual = round((float) $item->pendapatan_usd * $kurs, 2);
                    $item->update([
                        'kurs_usd'       => $kurs,
                        'tgl_kurs_usd'   => $tgl,
                        'hargajual_idr'  => $newHargajual,
                    ]);
                    $updated[] = [
                        'id'           => $item->id_jo_tram_item,
                        'hargajual_idr'=> $newHargajual,
                    ];
                }
            }
            DB::commit();
            return response()->json(['success' => true, 'updated' => $updated]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function recalcPajak(Request $request, $joTramId)
    {
        DB::beginTransaction();
        try {
            $joTram   = JoTramper::with('items', 'pajakItems')->findOrFail($joTramId);
            $dasar    = (float) $joTram->items->sum('hargajual_idr');
            $dasarHpp = (float) $joTram->items->sum('hpp_ops');

            foreach ($joTram->pajakItems as $p) {
                $nominalJual = $p->include_selling ? round($dasar    * ($p->persentase / 100), 2) : (float) $p->nominal_pajak;
                $nominalHpp  = $p->include_hpp     ? round($dasarHpp * ($p->persentase / 100), 2) : (float) $p->nominal_pajak_hpp;
                $p->update([
                    'dasar_pengenaan'     => $dasar,
                    'dasar_pengenaan_hpp' => $dasarHpp,
                    'nominal_pajak'       => $nominalJual,
                    'nominal_pajak_hpp'   => $nominalHpp,
                ]);
            }
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tax recalculated successfully',
                'dasar'   => $dasar,
                'items'   => $joTram->fresh('pajakItems')->pajakItems->map(fn($p) => [
                    'id'                => $p->id_jo_tram_pajak,
                    'include_selling'   => $p->include_selling ? 1 : 0,
                    'include_hpp'       => $p->include_hpp ? 1 : 0,
                    'nominal_pajak'     => (float) $p->nominal_pajak,
                    'nominal_pajak_hpp' => (float) $p->nominal_pajak_hpp,
                ]),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}