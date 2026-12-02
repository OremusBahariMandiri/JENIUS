<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Template Rumus EPDA — reusable di banyak item/tier.
 *
 * `param_schema` adalah daftar parameter yang dibutuhkan rumus ini, mis:
 *   [
 *     ["key"=>"tarif_dasar",    "label"=>"Tarif Dasar",    "unit"=>"IDR", "type"=>"number",  "default"=>0],
 *     ["key"=>"tarif_variabel","label"=>"Tarif / Unit",   "unit"=>"IDR", "type"=>"number",  "default"=>0],
 *     ["key"=>"multiplier",     "label"=>"Multiplier",     "unit"=>"%",   "type"=>"percent", "default"=>1],
 *   ]
 *
 * Variabel tambahan yang SELALU tersedia saat rumus dievaluasi (tanpa perlu
 * didaftarkan di param_schema), disuntik otomatis oleh EpdaService:
 *   Dari kapal   : {GRT}, {LOA}, {HP}
 *   Dari input   : apa pun yang diisi user saat buat EPDA (mis. {cargo_mt},
 *                  {kurs}, {durasi_hari}, {jumlah_movement}, {jumlah_jam},
 *                  {jumlah_tugboat}, {jumlah_inout}, {jumlah_orang})
 *   Komputasi    : {components_total} (jumlah semua komponen/anak item ini,
 *                  jika ada), {subtotal} (subtotal berjalan, khusus item PPN)
 *
 * Menambah rumus baru = tambah BARIS di tabel ini (lewat halaman Master
 * Formula Template), BUKAN mengubah kode/struktur tabel.
 */
class EpdaFormulaTemplate extends Model
{
    use SoftDeletes;

    protected $table = 'a10_md_epda_formula_template';
    protected $primaryKey = 'id_formula_template';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_formula_template',
        'kode',
        'nama',
        'deskripsi',
        'expression',
        'param_schema',
        'is_active',
    ];

    protected $casts = [
        'param_schema' => 'array',
        'is_active'    => 'boolean',
    ];

    public function tierItems()
    {
        return $this->hasMany(PortEpdaItem::class, 'id_formula_template', 'id_formula_template');
    }

    /**
     * Default params (key => default value) dari param_schema, dipakai
     * untuk pre-fill form saat template ini pertama kali dipilih.
     */
    public function defaultParams(): array
    {
        $out = [];
        foreach ($this->param_schema ?? [] as $p) {
            $out[$p['key']] = $p['default'] ?? 0;
        }
        return $out;
    }
}
