<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Barang</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2, .header h3 { margin: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .footer { margin-top: 30px; float: right; text-align: center; width: 200px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 8px 15px; cursor: pointer;">Cetak Laporan / Simpan PDF</button>
    </div>

    <div class="header">
        <h2>SMK INFORMATIKA AL-IRSYAD AL-ISLAMIYYAH</h2>
        <h3>LAPORAN REKAPITULASI INVENTARIS ASET & BARANG</h3>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="12%">Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Lokasi / Ruangan</th>
                <th class="text-center" width="8%">Jumlah</th>
                <th class="text-center" width="12%">Kondisi</th>
                <th width="15%">Sumber Dana</th>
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
                <td class="text-center">{{ $item->kondisi }}</td>
                <td>{{ $item->sumber_dana ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada data barang.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Cirebon, {{ date('d F Y') }}<br>Petugas / Pengelola Barang</p>
        <br><br><br>
        <p><b>(_________________________)</b></p>
    </div>

</body>
</html>
