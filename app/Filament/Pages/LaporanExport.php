<?php

namespace App\Filament\Pages;

use App\Exports\InventarisExport;
use App\Models\Barang;
use App\Models\Lokasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LaporanExport extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationLabel = 'Laporan & Export';

    protected static string | \UnitEnum | null $navigationGroup = 'Laporan';

    protected static ?string $title = 'Laporan & Export Dokumen';

    protected static ?int $navigationSort = 8;

    public $lokasi_id = null;

    public array $barang_ids = [];

    public string $penyerah = '';

    public string $jabatanPenyerah = '';

    public string $penerima = '';

    public string $jabatanPenerima = '';

    public string $keperluan = 'Mutasi / Peminjaman Aset';

    public $tahun = null;

    public function mount(): void
    {
        $this->tahun = (string) now()->year;
    }

    protected function tenantUnit()
    {
        return Filament::getTenant();
    }

    public function getLokasiOptionsProperty(): array
    {
        return Lokasi::query()
            ->where('unit_id', $this->tenantUnit()?->id)
            ->pluck('nama_lokasi', 'id')
            ->toArray();
    }

    public function getBarangOptionsProperty(): array
    {
        return Barang::query()
            ->where('unit_id', $this->tenantUnit()?->id)
            ->orderBy('nama_barang')
            ->get()
            ->mapWithKeys(fn ($b) => [$b->id => $b->kode_barang . ' - ' . $b->nama_barang])
            ->toArray();
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kartu Inventaris Ruangan (KIR)')
                    ->description('Cetak kartu inventaris per ruangan untuk ditempel di dinding.')
                    ->schema([
                        Select::make('lokasi_id')
                            ->label('Filter Ruangan (opsional)')
                            ->options(fn () => $this->getLokasiOptionsProperty())
                            ->placeholder('Semua Ruangan')
                            ->searchable()
                            ->native(false)
                            ->live(),
                    ])
                    ->footerActions([
                        Action::make('downloadKir')
                            ->label('Download KIR (PDF)')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->color('primary')
                            ->action(fn () => $this->downloadKir()),

                        Action::make('exportExcel')
                            ->label('Export Excel')
                            ->icon('heroicon-o-document-arrow-down')
                            ->color('success')
                            ->action(fn () => $this->exportExcel()),

                        Action::make('exportCsv')
                            ->label('Export CSV')
                            ->icon('heroicon-o-table-cells')
                            ->color('gray')
                            ->action(fn () => $this->exportCsv()),
                    ]),

                Section::make('Berita Acara Serah Terima (BAST)')
                    ->description('Buat berita acara serah terima aset antar pihak.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('penyerah')
                                    ->label('Penyerah')
                                    ->placeholder('Nama penyerah')
                                    ->live(),

                                TextInput::make('jabatanPenyerah')
                                    ->label('Jabatan Penyerah')
                                    ->placeholder('Contoh: Kepala Sarpras')
                                    ->live(),

                                TextInput::make('penerima')
                                    ->label('Penerima')
                                    ->placeholder('Nama penerima')
                                    ->live(),

                                TextInput::make('jabatanPenerima')
                                    ->label('Jabatan Penerima')
                                    ->placeholder('Contoh: Kepala Lab')
                                    ->live(),

                                TextInput::make('keperluan')
                                    ->label('Keperluan')
                                    ->columnSpanFull()
                                    ->live(),
                            ]),

                        Select::make('barang_ids')
                            ->label('Pilih Barang')
                            ->helperText('Pilih satu atau beberapa barang yang diserahterimakan.')
                            ->multiple()
                            ->options(fn () => $this->getBarangOptionsProperty())
                            ->searchable()
                            ->preload()
                            ->live(),
                    ])
                    ->footerActions([
                        Action::make('downloadBast')
                            ->label('Download BAST (PDF)')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->color('success')
                            ->action(fn () => $this->downloadBast()),
                    ]),

                Section::make('Laporan Audit Tahunan')
                    ->description('Ringkasan audit seluruh aset, mutasi, peminjaman, maintenance, dan penghapusan dalam satu tahun.')
                    ->schema([
                        TextInput::make('tahun')
                            ->label('Tahun')
                            ->numeric()
                            ->live(),
                    ])
                    ->footerActions([
                        Action::make('downloadAudit')
                            ->label('Download Laporan Audit (PDF)')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->color('warning')
                            ->action(fn () => $this->downloadAudit()),
                    ]),
            ]);
    }

    public function downloadKir()
    {
        $unit = $this->tenantUnit();
        $lokasi = $this->lokasi_id ? Lokasi::find($this->lokasi_id) : null;

        $barangs = Barang::query()
            ->where('unit_id', $unit?->id)
            ->when($lokasi, fn ($q) => $q->where('lokasi_id', $lokasi->id))
            ->with(['kategori', 'lokasi'])
            ->orderBy('kode_barang')
            ->get();

        $pdf = Pdf::loadView('Reports.kir-pdf', [
            'barangs' => $barangs,
            'unit' => $unit,
            'lokasi' => $lokasi,
            'tanggal' => now()->translatedFormat('d F Y'),
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'KIR_' . ($unit?->kode_unit ?? 'unit') . '_' . date('Y-m-d') . '.pdf'
        );
    }

    protected function inventarisQuery()
    {
        $unit = $this->tenantUnit();
        $lokasi = $this->lokasi_id ? Lokasi::find($this->lokasi_id) : null;

        return Barang::query()
            ->where('unit_id', $unit?->id)
            ->when($lokasi, fn ($q) => $q->where('lokasi_id', $lokasi->id))
            ->with(['kategori', 'lokasi'])
            ->orderBy('kode_barang');
    }

    public function exportExcel()
    {
        $unit = $this->tenantUnit();
        $barangs = $this->inventarisQuery()->get();

        return Excel::download(
            new InventarisExport($barangs, 'Inventaris ' . ($unit?->kode_unit ?? 'Unit')),
            'Inventaris_' . ($unit?->kode_unit ?? 'unit') . '_' . date('Y-m-d') . '.xlsx',
            ExcelWriter::XLSX
        );
    }

    public function exportCsv()
    {
        $unit = $this->tenantUnit();
        $barangs = $this->inventarisQuery()->get();

        return Excel::download(
            new InventarisExport($barangs),
            'Inventaris_' . ($unit?->kode_unit ?? 'unit') . '_' . date('Y-m-d') . '.csv',
            ExcelWriter::CSV
        );
    }

    public function downloadBast()
    {
        $unit = $this->tenantUnit();

        $barangs = Barang::query()
            ->where('unit_id', $unit?->id)
            ->whereIn('id', $this->barang_ids ?: [])
            ->with(['kategori', 'lokasi'])
            ->get();

        if ($barangs->isEmpty()) {
            Notification::make()
                ->title('Pilih minimal satu barang untuk BAST')
                ->warning()
                ->send();

            return null;
        }

        $pdf = Pdf::loadView('Reports.bast-pdf', [
            'barangs' => $barangs,
            'unit' => $unit,
            'lokasi' => null,
            'tanggal' => now()->translatedFormat('d F Y'),
            'hari' => now()->translatedFormat('l'),
            'penyerah' => $this->penyerah,
            'jabatanPenyerah' => $this->jabatanPenyerah,
            'penerima' => $this->penerima,
            'jabatanPenerima' => $this->jabatanPenerima,
            'keperluan' => $this->keperluan,
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'BAST_' . ($unit?->kode_unit ?? 'unit') . '_' . date('Y-m-d') . '.pdf'
        );
    }

    public function downloadAudit()
    {
        $unit = $this->tenantUnit();
        $tahun = (int) ($this->tahun ?: now()->year);

        $barangs = Barang::query()
            ->where('unit_id', $unit?->id)
            ->with(['kategori', 'lokasi', 'mutations', 'loans', 'maintenances', 'disposals'])
            ->orderBy('kode_barang')
            ->get();

        $pdf = Pdf::loadView('Reports.audit-tahunan-pdf', [
            'barangs' => $barangs,
            'unit' => $unit,
            'tahun' => $tahun,
            'tanggal' => now()->translatedFormat('d F Y'),
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'Laporan_Audit_' . ($unit?->kode_unit ?? 'unit') . '_' . $tahun . '.pdf'
        );
    }
}
