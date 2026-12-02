<?php

namespace App\Services;

use App\Models\Master\Port;
use App\Models\Master\Vessel;
use App\Services\Epda\FormulaEngine;

class EpdaService
{
    /**
     * Cari Tier & hitung semua item EPDA secara otomatis berdasarkan
     * konfigurasi di Master Port & Tarif (a11/a12).
     *
     * Catatan penting:
     *  - Hanya item ber-role "utama" yang masuk ke subtotal.
     *  - Item ber-role "komponen" (anak dari suatu item utama) tetap
     *    dihitung & ditampilkan untuk transparansi (baris a/b/c), TAPI
     *    nilainya tidak dijumlah lagi terpisah ke subtotal — nilainya
     *    sudah ikut dipakai via variabel {components_total} di rumus
     *    induknya (atau memang hanya rincian, tergantung rumus induk).
     *  - Rumus & parameter 100% berasal dari konfigurasi Tier (a12), bukan
     *    hardcode di kode — menambah rumus baru = tambah baris Template
     *    Rumus, bukan ubah kode ini.
     *
     * @param  string $idMdVessel  ID kapal
     * @param  string $idMdPort    ID pelabuhan
     * @param  array  $inputEpda   Variabel input bebas dari user, mis.
     *                             ['cargo_mt'=>2000,'kurs'=>0,'durasi_hari'=>2,
     *                              'jumlah_movement'=>4,'jumlah_jam'=>2,
     *                              'jumlah_tugboat'=>2,'jumlah_inout'=>2]
     */
    public function calculate(string $idMdVessel, string $idMdPort, array $inputEpda): array
    {
        $vessel = Vessel::findOrFail($idMdVessel);
        $port   = Port::findOrFail($idMdPort);

        $grt = (float) $vessel->gt;
        $loa = (float) $vessel->loa;

        $tier = $port->getEpdaTierForVessel($loa, $grt);

        if (!$tier) {
            return [
                'success' => false,
                'message' => "Belum ada Tier tarif yang cocok untuk kapal ini (LOA {$loa} m, GRT {$grt}) di pelabuhan {$port->name_port}. Silakan buat Tier di Master Port & Tarif.",
                'vessel'  => $vessel,
                'port'    => $port,
            ];
        }

        // Variabel yang sama untuk SEMUA item (dari data kapal).
        $baseVars = [
            'GRT' => $grt,
            'GT'  => $grt, // alias, jaga kompatibilitas penamaan
            'LOA' => $loa,
            'HP'  => (float) ($vessel->hp ?? 0),
        ];

        $mainItems = $tier->mainItems()
            ->with(['invoice', 'formulaTemplate', 'components.invoice', 'components.formulaTemplate'])
            ->get();

        $rows = [];
        $groups = [];
        $subtotal = 0.0;
        $vatTotal = 0.0;

        foreach ($mainItems as $item) {
            if (!$item->formulaTemplate) {
                continue;
            }

            // 1) Hitung komponen (anak) dulu, jika ada.
            $childRows = [];
            $componentsTotal = 0.0;

            foreach ($item->components as $child) {
                if (!$child->formulaTemplate) {
                    continue;
                }
                $childVars = array_merge(
                    $baseVars,
                    $child->params ?? [],
                    $this->resolveTransaksiVars($child, $inputEpda)
                );
                $childValue = FormulaEngine::evaluate($child->formulaTemplate->expression, $childVars);
                $componentsTotal += $childValue;

                $childRows[] = [
                    'id_port_tier_item' => $child->id_port_tier_item,
                    'id_md_invoice'     => $child->id_md_invoice,
                    'nama_item'         => $child->nama_item,
                    'role'              => 'komponen',
                    'formula_template_kode' => $child->formulaTemplate->kode,
                    'formula_template_nama' => $child->formulaTemplate->nama,
                    'expression'        => $child->formulaTemplate->expression,
                    'params'            => $childVars,
                    'param_schema'      => $this->editableParamSchema($child, $childVars),
                    'formula_preview'   => FormulaEngine::preview($child->formulaTemplate->expression, $childVars),
                    'satuan'            => $child->satuan,
                    'urutan'            => $child->urutan,
                    'nilai'             => round($childValue, 2),
                ];
            }

            // 2) Hitung item utama — {components_total} tersedia untuk
            //    rumus seperti "SUM_OF_COMPONENTS": {components_total} * {multiplier}
            $itemVars = array_merge(
                $baseVars,
                $item->params ?? [],
                $this->resolveTransaksiVars($item, $inputEpda),
                ['components_total' => round($componentsTotal, 6)]
            );

            if ($item->is_ppn) {
                $itemVars['subtotal'] = $subtotal;
            }

            $nilai = FormulaEngine::evaluate($item->formulaTemplate->expression, $itemVars);

            if ($item->is_ppn) {
                $vatTotal += $nilai;
            } else {
                $subtotal += $nilai;
            }

            $kategoriTampil = $item->kategori_tampil;

            $row = [
                'id_port_tier_item' => $item->id_port_tier_item,
                'id_md_invoice'     => $item->id_md_invoice,
                'nama_item'         => $item->nama_item,
                'kategori'          => $kategoriTampil,
                'role'              => 'utama',
                'formula_template_kode' => $item->formulaTemplate->kode,
                'formula_template_nama' => $item->formulaTemplate->nama,
                'expression'        => $item->formulaTemplate->expression,
                'params'            => $itemVars,
                'param_schema'      => $this->editableParamSchema($item, $itemVars),
                'formula_preview'   => FormulaEngine::preview($item->formulaTemplate->expression, $itemVars),
                'satuan'            => $item->satuan,
                'is_ppn'            => (bool) $item->is_ppn,
                'urutan'            => $item->urutan,
                'nilai'             => round($nilai, 2),
                'components'        => $childRows,
            ];

            $rows[] = $row;

            if (!isset($groups[$kategoriTampil])) {
                $groups[$kategoriTampil] = ['label' => $kategoriTampil, 'items' => [], 'subtotal' => 0];
            }
            $groups[$kategoriTampil]['items'][] = $row;
            $groups[$kategoriTampil]['subtotal'] += $row['nilai'];
        }

        $groups = collect($groups)->values()->all();
        $grandTotal = $subtotal + $vatTotal;

        return [
            'success'     => true,
            'vessel'      => [
                'id'   => $vessel->id_md_vessel,
                'name' => $vessel->vessel_name,
                'grt'  => $grt,
                'loa'  => $loa,
                'hp'   => (float) ($vessel->hp ?? 0),
            ],
            'port'        => [
                'id'   => $port->id_md_port,
                'name' => $port->name_port,
            ],
            'tier'        => [
                'id'       => $tier->id_port_tier,
                'nama'     => $tier->nama_tier,
                'loa_min'  => $tier->loa_min,
                'loa_max'  => $tier->loa_max,
                'grt_min'  => $tier->grt_min,
                'grt_max'  => $tier->grt_max,
            ],
            'input'       => $inputEpda,
            'items'       => $rows,
            'groups'      => $groups,
            'subtotal'    => round($subtotal, 2),
            'vat_total'   => round($vatTotal, 2),
            'grand_total' => round($grandTotal, 2),
        ];
    }

