<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('c03_kasbon_cont_pajak', function (Blueprint $table) {
            $table->decimal('nominal_pajak_hpp', 20, 2)->default(0)->after('nominal_pajak');
        });
    }

    public function down(): void
    {
        Schema::table('c03_kasbon_cont_pajak', function (Blueprint $table) {
            $table->dropColumn('nominal_pajak_hpp');
        });
    }
};
