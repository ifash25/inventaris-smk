<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_disposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->unsignedInteger('qty')->default(1);
            $table->string('disposal_method'); // dijual_lelang/dihibahkan/dimusnahkan
            $table->string('reason')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('diajukan'); // diajukan/disetujui/ditolak/selesai
            $table->decimal('proceeds', 15, 2)->nullable(); // hasil penjualan/lelang
            $table->date('requested_at');
            $table->date('approved_at')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('approval_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_disposals');
    }
};
