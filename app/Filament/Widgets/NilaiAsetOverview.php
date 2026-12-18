<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class NilaiAsetOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return Auth::user()?->role === 'yayasan';
    }

    protected function getStats(): array
    {
        $barangs = Barang::withoutGlobalScopes()->get();

        $totalHarga = $barangs->sum(fn ($b) => (float) $b->harga_beli * (int) $b->jumlah);

        $totalNilaiBuku = $barangs->sum(function ($b) {
            if ($b->nilai_buku === null) {
                return (float) $b->harga_beli * (int) $b->jumlah;
            }

            return $b->nilai_buku * (int) $b->jumlah;
        });

        $totalPenyusutan = max($totalHarga - $totalNilaiBuku, 0);

        return [
            Stat::make('Total Nilai Perolehan', 'Rp ' . number_format($totalHarga, 0, ',', '.'))
                ->description('Harga beli seluruh aset')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),

            Stat::make('Total Nilai Buku', 'Rp ' . number_format($totalNilaiBuku, 0, ',', '.'))
                ->description('Setelah penyusutan')
                ->descriptionIcon('heroicon-m-calculator')
                ->color('success'),

            Stat::make('Total Penyusutan', 'Rp ' . number_format($totalPenyusutan, 0, ',', '.'))
                ->description('Akumulasi penyusutan')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('warning'),
        ];
    }
}
