<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use App\Models\Unit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class RekapYayasanOverview extends BaseWidget
{
    protected static ?int $sort = -1;

    // Tampilkan widget ini HANYA jika akun yang login ber-role 'yayasan'
    public static function canView(): bool
    {
        return Auth::user()?->role === 'yayasan';
    }

    protected function getStats(): array
    {
        // Mengabaikan global scope tenancy menggunakan withoutGlobalScopes()
        $totalAsetGlobal = Barang::withoutGlobalScopes()->sum('jumlah');

        // Akumulasi barang rusak (ringan + berat) dari SELURUH unit
        $totalRusakGlobal = Barang::withoutGlobalScopes()
            ->whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])
            ->sum('jumlah');

        $stats = [
            Stat::make('Total Unit Sekolah', Unit::count() . ' Unit')
                ->description('SD, SMP, SMK, RQ')
                ->color('info'),

            Stat::make('Total Aset Keseluruhan', $totalAsetGlobal . ' Unit Barang')
                ->description('Terdaftar di seluruh unit')
                ->color('success'),

            Stat::make('Barang Kondisi Rusak', $totalRusakGlobal . ' Unit')
                ->description('Aset rusak di seluruh unit')
                ->color('danger'),
        ];

        // Rekapitulasi stok masing-masing unit sekolah
        $units = Unit::all();
        foreach ($units as $unit) {
            $stokPerUnit = Barang::withoutGlobalScopes()
                ->where('unit_id', $unit->id)
                ->sum('jumlah');

            $stats[] = Stat::make("Aset {$unit->nama_unit}", "{$stokPerUnit} Item")
                ->description("Total fisik di {$unit->nama_unit}")
                ->color('warning');
        }

        return $stats;
    }
}
