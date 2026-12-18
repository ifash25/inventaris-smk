<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Barang extends Model
{
    use HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = [
    'unit_id',
    'kode_barang',
    'nama_barang',
    'kategori_id',
    'lokasi_id',
    'jumlah',
    'harga_beli',
    'tanggal_beli',
    'sumber_dana',
    'kondisi',
    'keterangan',
    'foto',
];

    // Relasi Barang ke Unit Sekolah (Wajib untuk Tenancy Filament)
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function mutations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AssetMutation::class);
    }

    public function loans(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AssetLoan::class);
    }

    public function maintenances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AssetMaintenance::class);
    }

    public function disposals(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AssetDisposal::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class);
    }
}
