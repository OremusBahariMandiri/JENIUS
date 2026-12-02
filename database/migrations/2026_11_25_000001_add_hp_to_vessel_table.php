<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah field HP (Horsepower) ke tabel a05_md_vessel
     * Diperlukan untuk perhitungan Tugs Surcharge di EPDA
     */
    public function up(): void
    {
        Schema::table('a05_md_vessel', function (Blueprint $table) {
            $table->decimal('hp', 10, 2)->nullable()->after('loa')
                ->comment('Horsepower kapal, digunakan untuk perhitungan Tugs Surcharge di EPDA');
        });
    }

    public function down(): void
    {
        Schema::table('a05_md_vessel', function (Blueprint $table) {
            $table->dropColumn('hp');
        });
    }
};
