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
    Schema::create('units', function (Blueprint $table) {
        $table->id();
        $table->string('kode_unit')->unique(); // Contoh: SD, SMP, SMK, RQ
        $table->string('nama_unit');           // Contoh: SD Al-Irsyad, SMK Informatika
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
