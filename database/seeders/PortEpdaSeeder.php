<?php

namespace Database\Seeders;

use App\Helpers\IdGenerator;
use App\Models\Master\EpdaFormulaTemplate;
use App\Models\Master\Invoice;
use App\Models\Master\Port;
use App\Models\Master\PortEpdaItem;
use App\Models\Master\PortEpdaTemplate;
use Illuminate\Database\Seeder;

/**
 * Seeder EPDA — skema dinamis (lihat migration 2026_11_26_000001).
 *
 * 1) Selalu membuat satu set Template Rumus dasar yang bisa dipakai ulang
 *    di Tier manapun (ini yang membuat sistem "dinamis": menambah rumus
 *    baru = tambah baris di sini / lewat halaman Master Formula Template,
 *    bukan ubah kode).
 * 2) Jika ada data Port & Invoice (a06 / a04) yang sudah ada di sistem,
 *    dibuatkan SATU contoh Tier + beberapa Item supaya begitu migrasi
 *    selesai, user langsung punya contoh yang bisa dibuka di halaman
 *    EPDA tanpa harus setup dari nol.
 */
class PortEpdaSeeder extends Seeder
{
    public function run(): void
    {
        $templates = $this->seedFormulaTemplates();
        $this->seedDemoTier($templates);
    }

    /**
     * @return array<string, EpdaFormulaTemplate> keyed by kode
     */
    private function seedFormulaTemplates(): array
    {
        $defs = [
            [
                'kode'       => 'FLAT',
                'nama'       => 'Tarif Tetap (Flat)',
                'deskripsi'  => 'Nilai tetap, tidak tergantung variabel apapun.',
                'expression' => '{tarif}',
                'param_schema' => [
                    ['key' => 'tarif', 'label' => 'Tarif', 'unit' => 'IDR', 'type' => 'number', 'default' => 0],
                ],
            ],
            [
                'kode'       => 'PER_GRT',
                'nama'       => 'Tarif per GRT',
                'deskripsi'  => 'Tarif dasar + (GRT x tarif per GRT).',
                'expression' => '{tarif_dasar} + ({GRT} * {tarif_per_grt})',
                'param_schema' => [
                    ['key' => 'tarif_dasar', 'label' => 'Tarif Dasar', 'unit' => 'IDR', 'type' => 'number', 'default' => 0],
                    ['key' => 'tarif_per_grt', 'label' => 'Tarif per GRT', 'unit' => 'IDR', 'type' => 'number', 'default' => 0],
                ],
            ],
            [
                'kode'       => 'PER_HP_X_JAM',
                'nama'       => 'Tarif per HP x Jam (Tug Assist)',
                'deskripsi'  => 'Dipakai untuk item seperti pandu/tunda: tarif per HP dikali jumlah jam pemakaian.',
                'expression' => '{HP} * {tarif_per_hp} * {jumlah_jam}',
                'param_schema' => [
                    ['key' => 'tarif_per_hp', 'label' => 'Tarif per HP', 'unit' => 'IDR', 'type' => 'number', 'default' => 0],
                    ['key' => 'jumlah_jam', 'label' => 'Jumlah Jam', 'unit' => 'jam', 'type' => 'number', 'default' => 1],
                ],
            ],
            [
                'kode'       => 'SUM_OF_COMPONENTS',
                'nama'       => 'Jumlah Komponen x Pengali',
                'deskripsi'  => 'Untuk item utama yang nilainya = total semua komponen (anak) di bawahnya, dikali multiplier (biasanya 1).',
                'expression' => '{components_total} * {multiplier}',
                'param_schema' => [
                    ['key' => 'multiplier', 'label' => 'Pengali', 'unit' => 'x', 'type' => 'number', 'default' => 1],
                ],
            ],
            [
                'kode'       => 'PERSENTASE_DARI_SUBTOTAL',
                'nama'       => 'Persentase dari Subtotal (PPN/Jasa)',
                'deskripsi'  => 'Untuk baris PPN / biaya jasa yang dihitung dari subtotal berjalan.',
                'expression' => '{subtotal} * {persen} / 100',
                'param_schema' => [
                    ['key' => 'persen', 'label' => 'Persentase', 'unit' => '%', 'type' => 'percent', 'default' => 11],
                ],
            ],
            [
                'kode'       => 'PER_CARGO',
                'nama'       => 'Tarif per Ton/Cargo',
                'deskripsi'  => 'Tarif dikali jumlah muatan (mis. cargo dalam MT).',
                'expression' => '{tarif_per_ton} * {cargo_mt}',
                'param_schema' => [
                    ['key' => 'tarif_per_ton', 'label' => 'Tarif per Ton', 'unit' => 'IDR', 'type' => 'number', 'default' => 0],
                    ['key' => 'cargo_mt', 'label' => 'Jumlah Cargo', 'unit' => 'MT', 'type' => 'number', 'default' => 0],
                ],
            ],
        ];

        $result = [];
        foreach ($defs as $d) {
            $tpl = EpdaFormulaTemplate::firstOrCreate(
                ['kode' => $d['kode']],
                [
                    'id_formula_template' => IdGenerator::generate('FML', 'a10_md_epda_formula_template', 'id_formula_template'),
                    'nama'         => $d['nama'],
                    'deskripsi'    => $d['deskripsi'],
                    'expression'   => $d['expression'],
                    'param_schema' => $d['param_schema'],
                    'is_active'    => true,
                ]
            );
            $result[$d['kode']] = $tpl;
        }

        return $result;
    }

