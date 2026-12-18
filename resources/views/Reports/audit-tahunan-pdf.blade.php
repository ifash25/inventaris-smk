<!DOCTYPE html>
<html>
<head>
    <title>Laporan Audit Tahunan</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 8px; }
        .header h2 { margin: 0; text-transform: uppercase; font-size: 14pt; }
        .header p { margin: 2px 0; font-size: 9pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 5px 6px; font-size: 8.5pt; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .footer { margin-top: 25px; width: 100%; }
        .footer td { border: none; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>YAYASAN PENDIDIKAN AL-IRSYAD</h2>
        <h3>LAPORAN AUDIT TAHUNAN ASET</h3>
        <p>Unit: {{ $unit->nama_unit ?? 'Seluruh Unit' }} | Tahun: {{ $tahun }} | Dicetak: {{ $tanggal }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="12%">Kode</th>
                <th>Nama Barang</th>
                <th width="10%">Kategori</th>
                <th width="10%">Lokasi</th>
                <th width="6%" class="text-center">Jml</th>
                <th width="10%">Kondisi</th>
                <th width="10%">Harga Beli (Rp)</th>
                <th width="10%">Nilai Buku (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->kode_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $item->lokasi->nama_lokasi ?? '-' }}</td>
                <td class="text-center">{{ $item->jumlah }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $item->kondisi)) }}</td>
                <td class="text-center">{{ $item->harga_beli ? number_format((float) $item->harga_beli, 0, ',', '.') : '-' }}</td>
                <td class="text-center">{{ $item->nilai_buku !== null ? number_format($item->nilai_buku, 0, ',', '.') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data aset.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td width="50%">
                Mengetahui,<br>Kepala Unit<br><br><br><br>
                ( ..................................... )
            </td>
            <td width="50%">
                <br>Pengurus Yayasan<br><br><br><br>
                ( ..................................... )
            </td>
        </tr>
    </table>
</body>
</html>
