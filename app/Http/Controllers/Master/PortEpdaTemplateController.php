<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\PortEpdaTemplate;
use App\Models\Master\PortEpdaItem;
use App\Models\Master\EpdaFormulaTemplate;
use App\Models\Master\Port;
use App\Models\Master\Invoice;
use Illuminate\Http\Request;
use App\Helpers\IdGenerator;

/**
 * Master Port & Tarif — mengelola Tier (range LOA/GRT) per Port, dan DI
 * DALAM setiap Tier: peran item (utama/komponen), induknya, template rumus
 * yang dipakai, dan parameternya. Semua itu khusus milik Tier tersebut.
 */
class PortEpdaTemplateController extends Controller
{
    // ─── Tier (dulu "Template") ─────────────────────────────────────────

    public function index(Request $request)
    {
        $query = PortEpdaTemplate::with('port')->withCount('items');

        if ($request->filled('id_md_port')) {
            $query->where('id_md_port', $request->id_md_port);
        }
        if ($request->filled('search')) {
            $query->where('nama_tier', 'like', '%' . $request->search . '%');
        }

        $templates = $query->orderBy('id_md_port')->orderBy('loa_min')->get();
        $ports = Port::orderBy('name_port')->get();

        return view('master.port_epda.index', compact('templates', 'ports'));
    }

    public function create(Request $request)
    {
        $ports = Port::orderBy('name_port')->get();
        $selectedPort = $request->get('id_md_port');

        return view('master.port_epda.create', compact('ports', 'selectedPort'));
    }

    public function show(string $id)
    {
        $tier = PortEpdaTemplate::with('port')->findOrFail($id);

        $mainItems = $tier->items()->with(['invoice', 'formulaTemplate', 'components.invoice', 'components.formulaTemplate'])
            ->where('role', 'utama')
            ->get();

        $formulaTemplates = EpdaFormulaTemplate::where('is_active', true)->orderBy('nama')->get();

        return view('master.port_epda.show', compact('tier', 'mainItems', 'formulaTemplates'));
    }

    public function edit(string $id)
    {
        $tier = PortEpdaTemplate::findOrFail($id);
        $ports = Port::orderBy('name_port')->get();

        return view('master.port_epda.edit', compact('tier', 'ports'));
    }

    public function store(Request $request)
    {
        $data = $this->validateTier($request);

        $tier = PortEpdaTemplate::create([
            'id_port_tier' => IdGenerator::generate('TIR', 'a11_md_epda_port_tier', 'id_port_tier'),
            ...$data,
        ]);

        return response()->json(['success' => true, 'data' => $tier, 'redirect' => route('port-epda.show', $tier->id_port_tier)]);
    }

    public function update(Request $request, string $id)
    {
        $tier = PortEpdaTemplate::findOrFail($id);
        $data = $this->validateTier($request);
        $tier->update($data);

        return response()->json(['success' => true, 'data' => $tier]);
    }

    public function destroy(string $id)
    {
        $tier = PortEpdaTemplate::findOrFail($id);
        $tier->items()->delete();
        $tier->delete();

        return response()->json(['success' => true]);
    }

    private function validateTier(Request $request): array
    {
        $request->validate([
            'id_md_port'     => 'required|string|exists:a06_md_port,id_md_port',
            'nama_tier'      => 'required|string|max:100',
            'loa_min'        => 'nullable|numeric|min:0',
            'loa_max'        => 'nullable|numeric|gte:loa_min',
            'grt_min'        => 'nullable|numeric|min:0',
            'grt_max'        => 'nullable|numeric|gte:grt_min',
            'berlaku_dari'   => 'nullable|date',
            'berlaku_sampai' => 'nullable|date|after_or_equal:berlaku_dari',
            'keterangan'     => 'nullable|string',
            'is_active'      => 'nullable|boolean',
        ]);

        return [
            'id_md_port'     => $request->id_md_port,
            'nama_tier'      => $request->nama_tier,
            'loa_min'        => $request->loa_min,
            'loa_max'        => $request->loa_max,
            'grt_min'        => $request->grt_min,
            'grt_max'        => $request->grt_max,
            'berlaku_dari'   => $request->berlaku_dari,
            'berlaku_sampai' => $request->berlaku_sampai,
            'keterangan'     => $request->keterangan,
            'is_active'      => $request->boolean('is_active', true),
        ];
    }

    // ─── Item per Tier (peran + induk + rumus + parameter) ──────────────

