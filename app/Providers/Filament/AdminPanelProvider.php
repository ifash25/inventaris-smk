<?php

namespace App\Providers\Filament;

use App\Filament\Resources\Users\UserResource;
use App\Models\Unit;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            // Menampilkan Brand Name Dinamis: "Inventaris - [Nama Unit]" atau "Inventaris SEKOLAH"
            ->brandName(fn () => 'Inventaris ' . (Filament::getTenant()?->nama_unit ?? 'SEKOLAH'))
            ->tenant(Unit::class)
            ->navigationGroups([
                \Filament\Navigation\NavigationGroup::make('Master Data')->collapsed(),
                \Filament\Navigation\NavigationGroup::make('Transaksi Aset'),
                \Filament\Navigation\NavigationGroup::make('Laporan'),
                \Filament\Navigation\NavigationGroup::make('Administrasi')->collapsed(),
            ])
            // Menampilkan dropdown switcher unit HANYA untuk role yayasan
            ->tenantMenu(fn () => Auth::user()?->role === 'yayasan')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->resources([
                UserResource::class,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class, // Menjadikan Dashboard sebagai Halaman Utama
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
