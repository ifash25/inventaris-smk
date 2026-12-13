<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            // Mengubah tipe kolom kondisi dari ENUM menjadi VARCHAR(255)
            $table->string('kondisi', 255)->default('baik')->change();
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('kondisi')->change();
        });
    }
};
