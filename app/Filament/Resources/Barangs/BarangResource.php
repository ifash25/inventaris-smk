<?php

namespace App\Filament\Resources\Barangs;

use App\Filament\Resources\Barangs\Pages;
use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Columns\Column;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BarangResource extends Resource
{
    protected static ?string $model = Barang::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Data Barang & Aset';

    protected static string | \UnitEnum | null $navigationGroup = 'Master Data';

    protected static ?string $modelLabel = 'Barang';

    protected static ?string $pluralModelLabel = 'Data Barang & Aset';

    protected static bool $isScopedToTenant = true;

    protected static ?string $tenantOwnershipRelationshipName = 'unit';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Informasi Utama')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('kode_barang')
                            ->label('Kode Barang / Aset')
                            ->required()
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: fn ($rule) => $rule->where(
                                    'unit_id',
                                    \Filament\Facades\Filament::getTenant()?->getKey()
                                )
                            )
                            ->placeholder('Contoh: INV-SMP-001')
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

                        Select::make('lokasi_id')
                            ->label('Lokasi / Ruangan')
                            ->relationship('lokasi', 'nama_lokasi')
                            ->searchable()
                            ->preload()
                            ->required(),

                        FileUpload::make('foto')
                            ->label('Foto Barang (Opsional)')
                            ->image()
                            ->disk('public')
                            ->directory('barang-fotos')
                            ->columnSpanFull(),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Detail Pengadaan')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('jumlah')
                            ->label('Jumlah / Stok')
                            ->numeric()
                            ->default(1)
                            ->required(),

                        TextInput::make('harga_beli')
                            ->label('Harga Beli / Satuan (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->placeholder('Contoh: 2000000'),

                        TextInput::make('umur_ekonomis')
                            ->label('Umur Ekonomis (tahun)')
                            ->numeric()
                            ->placeholder('Contoh: 5'),

                        TextInput::make('nilai_residu')
                            ->label('Nilai Residu / Sisa (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->placeholder('Opsional'),

                        DatePicker::make('tanggal_beli')
                            ->label('Tanggal Pembelian')
                            ->displayFormat('d/m/Y'),

                        Select::make('sumber_dana')
                            ->label('Sumber Dana')
                            ->options([
                                'BOS Pusat' => 'BOS Pusat',
                                'BOS Kota' => 'BOS Kota',
                                'BOS Provinsi' => 'BOS Provinsi',
                                'Yayasan' => 'Yayasan',
                                'Lainnya / Hibah' => 'Lainnya / Hibah',
                            ])
                            ->placeholder('Pilih Sumber Dana'),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Kondisi & Catatan')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('kondisi')
                            ->label('Kondisi Barang')
                            ->options([
                                'baik' => 'Baik',
                                'rusak_ringan' => 'Rusak Ringan',
                                'rusak_berat' => 'Rusak Berat',
                            ])
                            ->default('baik')
                            ->required(),

                        Textarea::make('keterangan')
                            ->label('Keterangan / Catatan')
                            ->rows(3),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),

                TextColumn::make('kode_barang')
                    ->label('Kode Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategori.nama_kategori')
                    ->label('Kategori')
                    ->sortable(),

                TextColumn::make('lokasi.nama_lokasi')
                    ->label('Lokasi')
                    ->sortable(),

                TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->sortable(),

                TextColumn::make('harga_beli')
                    ->label('Harga Beli')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('nilai_buku')
                    ->label('Nilai Buku')
                    ->money('IDR', locale: 'id')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('penyusutan')
                    ->label('Penyusutan')
                    ->money('IDR', locale: 'id')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('tanggal_beli')
                    ->label('Tgl Beli')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('sumber_dana')
                    ->label('Sumber Dana')
                    ->badge()
                    ->color('info'),

                TextColumn::make('kondisi')
                    ->label('Kondisi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'baik' => 'success',
                        'rusak_ringan' => 'warning',
                        'rusak_berat' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'baik' => 'Baik',
                        'rusak_ringan' => 'Rusak Ringan',
                        'rusak_berat' => 'Rusak Berat',
                        default => $state,
                    }),
            ])
            ->filters([
                SelectFilter::make('kategori_id')
                    ->label('Filter Kategori')
                    ->relationship('kategori', 'nama_kategori'),

                SelectFilter::make('lokasi_id')
                    ->label('Filter Lokasi')
                    ->relationship('lokasi', 'nama_lokasi'),

                SelectFilter::make('sumber_dana')
                    ->label('Filter Sumber Dana')
                    ->options([
                        'BOS Pusat' => 'BOS Pusat',
                        'BOS Kota' => 'BOS Kota',
                        'BOS Provinsi' => 'BOS Provinsi',
                        'Yayasan' => 'Yayasan',
                        'Lainnya / Hibah' => 'Lainnya / Hibah',
                    ]),

                SelectFilter::make('kondisi')
                    ->label('Filter Kondisi')
                    ->options([
                        'baik' => 'Baik',
                        'rusak_ringan' => 'Rusak Ringan',
                        'rusak_berat' => 'Rusak Berat',
                    ]),
            ])
            ->headerActions([
                ExportAction::make('exportExcel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->exports([
                        ExcelExport::make()
                            ->withFilename('Laporan_Aset_' . date('Y-m-d'))
                            ->withColumns([
                                Column::make('kode_barang')->heading('Kode Barang'),
                                Column::make('nama_barang')->heading('Nama Barang'),
                                Column::make('kategori.nama_kategori')->heading('Kategori'),
                                Column::make('lokasi.nama_lokasi')->heading('Lokasi'),
                                Column::make('jumlah')->heading('Jumlah'),
                                Column::make('harga_beli')->heading('Harga Beli (Rp)'),
                                Column::make('tanggal_beli')->heading('Tanggal Beli'),
                                Column::make('sumber_dana')->heading('Sumber Dana'),
                                Column::make('kondisi')->heading('Kondisi'),
                            ]),
                    ]),

                Action::make('exportPdf')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-printer')
                    ->color('danger')
                    ->action(function ($livewire) {
                        $barangs = $livewire->getFilteredTableQuery()->get();
                        $unit = \Filament\Facades\Filament::getTenant();

                        $pdf = Pdf::loadView('reports.barang-pdf', [
                            'barangs' => $barangs,
                            'unit' => $unit,
                            'tanggal' => now()->translatedFormat('d F Y'),
                        ]);

                        return response()->streamDownload(
                            fn () => print($pdf->output()),
                            'Laporan_Aset_' . date('Y-m-d') . '.pdf'
                        );
                    }),
            ])
            ->actions([
                Action::make('printQr')
                    ->label('Cetak QR')
                    ->icon('heroicon-o-qr-code')
                    ->color('warning')
                    ->modalHeading(fn ($record) => "QR Code: {$record->nama_barang}")
                    ->modalContent(function ($record) {
                        $qrCode = QrCode::size(200)
                            ->margin(2)
                            ->generate($record->kode_barang);

                        $unitNama = $record->unit->nama_unit ?? 'Inventaris Sekolah';

                        return new HtmlString("
                            <div class='flex flex-col items-center justify-center p-4 space-y-4 text-center'>
                                <style>
    @media print {
        body * { visibility: hidden; }
        #qr-label-area, #qr-label-area * { visibility: visible; }
        #qr-label-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: 1px solid #ccc !important;
            border-radius: 8px;
            padding: 20px !important;
            margin: 0 !important;
            background: white !important;
            color: black !important;
        }
        .no-print { display: none !important; }
        @page { margin: 10mm; }
    }
</style>
<div id='qr-label-area' class='p-6 border-2 border-dashed border-gray-300 rounded-xl bg-white inline-block text-black shadow-sm'>
                                    <h3 class='font-bold text-lg text-black mb-1'>{$record->nama_barang}</h3>
                                    <p class='text-xs text-gray-600 mb-3'>{$record->kode_barang}</p>
                                    <div class='flex justify-center mb-2'>
                                        {$qrCode}
                                    </div>
                                    <span class='text-xs font-semibold text-gray-800 block uppercase'>
                                        {$unitNama}
                                    </span>
                                </div>
                                <button onclick='window.print()' class='no-print px-6 py-2 bg-amber-500 text-white font-bold rounded hover:bg-amber-600 transition'>
                                    🖨️ Cetak Label Sekarang
                                </button>
                            </div>
                        ");
                    })
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\Barangs\RelationManagers\MutationsRelationManager::class,
            \App\Filament\Resources\Barangs\RelationManagers\LoansRelationManager::class,
            \App\Filament\Resources\Barangs\RelationManagers\MaintenancesRelationManager::class,
            \App\Filament\Resources\Barangs\RelationManagers\DisposalsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBarangs::route('/'),
            'create' => Pages\CreateBarang::route('/create'),
            'edit' => Pages\EditBarang::route('/{record}/edit'),
        ];
    }
}
