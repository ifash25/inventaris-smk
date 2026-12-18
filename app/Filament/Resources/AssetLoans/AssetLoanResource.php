<?php

namespace App\Filament\Resources\AssetLoans;

use App\Filament\Resources\AssetLoans\Pages\CreateAssetLoan;
use App\Filament\Resources\AssetLoans\Pages\EditAssetLoan;
use App\Filament\Resources\AssetLoans\Pages\ListAssetLoans;
use App\Models\AssetLoan;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AssetLoanResource extends Resource
{
    protected static ?string $model = AssetLoan::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-right-end-on-rectangle';

    protected static ?string $navigationLabel = 'Peminjaman Aset';

    protected static string | \UnitEnum | null $navigationGroup = 'Transaksi Aset';

    protected static ?string $modelLabel = 'Peminjaman';

    protected static ?string $pluralModelLabel = 'Peminjaman Aset';

    protected static ?int $navigationSort = 4;

    protected static bool $isScopedToTenant = true;

    protected static ?string $tenantOwnershipRelationshipName = 'unit';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Peminjaman')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang')
                            ->relationship('barang', 'nama_barang', modifyQueryUsing: fn ($query) => $query->where('unit_id', \Filament\Facades\Filament::getTenant()?->getKey()))
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('qty')
                            ->label('Jumlah Dipinjam')
                            ->numeric()
                            ->default(1)
                            ->required(),

                        TextInput::make('borrower_name')
                            ->label('Nama Peminjam')
                            ->required()
                            ->maxLength(255),

                        Select::make('borrower_type')
                            ->label('Tipe Peminjam')
                            ->options([
                                'guru' => 'Guru',
                                'staf' => 'Staf',
                                'siswa' => 'Siswa',
                            ])
                            ->default('guru')
                            ->required(),

                        TextInput::make('borrower_contact')
                            ->label('Kontak / NIS / NIP')
                            ->maxLength(255),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'dipinjam' => 'Dipinjam',
                                'dikembalikan' => 'Dikembalikan',
                                'terlambat' => 'Terlambat',
                            ])
                            ->default('dipinjam')
                            ->required(),

                        DatePicker::make('loan_date')
                            ->label('Tanggal Pinjam')
                            ->default(now())
                            ->required(),

                        DatePicker::make('due_date')
                            ->label('Estimasi Kembali'),

                        DatePicker::make('return_date')
                            ->label('Tanggal Kembali'),

                        Select::make('condition_on_return')
                            ->label('Kondisi Saat Dikembalikan')
                            ->options([
                                'baik' => 'Baik',
                                'rusak_ringan' => 'Rusak Ringan',
                                'rusak_berat' => 'Rusak Berat',
                            ]),

                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('barang.nama_barang')
                    ->label('Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('borrower_name')
                    ->label('Peminjam')
                    ->searchable(),

                TextColumn::make('borrower_type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                TextColumn::make('qty')
                    ->label('Qty'),

                TextColumn::make('loan_date')
                    ->label('Tgl Pinjam')
                    ->date('d/m/Y')
                    ->sortable(),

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
            ])
            ->defaultSort('loan_date', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'dipinjam' => 'Dipinjam',
                        'dikembalikan' => 'Dikembalikan',
                        'terlambat' => 'Terlambat',
                    ]),
            ])
            ->recordActions([
                Action::make('kembalikan')
                    ->label('Kembalikan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->status !== 'dikembalikan')
                    ->form([
                        Select::make('condition_on_return')
                            ->label('Kondisi Saat Dikembalikan')
                            ->options([
                                'baik' => 'Baik',
                                'rusak_ringan' => 'Rusak Ringan',
                                'rusak_berat' => 'Rusak Berat',
                            ])
                            ->required(),
                        DatePicker::make('return_date')
                            ->label('Tanggal Kembali')
                            ->default(now())
                            ->required(),
                        Textarea::make('notes')
                            ->label('Catatan'),
                    ])
                    ->action(function ($record, array $data): void {
                        $record->update([
                            'status' => 'dikembalikan',
                            'return_date' => $data['return_date'],
                            'condition_on_return' => $data['condition_on_return'],
                            'notes' => $data['notes'] ?? $record->notes,
                        ]);

                        Notification::make()
                            ->title('Barang berhasil dikembalikan')
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssetLoans::route('/'),
            'create' => CreateAssetLoan::route('/create'),
            'edit' => EditAssetLoan::route('/{record}/edit'),
        ];
    }
}
