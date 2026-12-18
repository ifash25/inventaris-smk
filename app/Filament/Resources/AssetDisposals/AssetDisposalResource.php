<?php

namespace App\Filament\Resources\AssetDisposals;

use App\Filament\Resources\AssetDisposals\Pages\CreateAssetDisposal;
use App\Filament\Resources\AssetDisposals\Pages\EditAssetDisposal;
use App\Filament\Resources\AssetDisposals\Pages\ListAssetDisposals;
use App\Models\AssetDisposal;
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
use Illuminate\Support\Facades\Auth;

class AssetDisposalResource extends Resource
{
    protected static ?string $model = AssetDisposal::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-trash';

    protected static ?string $navigationLabel = 'Penghapusan Aset';

    protected static string | \UnitEnum | null $navigationGroup = 'Transaksi Aset';

    protected static ?string $modelLabel = 'Penghapusan Aset';

    protected static ?string $pluralModelLabel = 'Penghapusan Aset';

    protected static ?int $navigationSort = 6;

    protected static bool $isScopedToTenant = true;

    protected static ?string $tenantOwnershipRelationshipName = 'unit';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pengajuan Penghapusan')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang')
                            ->relationship('barang', 'nama_barang', modifyQueryUsing: fn ($query) => $query->where('unit_id', \Filament\Facades\Filament::getTenant()?->getKey()))
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('qty')
                            ->label('Jumlah Dihapus')
                            ->numeric()
                            ->default(1)
                            ->required(),

                        Select::make('disposal_method')
                            ->label('Metode Penghapusan')
                            ->options([
                                'dijual_lelang' => 'Dijual / Lelang',
                                'dihibahkan' => 'Dihibahkan',
                                'dimusnahkan' => 'Dimusnahkan',
                            ])
                            ->required(),

                        TextInput::make('reason')
                            ->label('Alasan Penghapusan')
                            ->maxLength(255),

                        DatePicker::make('requested_at')
                            ->label('Tanggal Pengajuan')
                            ->default(now())
                            ->required(),

                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Persetujuan Yayasan')
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'diajukan' => 'Diajukan',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'selesai' => 'Selesai',
                            ])
                            ->default('diajukan')
                            ->disabled(fn () => Auth::user()?->role !== 'yayasan')
                            ->dehydrated(true)
                            ->required(),

                        DatePicker::make('approved_at')
                            ->label('Tanggal Persetujuan')
                            ->disabled(fn () => Auth::user()?->role !== 'yayasan')
                            ->dehydrated(true),

                        TextInput::make('proceeds')
                            ->label('Hasil Penjualan / Lelang (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled(fn () => Auth::user()?->role !== 'yayasan')
                            ->dehydrated(true),

                        Textarea::make('approval_notes')
                            ->label('Catatan Persetujuan')
                            ->rows(3)
                            ->disabled(fn () => Auth::user()?->role !== 'yayasan')
                            ->dehydrated(true),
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

                TextColumn::make('qty')
                    ->label('Qty'),

                TextColumn::make('disposal_method')
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'dijual_lelang' => 'Dijual / Lelang',
                        'dihibahkan' => 'Dihibahkan',
                        'dimusnahkan' => 'Dimusnahkan',
                        default => $state,
                    }),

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
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('approved_at')
                    ->label('Tgl Setuju')
                    ->date('d/m/Y'),

                TextColumn::make('proceeds')
                    ->label('Hasil')
                    ->money('IDR', locale: 'id'),
            ])
            ->defaultSort('requested_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'diajukan' => 'Diajukan',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'selesai' => 'Selesai',
                    ]),
            ])
            ->recordActions([
                Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => Auth::user()?->role === 'yayasan' && $record->status === 'diajukan')
                    ->requiresConfirmation()
                    ->action(function ($record): void {
                        $record->update([
                            'status' => 'disetujui',
                            'approved_at' => now(),
                            'approved_by' => Auth::id(),
                        ]);

                        Notification::make()
                            ->title('Pengajuan penghapusan disetujui')
                            ->success()
                            ->send();
                    }),

                Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => Auth::user()?->role === 'yayasan' && $record->status === 'diajukan')
                    ->form([
                        Textarea::make('approval_notes')
                            ->label('Alasan Penolakan')
                            ->required(),
                    ])
                    ->action(function ($record, array $data): void {
                        $record->update([
                            'status' => 'ditolak',
                            'approved_at' => now(),
                            'approved_by' => Auth::id(),
                            'approval_notes' => $data['approval_notes'],
                        ]);

                        Notification::make()
                            ->title('Pengajuan penghapusan ditolak')
                            ->danger()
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
            'index' => ListAssetDisposals::route('/'),
            'create' => CreateAssetDisposal::route('/create'),
            'edit' => EditAssetDisposal::route('/{record}/edit'),
        ];
    }
}
