<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventarisExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithStyles
{
    protected string $title;

    protected int $rowNumber = 0;

    public function __construct(
        protected Collection $barangs,
        ?string $title = null,
    ) {
        $this->title = $title ?? 'Inventaris';
    }

    public function collection(): Collection
    {
        return $this->barangs;
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Lokasi',
            'Jumlah',
            'Kondisi',
            'Tanggal Beli',
            'Harga Beli (Rp)',
            'Umur Ekonomis (th)',
            'Nilai Residu (Rp)',
            'Nilai Buku (Rp)',
            'Penyusutan (Rp)',
            'Sumber Dana',
            'Keterangan',
        ];
    }

    /**
     * @param  \App\Models\Barang  $barang
     */
    public function map(mixed $barang): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $barang->kode_barang,
            $barang->nama_barang,
            $barang->kategori?->nama_kategori ?? '-',
            $barang->lokasi?->nama_lokasi ?? '-',
            (int) $barang->jumlah,
            ucfirst(str_replace('_', ' ', (string) $barang->kondisi)),
            $barang->tanggal_beli?->format('Y-m-d') ?? '-',
            $barang->harga_beli !== null ? (float) $barang->harga_beli : null,
            $barang->umur_ekonomis,
            $barang->nilai_residu !== null ? (float) $barang->nilai_residu : null,
            $barang->nilai_buku,
            $barang->penyusutan,
            $barang->sumber_dana ?? '-',
            $barang->keterangan ?? '-',
        ];
    }

    public function title(): string
    {
        return mb_substr($this->title, 0, 31);
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F2F2F2'],
                ],
            ],
        ];
    }
}
