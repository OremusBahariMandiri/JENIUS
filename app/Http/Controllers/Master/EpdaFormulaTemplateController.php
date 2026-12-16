<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\EpdaFormulaTemplate;
use App\Helpers\IdGenerator;
use Illuminate\Http\Request;

/**
 * Master Formula Template — tempat admin mendaftarkan "tipe rumus" yang
 * bisa dipakai berulang di banyak Item/Tier (lihat PortEpdaItem).
 *
 * Menambah rumus baru = tambah baris di sini (expression + param_schema),
 * TIDAK perlu ubah kode/migration.
 */
class EpdaFormulaTemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = EpdaFormulaTemplate::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama', 'like', "%{$s}%")->orWhere('kode', 'like', "%{$s}%");
            });
        }

        $templates = $query->orderBy('nama')->paginate(20)->withQueryString();

        return view('master.epda_formula.index', compact('templates'));
    }

    public function create()
    {
        return view('master.epda_formula.create');
    }

    public function edit(string $id)
    {
        $template = EpdaFormulaTemplate::findOrFail($id);

        return view('master.epda_formula.edit', compact('template'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $template = EpdaFormulaTemplate::create([
            'id_formula_template' => IdGenerator::generate('FML', 'a10_md_epda_formula_template', 'id_formula_template'),
            ...$data,
        ]);

        return response()->json(['success' => true, 'data' => $template]);
    }

    public function update(Request $request, string $id)
    {
        $template = EpdaFormulaTemplate::findOrFail($id);
        $data = $this->validateData($request, $template->id_formula_template);
        $template->update($data);

        return response()->json(['success' => true, 'data' => $template]);
    }

    public function destroy(string $id)
    {
        $template = EpdaFormulaTemplate::findOrFail($id);

        if ($template->tierItems()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Template ini masih dipakai di satu atau lebih Tier — tidak bisa dihapus.',
            ], 422);
        }

        $template->delete();

        return response()->json(['success' => true]);
    }

    /** JSON: satu template + param_schema-nya, dipakai AJAX di wizard Tier. */
    public function show(string $id)
    {
        $template = EpdaFormulaTemplate::findOrFail($id);
        return response()->json(['success' => true, 'data' => $template]);
    }

    /** JSON: semua template aktif, untuk dropdown di wizard Tier. */
    public function options()
    {
        $templates = EpdaFormulaTemplate::where('is_active', true)->orderBy('nama')->get();
        return response()->json(['success' => true, 'data' => $templates]);
    }

    /**
     * Nama variabel sistem yang SELALU otomatis tersedia saat rumus
     * dievaluasi (disuntik oleh EpdaService / FormulaEngine) — lihat
     * dokumentasi di EpdaFormulaTemplate. Dicocokkan tanpa peka
     * besar/kecil huruf (lihat FormulaEngine::evaluate()).
     *
     * Parameter TIDAK BOLEH memakai salah satu nama ini: kalau boleh,
     * nilai parameter itu akan diam-diam MENIMPA nilai asli dari kapal
     * di EpdaService (array_merge($baseVars, $item->params, ...) —
     * array belakangan menang), jadi {GRT} di rumus bisa jadi bukan GRT
     * kapal yang sebenarnya lagi.
     */
    public const RESERVED_VAR_NAMES = ['grt', 'gt', 'loa', 'hp', 'components_total', 'subtotal'];

    private function validateData(Request $request, ?string $ignoreId = null): array
    {
        $request->validate([
            'kode'                  => 'required|string|max:60|unique:a10_md_epda_formula_template,kode,' . ($ignoreId ?: 'NULL') . ',id_formula_template',
            'nama'                  => 'required|string|max:150',
            'deskripsi'             => 'nullable|string',
            'expression'            => 'required|string|max:1000',
            'param_schema'          => 'nullable|array',
            'param_schema.*.key'    => [
                'required_with:param_schema', 'string', 'regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
                function ($attribute, $value, $fail) {
                    if (in_array(strtolower($value), self::RESERVED_VAR_NAMES, true)) {
                        $fail("\"{$value}\" sudah dipakai sebagai variabel sistem ({{$value}} otomatis tersedia dari data kapal) — tidak boleh dipakai ulang sebagai nama Parameter. Pakai nama lain, atau hapus baris Parameter ini kalau memang maksudnya memakai variabel sistem.");
                    }
                },
            ],
            'param_schema.*.label'  => 'required_with:param_schema|string|max:100',
            'param_schema.*.unit'   => 'nullable|string|max:20',
            'param_schema.*.type'   => 'nullable|in:number,percent',
            'param_schema.*.default'=> 'nullable|numeric',
            'param_schema.*.scope'  => 'nullable|in:tier,transaksi',
            'param_schema.*.is_currency' => 'nullable|boolean',
            'param_schema.*.currency'    => 'nullable|in:IDR,USD',
            'is_active'             => 'nullable|boolean',
        ]);

        // Data dikirim lewat form-urlencoded, jadi semua nilai (termasuk
        // boolean) datang sebagai string ("1"/"0"/"true"/"false"). Cast
        // eksplisit di sini supaya yang tersimpan di DB benar-benar boolean
        // asli, bukan string "0" yang di JS/PHP keduanya truthy jika salah cek.
        $paramSchema = collect($request->input('param_schema', []))
            ->map(function ($p) {
                $p['is_currency'] = filter_var($p['is_currency'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $p['default']     = isset($p['default']) ? (float) $p['default'] : 0;
                return $p;
            })
            ->all();

        return [
            'kode'         => $request->kode,
            'nama'         => $request->nama,
            'deskripsi'    => $request->deskripsi,
            'expression'   => $request->expression,
            'param_schema' => $paramSchema,
            'is_active'    => $request->boolean('is_active', true),
        ];
    }
}
