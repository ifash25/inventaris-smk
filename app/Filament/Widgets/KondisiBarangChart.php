<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class KondisiBarangChart extends ChartWidget
{
    protected ?string $heading = 'Persentase Kondisi Barang (Seluruh Unit)';

    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return Auth::user()?->role === 'yayasan';
    }

    protected function getData(): array
    {
        $baik = (int) Barang::withoutGlobalScopes()->where('kondisi', 'baik')->sum('jumlah');
        $rusakRingan = (int) Barang::withoutGlobalScopes()->where('kondisi', 'rusak_ringan')->sum('jumlah');
        $rusakBerat = (int) Barang::withoutGlobalScopes()->where('kondisi', 'rusak_berat')->sum('jumlah');

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah',
                    'data' => [$baik, $rusakRingan, $rusakBerat],
                    'backgroundColor' => ['#10b981', '#f59e0b', '#ef4444'],
                ],
            ],
            'labels' => ['Baik', 'Rusak Ringan', 'Rusak Berat'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