    /**
     * Ambil nilai variabel ber-scope "transaksi" KHUSUS milik satu item
     * (bukan global), supaya dua item yang sama-sama punya variabel
     * bernama sama (mis. "jumlah_hari") tetap bisa punya nilai berbeda.
     *
     * Frontend mengirim $inputEpda dengan key gabungan
     * "{id_port_tier_item}__{nama_variabel}" (lihat
     * PortEpdaTemplate::requiredTransactionVariables()). Method ini
     * menerjemahkannya balik jadi nama variabel polos (mis. "jumlah_hari")
     * supaya cocok dengan placeholder "{jumlah_hari}" di rumus item ini.
     *
     * @return array<string, float>
     */
    private function resolveTransaksiVars($item, array $inputEpda): array
    {
        if (!$item->formulaTemplate) {
            return [];
        }

        $vars = [];
        foreach ($item->formulaTemplate->param_schema ?? [] as $p) {
            if (($p['scope'] ?? 'tier') !== 'transaksi') {
                continue;
            }
            $paramKey = $p['key'] ?? null;
            if (!$paramKey) {
                continue;
            }
            $compositeKey = $item->id_port_tier_item . '__' . $paramKey;
            $vars[$paramKey] = (float) ($inputEpda[$compositeKey] ?? $p['default'] ?? 0);
        }

        return $vars;
    }

