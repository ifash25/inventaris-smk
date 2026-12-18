<?php

namespace App\Filament\Resources\Barangs\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MutationsRelationManager extends RelationManager
{
    protected static string $relationship = 'mutations';

    protected static ?string $title = 'Riwayat Mutasi / Perpindahan';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('moved_at')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('unit.nama_unit')
                    ->label('Dari Unit'),

                TextColumn::make('toUnit.nama_unit')
                    ->label('Ke Unit'),

                TextColumn::make('fromLokasi.nama_lokasi')
                    ->label('Lokasi Asal')
                    ->placeholder('-'),

                TextColumn::make('toLokasi.nama_lokasi')
                    ->label('Lokasi Tujuan')
                    ->placeholder('-'),

                TextColumn::make('qty')
                    ->label('Qty'),

                TextColumn::make('reason')
                    ->label('Alasan')
                    ->placeholder('-'),
            ])
            ->defaultSort('moved_at', 'desc')
            ->headerActions([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
