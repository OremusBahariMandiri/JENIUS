<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tarif Dasar pada master Item (a04_md_invoice) — dipakai sebagai nilai
 * sumber/default untuk variabel {tarif_dasar} di Formula Rumus EPDA. Saat
 * suatu item ditambahkan ke Tier (atau ditambah manual langsung di EPDA)
 * dan rumusnya butuh {tarif_dasar}, nilai ini otomatis dipakai sebagai
 * default — tetap bisa ditimpa manual per Tier/EPDA kalau perlu.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('a04_md_invoice', function (Blueprint $table) {
            $table->decimal('tarif_dasar', 18, 2)->nullable()->after('invoice_typ');
        });
    }

    public function down(): void
    {
        Schema::table('a04_md_invoice', function (Blueprint $table) {
            $table->dropColumn('tarif_dasar');
        });
    }
};
