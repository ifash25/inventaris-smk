<?php

namespace App\Filament\Resources\AssetMaintenances;

use App\Filament\Resources\AssetMaintenances\Pages\CreateAssetMaintenance;
use App\Filament\Resources\AssetMaintenances\Pages\EditAssetMaintenance;
use App\Filament\Resources\AssetMaintenances\Pages\ListAssetMaintenances;
use App\Models\AssetMaintenance;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AssetMaintenanceResource extends Resource
{
    protected static ?string $model = AssetMaintenance::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationLabel = 'Kerusakan & Maintenance';

    protected static string | \UnitEnum | null $navigationGroup = 'Transaksi Aset';

    protected static ?string $modelLabel = 'Maintenance';

    protected static ?string $pluralModelLabel = 'Kerusakan & Maintenance';

    protected static ?int $navigationSort = 5;

    protected static bool $isScopedToTenant = true;

    protected static ?string $tenantOwnershipRelationshipName = 'unit';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Laporan Kerusakan')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang')
                            ->relationship('barang', 'nama_barang', modifyQueryUsing: fn ($query) => $query->where('unit_id', \Filament\Facades\Filament::getTenant()?->getKey()))
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('title')
                            ->label('Judul Kerusakan')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('damage_description')
                            ->label('Deskripsi Kerusakan')
                            ->rows(3)
                            ->required(),

                        FileUpload::make('photo')
                            ->label('Foto Kerusakan')
                            ->image()
                            ->disk('public')
                            ->directory('maintenance-photos')
                            ->columnSpanFull(),

                        Select::make('reported_condition')
                            ->label('Kondisi Dilaporkan')
                            ->options([
                                'rusak_ringan' => 'Rusak Ringan',
                                'rusak_berat' => 'Rusak Berat',
                            ])
                            ->default('rusak_ringan')
                            ->required(),

                        DatePicker::make('reported_at')
                            ->label('Tanggal Lapor')
                            ->default(now())
                            ->required(),
                    ])->columns(2),

                Section::make('Status & Perbaikan')
                    ->schema([
                        Select::make('status')
                            ->label('Status Pengerjaan')
                            ->options([
                                'dilaporkan' => 'Dilaporkan',
                                'diperbaiki' => 'Sedang Diperbaiki',
                                'selesai' => 'Selesai',
                                'rusak_berat' => 'Rusak Berat',
                            ])
                            ->default('dilaporkan')
                            ->required(),

                        TextInput::make('vendor')
                            ->label('Vendor / Teknisi')
                            ->maxLength(255),

                        TextInput::make('estimated_cost')
                            ->label('Estimasi Biaya (Rp)')
                            ->numeric()
                            ->prefix('Rp'),

                        TextInput::make('actual_cost')
                            ->label('Biaya Aktual (Rp)')
                            ->numeric()
                            ->prefix('Rp'),

                        DatePicker::make('started_at')
                            ->label('Tanggal Mulai Perbaikan'),

                        DatePicker::make('completed_at')
                            ->label('Tanggal Selesai'),

                        Textarea::make('repair_notes')
                            ->label('Catatan Perbaikan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),

                TextColumn::make('barang.nama_barang')
                    ->label('Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->limit(40),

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
                    ->label('Vendor/Teknisi')
                    ->placeholder('-'),

                TextColumn::make('estimated_cost')
                    ->label('Estimasi')
                    ->money('IDR', locale: 'id'),

                TextColumn::make('actual_cost')
                    ->label('Aktual')
                    ->money('IDR', locale: 'id'),

                TextColumn::make('reported_at')
                    ->label('Tgl Lapor')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('reported_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'dilaporkan' => 'Dilaporkan',
                        'diperbaiki' => 'Sedang Diperbaiki',
                        'selesai' => 'Selesai',
                        'rusak_berat' => 'Rusak Berat',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssetMaintenances::route('/'),
            'create' => CreateAssetMaintenance::route('/create'),
            'edit' => EditAssetMaintenance::route('/{record}/edit'),
        ];
    }
}
