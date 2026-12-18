<!DOCTYPE html>
<html>
<head>
    <title>Kartu Inventaris Ruangan (KIR)</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 8px; }
        .header h2 { margin: 0; text-transform: uppercase; font-size: 14pt; }
        .header p { margin: 2px 0; font-size: 9pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 5px 6px; text-align: left; font-size: 8.5pt; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .info { margin-bottom: 10px; }
        .info td { border: none; padding: 2px 4px; }
        .footer { margin-top: 25px; width: 100%; }
        .footer td { border: none; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>YAYASAN PENDIDIKAN AL-IRSYAD</h2>
        <h3>KARTU INVENTARIS RUANGAN (KIR)</h3>
        <p>Unit: {{ $unit->nama_unit ?? 'Seluruh Unit' }} | Tanggal Cetak: {{ $tanggal }}</p>
    </div>

    <table class="info">
        <tr>
            <td width="20%">Nama Ruangan</td>
            <td width="30%"><strong>{{ $lokasi?->nama_lokasi ?? 'Semua Ruangan' }}</strong></td>
            <td width="20%">Kode Ruang</td>
            <td width="30%"><strong>{{ $lokasi?->kode_ruang ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td>Nama Unit</td>
            <td><strong>{{ $unit->nama_unit ?? '-' }}</strong></td>
            <td>Tanggal</td>
            <td><strong>{{ $tanggal }}</strong></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="12%">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="12%">Kategori</th>
                <th width="6%" class="text-center">Jumlah</th>
                <th width="12%">Kondisi</th>
                <th width="12%">Tahun / Tgl Beli</th>
                <th width="12%">Sumber Dana</th>
                <th width="12%">Harga Beli (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->kode_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                <td class="text-center">{{ $item->jumlah }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $item->kondisi)) }}</td>
                <td class="text-center">{{ $item->tanggal_beli?->format('Y') ?? '-' }}</td>
                <td>{{ $item->sumber_dana ?? '-' }}</td>
                <td class="text-center">{{ $item->harga_beli ? number_format((float) $item->harga_beli, 0, ',', '.') : '-' }}</td>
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
            <td width="33%">
                Mengetahui,<br>Kepala Unit<br><br><br><br>
                ( ..................................... )
            </td>
            <td width="34%">
                <br>Penanggung Jawab Sarpras<br><br><br><br>
                ( ..................................... )
            </td>
            <td width="33%">
                <br>Pengurus Yayasan<br><br><br><br>
                ( ..................................... )
            </td>
        </tr>
    </table>
</body>
</html>
