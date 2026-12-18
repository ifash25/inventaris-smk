<?php

namespace App\Filament\Resources\Barangs\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LoansRelationManager extends RelationManager
{
    protected static string $relationship = 'loans';

    protected static ?string $title = 'Riwayat Peminjaman';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('borrower_name')
                    ->label('Peminjam'),

                TextColumn::make('borrower_type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                TextColumn::make('qty')
                    ->label('Qty'),

                TextColumn::make('loan_date')
                    ->label('Tgl Pinjam')
                    ->date('d/m/Y'),

                TextColumn::make('due_date')
                    ->label('Estimasi Kembali')
                    ->date('d/m/Y'),

                TextColumn::make('return_date')
                    ->label('Tgl Kembali')
                    ->date('d/m/Y'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'dipinjam' => 'warning',
                        'dikembalikan' => 'success',
                        'terlambat' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('condition_on_return')
                    ->label('Kondisi Kembali')
                    ->badge()
                    ->placeholder('-'),
            ])
            ->defaultSort('loan_date', 'desc')
            ->headerActions([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
