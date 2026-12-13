<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropUnique('barangs_kode_barang_unique');
            $table->unique(['unit_id', 'kode_barang']);
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropUnique(['unit_id', 'kode_barang']);
            $table->unique('kode_barang');
        });
    }
};
