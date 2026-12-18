<?php

namespace App\Filament\Resources\Barangs\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaintenancesRelationManager extends RelationManager
{
    protected static string $relationship = 'maintenances';

    protected static ?string $title = 'Riwayat Kerusakan & Maintenance';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'dilaporkan' => 'gray',
                        'diperbaiki' => 'warning',
                        'selesai' => 'success',
                        'rusak_berat' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'dilaporkan' => 'Dilaporkan',
                        'diperbaiki' => 'Sedang Diperbaiki',
                        'selesai' => 'Selesai',
                        'rusak_berat' => 'Rusak Berat',
                        default => $state,
                    }),

                TextColumn::make('vendor')
                    ->label('Vendor')
                    ->placeholder('-'),

                TextColumn::make('actual_cost')
                    ->label('Biaya')
                    ->money('IDR', locale: 'id'),

                TextColumn::make('reported_at')
                    ->label('Tgl Lapor')
                    ->date('d/m/Y'),

                TextColumn::make('completed_at')
                    ->label('Tgl Selesai')
                    ->date('d/m/Y'),
            ])
            ->defaultSort('reported_at', 'desc')
            ->headerActions([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
