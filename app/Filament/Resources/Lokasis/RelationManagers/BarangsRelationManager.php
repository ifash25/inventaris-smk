<?php

namespace App\Filament\Resources\Lokasis\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class BarangsRelationManager extends RelationManager
{
    protected static string $relationship = 'barangs';

    protected static ?string $title = 'Daftar Inventaris di Ruangan Ini';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_barang')
                    ->label('Kode Barang / Barcode')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('nama_barang')
                    ->label('Nama Barang')
                    ->required()
                    ->maxLength(255),

                Select::make('kategori_id')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama_kategori')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('jumlah')
                    ->label('Jumlah Stok')
                    ->numeric()
                    ->default(1)
                    ->required(),

                Select::make('kondisi')
                    ->label('Kondisi')
                    ->options([
                        'Bagus' => 'Bagus',
                        'Rusak Ringan' => 'Rusak Ringan',
                        'Rusak Berat' => 'Rusak Berat',
                    ])
                    ->default('Bagus')
                    ->required(),

                DatePicker::make('tanggal_beli')
                    ->label('Tanggal Pembelian / Pengadaan')
                    ->native(false)
                    ->displayFormat('d/m/Y'),

                Select::make('sumber_dana')
                    ->label('Sumber Dana')
                    ->options([
                        'BOS' => 'Dana BOS',
                        'BOPD' => 'Dana BOPD / Provinsi',
                        'Komite' => 'Dana Komite / Yayasan',
                        'Hibah' => 'Bantuan / Hibah / CSR',
                        'Lainnya' => 'Lainnya',
                    ])
                    ->searchable(),

                Textarea::make('spesifikasi')
                    ->label('Spesifikasi / Catatan')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama_barang')
            ->columns([
                TextColumn::make('kode_barang')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategori.nama_kategori')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jumlah')
                    ->label('Stok')
                    ->sortable(),

                TextColumn::make('sumber_dana')
                    ->label('Sumber Dana')
                    ->badge()
                    ->color('info')
                    ->placeholder('-'),

                TextColumn::make('kondisi')
                    ->label('Kondisi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Bagus' => 'success',
                        'Rusak Ringan' => 'warning',
                        'Rusak Berat' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Barang ke Ruangan Ini'),

                ExportAction::make()
                    ->label('Export Barang Ruangan Ini')
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withFilename('Inventaris-Ruangan-' . date('Y-m-d')),
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
