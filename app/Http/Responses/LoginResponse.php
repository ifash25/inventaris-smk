<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\Contracts\LoginResponse as Responsable;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse implements Responsable
{
    public function toResponse($request): RedirectResponse | Redirector
    {
        // Jangan pakai intended(): URL lama dari sesi sebelumnya (mis. tenant lain)
        // bisa menyebabkan 404 saat user unit lain login.
        return redirect()->to(Filament::getUrl());
    }
}
