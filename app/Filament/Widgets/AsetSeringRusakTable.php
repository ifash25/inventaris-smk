<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Facades\Auth;

class AsetSeringRusakTable extends TableWidget
{
    protected static ?string $heading = 'Aset Paling Sering Rusak / Diperbaiki';

    protected static ?int $sort = 4;

    public static function canView(): bool
    {
        return Auth::user()?->role === 'yayasan';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Barang::query()
                    ->withCount('maintenances')
                    ->has('maintenances')
                    ->orderByDesc('maintenances_count')
            )
            ->columns([
                TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable(),

                TextColumn::make('unit.nama_unit')
                    ->label('Unit'),

                TextColumn::make('maintenances_count')
                    ->label('Jumlah Laporan Kerusakan')
                    ->badge()
                    ->color('danger')
                    ->sortable(),
            ])
            ->defaultSort('maintenances_count', 'desc')
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5);
    }
}
