<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * REBUILD skema EPDA menjadi dinamis — TANPA master baru untuk Item.
     *
     * Master yang dipakai tetap yang sudah ada:
     *   - Item      → a04_md_invoice   (invoice_typ = nama item, invoice_ctg = kategori)
     *   - Port      → a06_md_port
     *   - Vessel    → a05_md_vessel (gt, loa, hp)
     *
     * Masalah skema lama (a07/a08/b07) yang diperbaiki di sini:
     *  - Rumus & parameter (tarif_dasar, tarif_variabel, markup, presentase,
     *    fuel_liter, ...) di-hardcode sebagai KOLOM TABEL. Setiap kali
     *    butuh parameter baru → harus ALTER TABLE (lihat migration
     *    add_formula_type_to_port_epda_item_table, add_parent_id_to_epda_item,
     *    add_parent_trx_item_to_epda_item — semuanya nambal kolom baru).
     *  - Ada 2 konsep "parent" yang berbeda & tidak konsisten
     *    (parent_id di master item vs parent_trx_item_id di transaksi).
     *
     * Skema baru:
     *  - a10_md_epda_formula_template : template rumus + skema parameter
     *    (JSON) — menambah rumus baru = tambah BARIS, bukan ALTER TABLE.
     *  - a11_md_epda_port_tier  : tier tarif per Port berdasarkan LOA/GRT
     *    (dulu a07_md_port_epda_template).
     *  - a12_md_epda_port_tier_item : DI SINI peran (utama/komponen), induk,
     *    template rumus & parameter ditentukan — KHUSUS per tier (dulu
     *    a08_md_port_epda_item), menunjuk ke a04_md_invoice sebagai item.
     *    Item invoice yang sama bebas punya peran & rumus berbeda di
     *    tier/port lain.
     *  - b08_epda / b09_epda_item : transaksi EPDA (dulu b07_epda/b07_epda_item),
     *    variabel input disimpan fleksibel sebagai JSON (variabel_input),
     *    bukan kolom tetap (hari, gerakan, jam, ...).
     */
    public function up(): void
    {
        // Hapus tabel lama (skema lama dianggap usang, diganti total).
        Schema::dropIfExists('b07_epda_item');
        Schema::dropIfExists('b07_epda');
        Schema::dropIfExists('a08_md_port_epda_item');
        Schema::dropIfExists('a07_md_port_epda_template');

        // ── a10: Template Rumus (reusable, parameter dinamis via JSON) ──
        Schema::create('a10_md_epda_formula_template', function (Blueprint $table) {
            $table->string('id_formula_template')->primary();
            $table->string('kode')->unique()
                ->comment('Kode internal, mis. BASIC_PLUS_VARIABLE, PER_GRT, FLAT');
            $table->string('nama');
            $table->text('deskripsi')->nullable();

            $table->text('expression')
                ->comment('Rumus pakai placeholder {nama_variabel}, mis. "({tarif_dasar}+{GRT}*{tarif_variabel})*{multiplier}"');

            $table->json('param_schema')
                ->comment('Daftar parameter milik rumus ini: [{"key":"tarif_dasar","label":"Tarif Dasar","unit":"IDR","type":"number","default":0}, ...]. Menambah parameter baru = ubah JSON ini, BUKAN ALTER TABLE.');

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('kode');
            $table->index('is_active');
        });

        // ── a11: Tier tarif per Port (LOA/GRT range) ────────────────────
        Schema::create('a11_md_epda_port_tier', function (Blueprint $table) {
            $table->string('id_port_tier')->primary();

            $table->string('id_md_port');
            $table->foreign('id_md_port')
                ->references('id_md_port')->on('a06_md_port')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->string('nama_tier')->comment('Mis. "LOA 0-300", "Tarif A"');

            $table->decimal('loa_min', 10, 2)->nullable()->comment('NULL = tanpa batas bawah');
            $table->decimal('loa_max', 10, 2)->nullable()->comment('NULL = tanpa batas atas');
            $table->decimal('grt_min', 12, 2)->nullable();
            $table->decimal('grt_max', 12, 2)->nullable();

            $table->date('berlaku_dari')->nullable();
            $table->date('berlaku_sampai')->nullable();

            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index('id_md_port');
            $table->index(['id_md_port', 'loa_min', 'loa_max']);
            $table->index(['id_md_port', 'grt_min', 'grt_max']);
            $table->index('is_active');
        });

        // ── a12: Konfigurasi Item per Tier — PERAN + INDUK + RUMUS + PARAM
        //          ditentukan DI SINI, item-nya tetap dari a04_md_invoice. ─
        Schema::create('a12_md_epda_port_tier_item', function (Blueprint $table) {
            $table->string('id_port_tier_item')->primary();

            $table->string('id_port_tier');
            $table->foreign('id_port_tier')
                ->references('id_port_tier')->on('a11_md_epda_port_tier')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->string('id_md_invoice')
                ->comment('FK ke master item di a04_md_invoice (invoice_typ = nama item, invoice_ctg = kategori)');
            $table->foreign('id_md_invoice')
                ->references('id_md_invoice')->on('a04_md_invoice')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->string('kategori')->nullable()
                ->comment('Override tampilan kategori khusus tier ini (default ambil dari invoice_ctg)');

            $table->enum('role', ['utama', 'komponen'])->default('utama');

            $table->string('id_parent_port_tier_item')->nullable()
                ->comment('Diisi hanya jika role=komponen. Menunjuk ke baris lain (role=utama) DI TIER YANG SAMA.');
            $table->foreign('id_parent_port_tier_item')
                ->references('id_port_tier_item')->on('a12_md_epda_port_tier_item')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->string('id_formula_template');
            $table->foreign('id_formula_template')
                ->references('id_formula_template')->on('a10_md_epda_formula_template')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->json('params')
                ->comment('Nilai parameter untuk template rumus ini, khusus tier ini. Mis. {"tarif_dasar":900000,"tarif_variabel":45,"multiplier":1.1}');

            $table->string('satuan', 10)->default('IDR');
            $table->boolean('is_ppn')->default(false)
                ->comment('Tandai sebagai baris PPN/VAT — dihitung dari subtotal berjalan');
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index('id_port_tier');
            $table->index('id_md_invoice');
            $table->index('id_parent_port_tier_item');
            $table->index(['id_port_tier', 'role', 'urutan']);
            $table->index('is_active');
        });

        // ── b08: Header transaksi EPDA ──────────────────────────────────
        Schema::create('b08_epda', function (Blueprint $table) {
            $table->string('id_epda')->primary();
            $table->string('no_epda')->unique();
            $table->date('tgl_epda');

            $table->string('id_md_port');
            $table->string('id_md_vessel');
            $table->string('id_port_tier')->nullable()
                ->comment('Snapshot tier yang terpilih otomatis saat EPDA dibuat');

            $table->decimal('grt_saat_hitung', 12, 2)->nullable();
            $table->decimal('loa_saat_hitung', 10, 2)->nullable();

            $table->json('variabel_input')->nullable()
                ->comment('Semua input variabel transaksi (cargo_mt, kurs, durasi_hari, jumlah_movement, dst) disimpan fleksibel, tidak perlu kolom tetap');

            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('vat_total', 18, 2)->default(0);
            $table->decimal('grand_total', 18, 2)->default(0);

            $table->string('status', 20)->default('draft')->comment('draft, final');
            $table->text('note')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('id_md_port');
            $table->index('id_md_vessel');
            $table->index('status');
        });

        // ── b09: Rincian/snapshot transaksi EPDA ─────────────────────────
        Schema::create('b09_epda_item', function (Blueprint $table) {
            $table->string('id_epda_item')->primary();

            $table->string('id_epda');
            $table->foreign('id_epda')
                ->references('id_epda')->on('b08_epda')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->string('id_port_tier_item')->nullable()
                ->comment('Referensi konfigurasi tier-item yang dipakai saat hitung (boleh null jika baris ditambah manual)');

            $table->string('id_parent_epda_item')->nullable()
                ->comment('Diisi jika baris ini adalah rincian komponen (a/b/c) dari baris induk lain di EPDA yang sama');

            $table->string('id_md_invoice')->nullable();
            $table->string('nama_item')->comment('Snapshot nama item (dari invoice_typ), aman walau master berubah nanti');
            $table->string('kategori')->nullable();
            $table->enum('role', ['utama', 'komponen'])->default('utama');

            $table->string('formula_template_kode')->nullable()->comment('Snapshot kode template, untuk tampilan');
            $table->text('expression_snapshot')->nullable();
            $table->json('params_snapshot')->nullable();

            $table->string('satuan', 10)->default('IDR');
            $table->boolean('is_ppn')->default(false);
            $table->decimal('nilai', 18, 2)->default(0);

            $table->boolean('is_manual_override')->default(false)
                ->comment('True jika nilai/parameter baris ini diubah manual saat membuat EPDA ini');
            $table->integer('urutan')->default(0);

            $table->timestamps();

            $table->index('id_epda');
            $table->index('id_parent_epda_item');
            $table->index(['id_epda', 'role', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b09_epda_item');
        Schema::dropIfExists('b08_epda');
        Schema::dropIfExists('a12_md_epda_port_tier_item');
        Schema::dropIfExists('a11_md_epda_port_tier');
        Schema::dropIfExists('a10_md_epda_formula_template');
    }
};
