<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    public static function canView(): bool
    {
        return \Illuminate\Support\Facades\Auth::user()?->role !== 'yayasan';
    }

    protected function getStats(): array
    {
        // Hitung total unit barang yang rusak
        $totalBarangRusak = Barang::whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])->sum('jumlah');

        return [
            Stat::make('Total Jenis Barang', Barang::count() . ' Item')
                ->description('Jumlah variasi aset terdaftar')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),

            Stat::make('Total Unit Stok', Barang::sum('jumlah') . ' Unit')
                ->description('Jumlah unit alat fisik di ruangan')
                ->descriptionIcon('heroicon-m-circle-stack')
                ->color('success'),

            Stat::make('Barang Rusak', $totalBarangRusak . ' Unit')
                ->description('Rusak ringan & rusak berat')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($totalBarangRusak > 0 ? 'danger' : 'gray'),
        ];
    }
}
