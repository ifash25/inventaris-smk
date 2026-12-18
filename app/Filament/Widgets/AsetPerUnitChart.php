<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use App\Models\Unit;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class AsetPerUnitChart extends ChartWidget
{
    protected ?string $heading = 'Perbandingan Jumlah Aset per Unit';

    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return Auth::user()?->role === 'yayasan';
    }

    protected function getData(): array
    {
        $units = Unit::all();

        $labels = [];
        $data = [];

        foreach ($units as $unit) {
            $labels[] = $unit->kode_unit ?? $unit->nama_unit;
            $data[] = (int) Barang::withoutGlobalScopes()
                ->where('unit_id', $unit->id)
                ->sum('jumlah');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Aset',
                    'data' => $data,
                    'backgroundColor' => '#f59e0b',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
