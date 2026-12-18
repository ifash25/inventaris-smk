<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetMutation extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'barang_id',
        'to_unit_id',
        'from_lokasi_id',
        'to_lokasi_id',
        'qty',
        'moved_at',
        'reason',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'moved_at' => 'date',
    ];

    protected static function booted(): void
    {
        static::created(function (self $mutation): void {
            $barang = $mutation->barang;
            if (! $barang) {
                return;
            }

            $updates = [];

            if ($mutation->to_unit_id && (int) $barang->unit_id !== (int) $mutation->to_unit_id) {
                $updates['unit_id'] = $mutation->to_unit_id;
            }

            if ($mutation->to_lokasi_id && (int) $barang->lokasi_id !== (int) $mutation->to_lokasi_id) {
                $updates['lokasi_id'] = $mutation->to_lokasi_id;
            }

            if ($updates !== []) {
                $barang->update($updates);
            }
        });
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function toUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'to_unit_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function fromLokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'from_lokasi_id');
    }

    public function toLokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'to_lokasi_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
