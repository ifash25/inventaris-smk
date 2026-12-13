<!DOCTYPE html>
<html>
<head>
    <title>Laporan Rekapitulasi Aset</title>
    <style>
        body { font-family: sans-serif; font-size: 11pt; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 9pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 8pt; font-weight: bold; }
        .footer { margin-top: 30px; float: right; text-align: center; width: 200px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>YAYASAN PENDIDIKAN AL-IRSYAD</h2>
        <h3>LAPORAN REKAPITULASI ASET INVENTARIS</h3>
        <p>Unit: {{ $unit->nama_unit ?? 'Seluruh Unit' }} | Tanggal Cetak: {{ $tanggal }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th width="8%" class="text-center">Jumlah</th>
                <th width="15%" class="text-center">Kondisi</th>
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
                <td class="text-center">{{ ucfirst(str_replace('_', ' ', $item->kondisi)) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data aset.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Penanggung Jawab,</p>
        <br><br><br>
        <p><strong>( ..................................... )</strong></p>
    </div>
</body>
</html>
