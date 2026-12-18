<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetDisposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'barang_id',
        'qty',
        'disposal_method',
        'reason',
        'notes',
        'status',
        'proceeds',
        'requested_at',
        'approved_at',
        'requested_by',
        'approved_by',
        'approval_notes',
    ];

    protected $casts = [
        'requested_at' => 'date',
        'approved_at' => 'date',
    ];

    protected static function booted(): void
    {
        static::updated(function (self $disposal): void {
            if ($disposal->getOriginal('status') !== 'disetujui' && $disposal->status === 'disetujui') {
                $barang = $disposal->barang;
                if ($barang) {
                    $barang->decrement('jumlah', min($disposal->qty, $barang->jumlah));
                }
            }
        });
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
