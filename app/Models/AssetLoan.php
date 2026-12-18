<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'barang_id',
        'borrower_name',
        'borrower_type',
        'borrower_contact',
        'qty',
        'loan_date',
        'due_date',
        'return_date',
        'status',
        'condition_on_return',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::created(function (self $loan): void {
            $barang = $loan->barang;
            if ($barang && $loan->status === 'dipinjam') {
                $barang->decrement('jumlah', min($loan->qty, $barang->jumlah));
            }
        });

        static::updated(function (self $loan): void {
            $barang = $loan->barang;
            if (! $barang) {
                return;
            }

            $wasReturned = $loan->getOriginal('status') === 'dikembalikan';
            $isReturned = $loan->status === 'dikembalikan';

            if (! $wasReturned && $isReturned) {
                $barang->increment('jumlah', $loan->qty);

                if ($loan->condition_on_return && $loan->condition_on_return !== $barang->kondisi) {
                    $barang->update(['kondisi' => $loan->condition_on_return]);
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
