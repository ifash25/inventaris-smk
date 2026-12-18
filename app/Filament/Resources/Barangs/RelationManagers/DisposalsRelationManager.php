<?php

namespace App\Filament\Resources\Barangs\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DisposalsRelationManager extends RelationManager
{
    protected static string $relationship = 'disposals';

    protected static ?string $title = 'Riwayat Penghapusan (Disposal)';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('disposal_method')
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'dijual_lelang' => 'Dijual / Lelang',
                        'dihibahkan' => 'Dihibahkan',
                        'dimusnahkan' => 'Dimusnahkan',
                        default => $state,
                    }),

                TextColumn::make('qty')
                    ->label('Qty'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'diajukan' => 'warning',
                        'disetujui' => 'success',
                        'ditolak' => 'danger',
                        'selesai' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                TextColumn::make('requested_at')
                    ->label('Tgl Ajuan')
                    ->date('d/m/Y'),

                TextColumn::make('approved_at')
                    ->label('Tgl Setuju')
                    ->date('d/m/Y')
                    ->placeholder('-'),

                TextColumn::make('proceeds')
                    ->label('Hasil')
                    ->money('IDR', locale: 'id')
                    ->placeholder('-'),
            ])
            ->defaultSort('requested_at', 'desc')
            ->headerActions([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
