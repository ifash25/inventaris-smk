<?php

namespace App\Filament\Resources\AssetMutations;

use App\Filament\Resources\AssetMutations\Pages\CreateAssetMutation;
use App\Filament\Resources\AssetMutations\Pages\EditAssetMutation;
use App\Filament\Resources\AssetMutations\Pages\ListAssetMutations;
use App\Models\AssetMutation;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class AssetMutationResource extends Resource
{
    protected static ?string $model = AssetMutation::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $navigationLabel = 'Mutasi Aset';

    protected static string | \UnitEnum | null $navigationGroup = 'Transaksi Aset';

    protected static ?string $modelLabel = 'Mutasi Aset';

    protected static ?string $pluralModelLabel = 'Mutasi Aset';

    protected static ?int $navigationSort = 3;

    protected static bool $isScopedToTenant = true;

    protected static ?string $tenantOwnershipRelationshipName = 'unit';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Mutasi')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang')
                            ->relationship('barang', 'nama_barang', modifyQueryUsing: fn ($query) => $query->where('unit_id', \Filament\Facades\Filament::getTenant()?->getKey()))
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('to_unit_id')
                            ->label('Unit Tujuan')
                            ->relationship('toUnit', 'nama_unit')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('from_lokasi_id')
                            ->label('Lokasi Asal')
                            ->relationship('fromLokasi', 'nama_lokasi')
                            ->searchable()
                            ->preload(),

                        Select::make('to_lokasi_id')
                            ->label('Lokasi Tujuan')
                            ->relationship('toLokasi', 'nama_lokasi')
                            ->searchable()
                            ->preload(),

                        TextInput::make('qty')
                            ->label('Jumlah Dipindahkan')
                            ->numeric()
                            ->default(1)
                            ->required(),

                        DatePicker::make('moved_at')
                            ->label('Tanggal Mutasi')
                            ->default(now())
                            ->required(),

                        TextInput::make('reason')
                            ->label('Alasan / Keperluan')
                            ->maxLength(255),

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
                TextColumn::make('moved_at')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('barang.nama_barang')
                    ->label('Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit.nama_unit')
                    ->label('Dari Unit')
                    ->sortable(),

                TextColumn::make('toUnit.nama_unit')
                    ->label('Ke Unit')
                    ->sortable(),

                TextColumn::make('fromLokasi.nama_lokasi')
                    ->label('Lokasi Asal')
                    ->placeholder('-'),

                TextColumn::make('toLokasi.nama_lokasi')
                    ->label('Lokasi Tujuan')
                    ->placeholder('-'),

                TextColumn::make('qty')
                    ->label('Qty')
                    ->sortable(),

                TextColumn::make('reason')
                    ->label('Alasan')
                    ->limit(30),
            ])
            ->defaultSort('moved_at', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssetMutations::route('/'),
            'create' => CreateAssetMutation::route('/create'),
            'edit' => EditAssetMutation::route('/{record}/edit'),
        ];
    }
}
