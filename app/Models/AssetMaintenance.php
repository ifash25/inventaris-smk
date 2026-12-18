<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetMaintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'barang_id',
        'title',
        'damage_description',
        'photo',
        'reported_condition',
        'status',
        'estimated_cost',
        'actual_cost',
        'vendor',
        'reported_at',
        'started_at',
        'completed_at',
        'repair_notes',
        'reported_by',
    ];

    protected $casts = [
        'reported_at' => 'date',
        'started_at' => 'date',
        'completed_at' => 'date',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