    public function showItem(string $tierId, string $itemId)
    {
        $item = PortEpdaItem::with(['invoice', 'formulaTemplate'])
            ->where('id_port_tier', $tierId)
            ->findOrFail($itemId);

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function storeItem(Request $request, string $tierId)
    {
        $tier = PortEpdaTemplate::findOrFail($tierId);
        $data = $this->validateItem($request, $tierId);

        $item = PortEpdaItem::create([
            'id_port_tier_item' => IdGenerator::generate('TIT', 'a12_md_epda_port_tier_item', 'id_port_tier_item'),
            'id_port_tier'      => $tier->id_port_tier,
            ...$data,
        ]);

        return response()->json(['success' => true, 'data' => $item->load(['invoice', 'formulaTemplate'])]);
    }

    public function updateItem(Request $request, string $tierId, string $itemId)
    {
        $item = PortEpdaItem::where('id_port_tier', $tierId)->findOrFail($itemId);
        $data = $this->validateItem($request, $tierId, $itemId);
        $item->update($data);

        return response()->json(['success' => true, 'data' => $item->load(['invoice', 'formulaTemplate'])]);
    }

    public function destroyItem(string $tierId, string $itemId)
    {
        $item = PortEpdaItem::where('id_port_tier', $tierId)->findOrFail($itemId);

        if ($item->components()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Item ini masih punya komponen (anak). Hapus komponennya dulu.',
            ], 422);
        }

        $item->delete();

        return response()->json(['success' => true]);
    }

    private function validateItem(Request $request, string $tierId, ?string $ignoreId = null): array
    {
        $request->validate([
            'id_md_invoice'        => 'required|string|exists:a04_md_invoice,id_md_invoice',
            'role'                 => 'required|in:utama,komponen',
            'id_parent_port_tier_item' => 'nullable|required_if:role,komponen|string|exists:a12_md_epda_port_tier_item,id_port_tier_item',
            'id_formula_template'  => 'required|string|exists:a10_md_epda_formula_template,id_formula_template',
            'params'               => 'nullable|array',
            'satuan'               => 'nullable|string|max:10',
            'is_ppn'               => 'nullable|boolean',
            'urutan'               => 'nullable|integer|min:0',
        ]);

        // Pastikan induk yang dipilih benar-benar milik tier yang sama & role=utama.
        if ($request->role === 'komponen' && $request->id_parent_port_tier_item) {
            $parent = PortEpdaItem::where('id_port_tier', $tierId)
                ->where('id_port_tier_item', $request->id_parent_port_tier_item)
                ->where('role', 'utama')
                ->first();

            if (!$parent) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Induk yang dipilih harus item utama di Tier yang sama.',
                ], 422));
            }

            if ($ignoreId && $request->id_parent_port_tier_item === $ignoreId) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Item tidak boleh menjadi induk dari dirinya sendiri.',
                ], 422));
            }
        }

        return [
            'id_md_invoice'             => $request->id_md_invoice,
            // Kategori sengaja TIDAK diisi manual — selalu ikut kategori asli
            // item tersebut di master Invoice (lihat PortEpdaItem::getKategoriTampilAttribute()).
            'kategori'                  => null,
            'role'                      => $request->role,
            'id_parent_port_tier_item'  => $request->role === 'komponen' ? $request->id_parent_port_tier_item : null,
            'id_formula_template'       => $request->id_formula_template,
            'params'                    => $request->input('params', []),
            'satuan'                    => $request->satuan ?: 'IDR',
            'is_ppn'                    => $request->boolean('is_ppn', false),
            'urutan'                    => $request->urutan ?? 0,
            'is_active'                 => true,
        ];
    }

    // ─── Helper AJAX: cari item (invoice) untuk dropdown Select2 ────────

    public function invoiceOptions(Request $request)
    {
        $query = Invoice::query();
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('invoice_typ', 'like', "%{$q}%")->orWhere('invoice_ctg', 'like', "%{$q}%");
            });
        }

        $items = $query->orderBy('invoice_ctg')->orderBy('invoice_typ')->limit(30)->get()
            ->map(fn($i) => [
                'id'           => $i->id_md_invoice,
                'text'         => ($i->invoice_typ ?: $i->id_md_invoice) . ($i->invoice_ctg ? ' — ' . $i->invoice_ctg : ''),
                // Dipakai modal "Tambah Item" di halaman Buat EPDA supaya
                // nama_item & kategori ikut otomatis dari master Invoice,
                // sama persis seperti alur di wizard Tier.
                'invoice_typ'  => $i->invoice_typ,
                'invoice_ctg'  => $i->invoice_ctg,
                // Dipakai sebagai nilai default variabel {tarif_dasar} di
                // rumus — kalau item ini punya Tarif Dasar di master.
                'tarif_dasar'  => $i->tarif_dasar !== null ? (float) $i->tarif_dasar : null,
            ]);

        return response()->json(['results' => $items]);
    }
}
