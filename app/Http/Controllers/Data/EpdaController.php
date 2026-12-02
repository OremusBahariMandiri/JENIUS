<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Data\Epda;
use App\Models\Data\EpdaItem;
use App\Models\Master\Port;
use App\Models\Master\Vessel;
use App\Services\EpdaService;
use App\Helpers\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EpdaController extends Controller
{
    protected EpdaService $epdaService;

    public function __construct(EpdaService $epdaService)
    {
        $this->epdaService = $epdaService;
    }

    // ─────────────────────────────────────────────
    // INDEX
    // ─────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Epda::with(['port', 'vessel']);

        if ($request->filled('no_epda')) {
            $query->where('no_epda', 'like', '%' . $request->no_epda . '%');
        }
        if ($request->filled('id_md_port')) {
            $query->where('id_md_port', $request->id_md_port);
        }
        if ($request->filled('id_md_vessel')) {
            $query->where('id_md_vessel', $request->id_md_vessel);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('tgl_from')) {
            $query->whereDate('tgl_epda', '>=', $request->tgl_from);
        }
        if ($request->filled('tgl_to')) {
            $query->whereDate('tgl_epda', '<=', $request->tgl_to);
        }

        $epdas   = $query->orderByDesc('tgl_epda')->orderByDesc('created_at')->paginate(20)->withQueryString();
        $ports   = Port::orderBy('name_port')->get();
        $vessels = Vessel::orderBy('vessel_name')->get();

        return view('data.epda.index', compact('epdas', 'ports', 'vessels'));
    }

    // ─────────────────────────────────────────────
    // CREATE (form)
    // ─────────────────────────────────────────────
    public function create()
    {
        $ports   = Port::orderBy('name_port')->get();
        $vessels = Vessel::orderBy('vessel_name')->get();

        return view('data.epda.create', compact('ports', 'vessels'));
    }

    // ─────────────────────────────────────────────
    // AJAX: deteksi Tier yang cocok + variabel transaksi yang dibutuhkan
    // (dipanggil begitu kapal & pelabuhan dipilih, SEBELUM hitung estimasi)
    // ─────────────────────────────────────────────
    public function variables(Request $request)
    {
        $request->validate([
            'id_md_vessel' => 'required|string|exists:a05_md_vessel,id_md_vessel',
            'id_md_port'   => 'required|string|exists:a06_md_port,id_md_port',
        ]);

        $vessel = Vessel::findOrFail($request->id_md_vessel);
        $port   = Port::findOrFail($request->id_md_port);

        $loa = (float) $vessel->loa;
        $grt = (float) $vessel->gt;

        $tier = $port->getEpdaTierForVessel($loa, $grt);

        if (!$tier) {
            return response()->json([
                'success' => false,
                'message' => "Belum ada Tier tarif yang cocok untuk kapal ini (LOA {$loa} m, GRT {$grt}) di pelabuhan {$port->name_port}.",
            ], 422);
        }

        return response()->json([
            'success'   => true,
            'tier'      => ['id' => $tier->id_port_tier, 'nama' => $tier->nama_tier],
            'variables' => $tier->requiredTransactionVariables(),
        ]);
    }

    // ─────────────────────────────────────────────
    // AJAX: kalkulasi preview (dipanggil setelah variabel transaksi diisi)
    // ─────────────────────────────────────────────
    public function calculate(Request $request)
    {
        $request->validate([
            'id_md_vessel'   => 'required|string|exists:a05_md_vessel,id_md_vessel',
            'id_md_port'     => 'required|string|exists:a06_md_port,id_md_port',
            'variabel_input' => 'nullable|array',
        ]);

        $result = $this->epdaService->calculate(
            $request->id_md_vessel,
            $request->id_md_port,
            $request->input('variabel_input', [])
        );

        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['message']], 422);
        }

        return response()->json(['success' => true, 'data' => $result]);
    }

    // ─────────────────────────────────────────────
    // STORE
    // ─────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'tgl_epda'       => 'required|date',
            'id_md_vessel'   => 'required|string|exists:a05_md_vessel,id_md_vessel',
            'id_md_port'     => 'required|string|exists:a06_md_port,id_md_port',
            'id_port_tier'   => 'nullable|string|exists:a11_md_epda_port_tier,id_port_tier',
            'variabel_input' => 'nullable|string', // JSON string dari form
            'items'          => 'required|string', // JSON string dari form (hasil akhir, bisa sudah diubah manual)
            'note'           => 'nullable|string|max:1000',
        ]);

        $variabelInput = json_decode($request->input('variabel_input', '{}'), true) ?: [];
        $items = json_decode($request->input('items', '[]'), true) ?: [];

        $mainItems = array_values(array_filter($items, fn($r) => ($r['role'] ?? 'utama') !== 'komponen'));
        if (empty($mainItems)) {
            return back()->withErrors(['epda' => 'Tidak ada item untuk disimpan. Pilih kapal & pelabuhan yang punya Tier aktif.'])->withInput();
        }

        $vessel = Vessel::find($request->id_md_vessel);

        DB::beginTransaction();
        try {
            $idEpda = IdGenerator::generate('B08', 'b08_epda', 'id_epda');
            $noEpda = 'EPDA/' . date('Y') . '/' . str_pad(
                Epda::whereYear('created_at', date('Y'))->count() + 1, 4, '0', STR_PAD_LEFT
            );

            $subtotal = 0.0;
            $vatTotal = 0.0;
            foreach ($mainItems as $row) {
                $nilai = (float) ($row['nilai'] ?? 0);
                if (!empty($row['is_ppn'])) {
                    $vatTotal += $nilai;
                } else {
                    $subtotal += $nilai;
                }
            }
            $grandTotal = $subtotal + $vatTotal;

            $epda = Epda::create([
                'id_epda'         => $idEpda,
                'no_epda'         => $noEpda,
                'tgl_epda'        => $request->tgl_epda,
                'id_md_port'      => $request->id_md_port,
                'id_md_vessel'    => $request->id_md_vessel,
                'id_port_tier'    => $request->id_port_tier,
                'grt_saat_hitung' => $vessel->gt ?? null,
                'loa_saat_hitung' => $vessel->loa ?? null,
                'variabel_input'  => $variabelInput,
                'subtotal'        => round($subtotal, 2),
                'vat_total'       => round($vatTotal, 2),
                'grand_total'     => round($grandTotal, 2),
                'status'          => 'draft',
                'note'            => $request->note,
            ]);

            $urutan = 0;
            foreach ($mainItems as $row) {
                $urutan++;
                $idRow = IdGenerator::generate('B09', 'b09_epda_item', 'id_epda_item');

                EpdaItem::create([
                    'id_epda_item'           => $idRow,
                    'id_epda'                => $idEpda,
                    'id_port_tier_item'      => $row['id_port_tier_item'] ?? null,
                    'id_parent_epda_item'    => null,
                    'id_md_invoice'          => $row['id_md_invoice'] ?? null,
                    'nama_item'              => $row['nama_item'] ?? '-',
                    'kategori'               => $row['kategori'] ?? null,
                    'role'                   => 'utama',
                    'formula_template_kode'  => $row['formula_template_kode'] ?? null,
                    'expression_snapshot'    => $row['expression'] ?? null,
                    'params_snapshot'        => $row['params'] ?? [],
                    'satuan'                 => $row['satuan'] ?? 'IDR',
                    'is_ppn'                 => !empty($row['is_ppn']),
                    'nilai'                  => round((float) ($row['nilai'] ?? 0), 2),
                    'is_manual_override'     => !empty($row['is_manual_override']),
                    'urutan'                 => $urutan,
                ]);

                foreach ($row['components'] ?? [] as $child) {
                    $urutan++;
                    $idChild = IdGenerator::generate('B09', 'b09_epda_item', 'id_epda_item');

                    EpdaItem::create([
                        'id_epda_item'           => $idChild,
                        'id_epda'                => $idEpda,
                        'id_port_tier_item'      => $child['id_port_tier_item'] ?? null,
                        'id_parent_epda_item'    => $idRow,
                        'id_md_invoice'          => $child['id_md_invoice'] ?? null,
                        'nama_item'              => $child['nama_item'] ?? '-',
                        'kategori'               => null,
                        'role'                   => 'komponen',
                        'formula_template_kode'  => $child['formula_template_kode'] ?? null,
                        'expression_snapshot'    => $child['expression'] ?? null,
                        'params_snapshot'        => $child['params'] ?? [],
                        'satuan'                 => $child['satuan'] ?? 'IDR',
                        'is_ppn'                 => false,
                        'nilai'                  => round((float) ($child['nilai'] ?? 0), 2),
                        'is_manual_override'     => !empty($child['is_manual_override']),
                        'urutan'                 => $urutan,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('epda.show', $idEpda)
                ->with('success', 'EPDA ' . $noEpda . ' berhasil dibuat.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('EPDA store error: ' . $e->getMessage());
            return back()->withErrors(['epda' => 'Gagal menyimpan: ' . $e->getMessage()])->withInput();
        }
    }

    // ─────────────────────────────────────────────
    // SHOW
    // ─────────────────────────────────────────────
    public function show(string $id)
    {
        $epda = Epda::with(['port', 'vessel', 'tier', 'items.invoice', 'items.components'])->findOrFail($id);
        return view('data.epda.show', compact('epda'));
    }

    // ─────────────────────────────────────────────
    // FINALIZE (ubah status draft → final)
    // ─────────────────────────────────────────────
    public function finalize(string $id)
    {
        $epda = Epda::findOrFail($id);
        if ($epda->status === 'final') {
            return response()->json(['success' => false, 'message' => 'EPDA sudah final.'], 422);
        }
        $epda->update(['status' => 'final']);
        return response()->json(['success' => true, 'message' => 'EPDA berhasil di-finalize.']);
    }

    // ─────────────────────────────────────────────
    // DESTROY
    // ─────────────────────────────────────────────
    public function destroy(string $id)
    {
        $epda = Epda::findOrFail($id);
        if ($epda->status === 'final') {
            return response()->json(['success' => false, 'message' => 'EPDA final tidak bisa dihapus.'], 422);
        }
        $epda->delete();
        return response()->json(['success' => true, 'message' => 'EPDA berhasil dihapus.']);
    }
}
