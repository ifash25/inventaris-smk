<?php

namespace App\Http\Responses;

use Filament\Facades\Filament;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as Responsable;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse implements Responsable
{
    public function toResponse($request): RedirectResponse | Redirector
    {
        $user = Filament::auth()->user();
        $tenant = Filament::getUserNumberFromTenant($user?->unit ?? \App\Models\Unit::first());

        // Pengurus Yayasan masuk ke Unit 1, Admin Unit otomatis ke Unit miliknya
        if ($user?->role === 'admin_unit' && $user?->unit_id) {
            return redirect()->to("/admin/{$user->unit_id}");
        }

        return redirect()->to('/admin/1');
    }
}
