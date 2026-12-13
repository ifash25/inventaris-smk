<?php

namespace App\Models;

use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model implements HasName
{
    use HasFactory;

    protected $fillable = [
        'kode_unit',
        'nama_unit',
    ];

    // Method wajib agar Filament bisa membaca nama unit sekolah
    public function getFilamentName(): string
    {
        return $this->nama_unit ?? $this->kode_unit ?? 'Unit';
    }

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
