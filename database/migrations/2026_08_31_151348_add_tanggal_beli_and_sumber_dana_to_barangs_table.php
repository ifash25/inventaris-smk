<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('barangs', function (Blueprint $table) {
        $table->date('tanggal_beli')->nullable()->after('kondisi');
        $table->string('sumber_dana')->nullable()->after('tanggal_beli'); // Contoh: BOS, Komite, Bantuan Provinsi
    });
}

public function down(): void
{
    Schema::table('barangs', function (Blueprint $table) {
        $table->dropColumn(['tanggal_beli', 'sumber_dana']);
    });
}
};
