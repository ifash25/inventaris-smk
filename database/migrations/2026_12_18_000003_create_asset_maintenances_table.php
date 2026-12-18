<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->string('title');
            $table->text('damage_description');
            $table->string('photo')->nullable();
            $table->string('reported_condition')->default('rusak_ringan'); // rusak_ringan/rusak_berat
            $table->string('status')->default('dilaporkan'); // dilaporkan/diperbaiki/selesai/rusak_berat
            $table->decimal('estimated_cost', 15, 2)->nullable();
            $table->decimal('actual_cost', 15, 2)->nullable();
            $table->string('vendor')->nullable();
            $table->date('reported_at');
            $table->date('started_at')->nullable();
            $table->date('completed_at')->nullable();
            $table->text('repair_notes')->nullable();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_maintenances');
    }
};
