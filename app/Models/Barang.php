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
    'umur_ekonomis',
    'nilai_residu',
    'tanggal_beli',
    'sumber_dana',
    'kondisi',
    'keterangan',
    'foto',
];

    protected $casts = [
        'tanggal_beli' => 'date',
        'harga_beli' => 'decimal:2',
        'nilai_residu' => 'decimal:2',
    ];

    /**
     * Nilai buku saat ini dengan metode garis lurus (straight-line).
     * Mengembalikan null jika harga_beli atau tanggal_beli tidak diisi.
     */
    public function getNilaiBukuAttribute(): ?float
    {
        if ($this->harga_beli === null || $this->tanggal_beli === null) {
            return null;
        }

        $harga = (float) $this->harga_beli;
        $residu = (float) ($this->nilai_residu ?? 0);
        $umur = (int) ($this->umur_ekonomis ?? 0);

        if ($umur <= 0) {
            return $harga;
        }

        $umurBerjalan = $this->tanggal_beli->diffInYears(now(), false);

        if ($umurBerjalan <= 0) {
            return $harga;
        }

        $penyusutanPerTahun = ($harga - $residu) / $umur;
        $nilaiBuku = $harga - ($penyusutanPerTahun * $umurBerjalan);

        return max($nilaiBuku, $residu);
    }

    /**
     * Total penyusutan yang sudah terjadi (harga_beli - nilai_buku).
     */
    public function getPenyusutanAttribute(): ?float
    {
        if ($this->nilai_buku === null) {
            return null;
        }

        return (float) $this->harga_beli - $this->nilai_buku;
    }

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
