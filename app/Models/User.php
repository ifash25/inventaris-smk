<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasDefaultTenant;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable implements FilamentUser, HasTenants, HasDefaultTenant
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'unit_id',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    // Mengizinkan masuk ke Filament Panel
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    // Mengembalikan daftar tenant/unit yang diizinkan untuk user ini
    public function getTenants(Panel $panel): array|Collection
    {
        // Pengurus Yayasan bisa mengakses seluruh unit
        if ($this->role === 'yayasan') {
            return Unit::all();
        }

        // Admin Unit hanya mendapatkan unit miliknya
        return $this->unit ? collect([$this->unit]) : collect();
    }

    // Pengecekan keamanan ketat per URL tenant
    public function canAccessTenant(Model $tenant): bool
    {
        if ($this->role === 'yayasan') {
            return true;
        }

        return (int) $this->unit_id === (int) $tenant->id;
    }

    // Menentukan unit default saat login
    public function getDefaultTenant(Panel $panel): ?Model
    {
        if ($this->role === 'yayasan') {
            return Unit::first();
        }

        return $this->unit;
    }
}