    private function seedDemoTier(array $templates): void
    {
        $port = Port::orderBy('created_at')->first();
        if (!$port) {
            return; // tidak ada master port — lewati demo data, template rumus tetap dibuat.
        }

        if (PortEpdaTemplate::where('id_md_port', $port->id_md_port)->exists()) {
            return; // sudah ada tier untuk port ini (idempotent, jangan dobel saat re-seed)
        }

        $tier = PortEpdaTemplate::create([
            'id_port_tier' => IdGenerator::generate('TIR', 'a11_md_epda_port_tier', 'id_port_tier'),
            'id_md_port'   => $port->id_md_port,
            'nama_tier'    => 'LOA 0 - 300 m (Contoh)',
            'loa_min'      => 0,
            'loa_max'      => 300,
            'grt_min'      => null,
            'grt_max'      => null,
            'keterangan'   => 'Tier contoh hasil seeding otomatis. Silakan sesuaikan atau hapus.',
            'is_active'    => true,
        ]);

        // Ambil sampai 3 invoice item yang sudah ada untuk dijadikan contoh.
        $invoices = Invoice::orderBy('created_at')->limit(3)->get();
        if ($invoices->isEmpty()) {
            return; // tidak ada master item — tier kosong, user tinggal isi manual.
        }

        $urutan = 0;

        // Item 1: contoh item dengan 2 komponen (Basic + Variable), total via SUM_OF_COMPONENTS.
        $first = $invoices->get(0);
        if ($first) {
            $urutan++;
            $parent = PortEpdaItem::create([
                'id_port_tier_item' => IdGenerator::generate('TIT', 'a12_md_epda_port_tier_item', 'id_port_tier_item'),
                'id_port_tier'       => $tier->id_port_tier,
                'id_md_invoice'      => $first->id_md_invoice,
                'kategori'           => 'Jasa Labuh & Pandu',
                'role'               => 'utama',
                'id_parent_port_tier_item' => null,
                'id_formula_template'=> $templates['SUM_OF_COMPONENTS']->id_formula_template,
                'params'             => ['multiplier' => 1],
                'satuan'             => 'IDR',
                'is_ppn'             => false,
                'urutan'             => $urutan,
                'is_active'          => true,
            ]);

            $urutan++;
            PortEpdaItem::create([
                'id_port_tier_item' => IdGenerator::generate('TIT', 'a12_md_epda_port_tier_item', 'id_port_tier_item'),
                'id_port_tier'       => $tier->id_port_tier,
                'id_md_invoice'      => $first->id_md_invoice,
                'kategori'           => null,
                'role'               => 'komponen',
                'id_parent_port_tier_item' => $parent->id_port_tier_item,
                'id_formula_template'=> $templates['PER_GRT']->id_formula_template,
                'params'             => ['tarif_dasar' => 500000, 'tarif_per_grt' => 150],
                'satuan'             => 'IDR',
                'is_ppn'             => false,
                'urutan'             => $urutan,
                'is_active'          => true,
            ]);

            $urutan++;
            PortEpdaItem::create([
                'id_port_tier_item' => IdGenerator::generate('TIT', 'a12_md_epda_port_tier_item', 'id_port_tier_item'),
                'id_port_tier'       => $tier->id_port_tier,
                'id_md_invoice'      => $first->id_md_invoice,
                'kategori'           => null,
                'role'               => 'komponen',
                'id_parent_port_tier_item' => $parent->id_port_tier_item,
                'id_formula_template'=> $templates['PER_HP_X_JAM']->id_formula_template,
                'params'             => ['tarif_per_hp' => 25, 'jumlah_jam' => 2],
                'satuan'             => 'IDR',
                'is_ppn'             => false,
                'urutan'             => $urutan,
                'is_active'          => true,
            ]);
        }

        // Item 2: contoh item flat sederhana.
        $second = $invoices->get(1) ?? $first;
        if ($second) {
            $urutan++;
            PortEpdaItem::create([
                'id_port_tier_item' => IdGenerator::generate('TIT', 'a12_md_epda_port_tier_item', 'id_port_tier_item'),
                'id_port_tier'       => $tier->id_port_tier,
                'id_md_invoice'      => $second->id_md_invoice,
                'kategori'           => 'Biaya Administrasi',
                'role'               => 'utama',
                'id_parent_port_tier_item' => null,
                'id_formula_template'=> $templates['FLAT']->id_formula_template,
                'params'             => ['tarif' => 750000],
                'satuan'             => 'IDR',
                'is_ppn'             => false,
                'urutan'             => $urutan,
                'is_active'          => true,
            ]);
        }

        // Item 3: baris PPN dari subtotal berjalan.
        $third = $invoices->get(2) ?? $first;
        if ($third) {
            $urutan++;
            PortEpdaItem::create([
                'id_port_tier_item' => IdGenerator::generate('TIT', 'a12_md_epda_port_tier_item', 'id_port_tier_item'),
                'id_port_tier'       => $tier->id_port_tier,
                'id_md_invoice'      => $third->id_md_invoice,
                'kategori'           => 'Pajak',
                'role'               => 'utama',
                'id_parent_port_tier_item' => null,
                'id_formula_template'=> $templates['PERSENTASE_DARI_SUBTOTAL']->id_formula_template,
                'params'             => ['persen' => 11],
                'satuan'             => 'IDR',
                'is_ppn'             => true,
                'urutan'             => $urutan,
                'is_active'          => true,
            ]);
        }
    }
}
