<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->unsignedSmallInteger('umur_ekonomis')->nullable()->after('harga_beli');
            $table->decimal('nilai_residu', 15, 2)->nullable()->after('umur_ekonomis');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['umur_ekonomis', 'nilai_residu']);
        });
    }
};
