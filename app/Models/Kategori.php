<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = ['unit_id', 'nama_kategori'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