    /**
     * Daftar parameter rumus item ini yang BOLEH diubah manual di halaman
     * EPDA (baik yang tadinya "tetap di Tier" maupun "variabel transaksi"
     * — begitu sampai di EPDA, keduanya sama-sama boleh diubah oleh user
     * saat itu juga, tanpa mengubah master Tier-nya).
     *
     * Variabel sistem (GRT/LOA/HP/components_total/subtotal) SENGAJA tidak
     * dimasukkan di sini — nilainya otomatis dari kapal/komponen, bukan
     * untuk diketik manual.
     *
     * @param  array $resolvedVars  Vars yang SUDAH dihitung untuk item ini
     *                              (hasil merge tier params + transaksi vars),
     *                              supaya nilai awal di kolom edit = nilai
     *                              yang benar-benar dipakai saat ini.
     * @return array<int, array{key:string,label:string,unit:?string,value:float}>
     */
    private function editableParamSchema($item, array $resolvedVars): array
    {
        if (!$item->formulaTemplate) {
            return [];
        }

        $systemVars = ['GRT', 'GT', 'LOA', 'HP', 'components_total', 'subtotal'];
        $expression = $item->formulaTemplate->expression ?? '';
        $schema = [];

        // GRT dipakai di rumus ini? Tampilkan paling depan & read-only —
        // nilainya ikut data kapal (GT), bukan sesuatu yang diisi manual
        // per item, jadi cukup diperlihatkan sebagai info saja.
        if (preg_match('/\{GRT\}/', $expression)) {
            $schema[] = [
                'key'         => 'GRT',
                'label'       => 'GRT',
                'unit'        => null,
                'is_currency' => false,
                'currency'    => 'IDR',
                'readonly'    => true,
                'value'       => (float) ($resolvedVars['GRT'] ?? 0),
            ];
        }

        $normal  = [];
        $percent = [];

        foreach ($item->formulaTemplate->param_schema ?? [] as $p) {
            $key = $p['key'] ?? null;
            if (!$key || in_array($key, $systemVars, true)) {
                continue;
            }

            $entry = [
                'key'         => $key,
                'label'       => $p['label'] ?? $key,
                'unit'        => $p['unit'] ?? null,
                'is_currency' => (bool) ($p['is_currency'] ?? false),
                'currency'    => $p['currency'] ?? 'IDR',
                'readonly'    => false,
                'value'       => (float) ($resolvedVars[$key] ?? $p['default'] ?? 0),
            ];

            // Parameter persen ditaruh paling belakang sendiri. Selain
            // type eksplisit "percent", kita juga deteksi dari nama/key/
            // satuan yang mengandung "persen"/"%" — banyak template lama
            // dibuat dengan Tipe masih "Angka" walau isinya persentase.
            $isPercent = ($p['type'] ?? 'number') === 'percent'
                || preg_match('/persen|presentase|%/i', ($p['label'] ?? '') . ' ' . $key . ' ' . ($p['unit'] ?? ''));

            if ($isPercent) {
                $percent[] = $entry;
            } else {
                $normal[] = $entry;
            }
        }

        return array_merge($schema, $normal, $percent);
    }
}
