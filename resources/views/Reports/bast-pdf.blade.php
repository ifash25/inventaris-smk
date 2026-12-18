<!DOCTYPE html>
<html>
<head>
    <title>Berita Acara Serah Terima (BAST)</title>
    <style>
        body { font-family: sans-serif; font-size: 11pt; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 8px; }
        .header h2 { margin: 0; text-transform: uppercase; font-size: 14pt; }
        .header p { margin: 2px 0; font-size: 9pt; }
        table { width: 100%; border-collapse: collapse; margin: 12px 0; }
        th, td { border: 1px solid #333; padding: 6px 8px; font-size: 10pt; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .no-border td { border: none; padding: 3px 6px; }
        .signature { margin-top: 30px; width: 100%; }
        .signature td { border: none; text-align: center; width: 50%; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <h2>YAYASAN PENDIDIKAN AL-IRSYAD</h2>
        <h3>BERITA ACARA SERAH TERIMA ASET</h3>
        <p>Unit: {{ $unit->nama_unit ?? '-' }} | Tanggal: {{ $tanggal }}</p>
    </div>

    <p>Pada hari ini, <strong>{{ $hari }}</strong> tanggal <strong>{{ $tanggal }}</strong>, telah dilakukan serah terima aset inventaris dengan rincian sebagai berikut:</p>

    <table class="no-border">
        <tr>
            <td width="4%">1.</td>
            <td width="25%">Pihak yang Menyerahkan</td>
            <td width="71%">: <strong>{{ $penyerah ?? 'Nama Penyerah' }}</strong> ({{ $jabatanPenyerah ?? 'Jabatan' }})</td>
        </tr>
        <tr>
            <td>2.</td>
            <td>Pihak yang Menerima</td>
            <td>: <strong>{{ $penerima ?? 'Nama Penerima' }}</strong> ({{ $jabatanPenerima ?? 'Jabatan' }})</td>
        </tr>
        <tr>
            <td>3.</td>
            <td>Unit / Lokasi Tujuan</td>
            <td>: <strong>{{ $unit->nama_unit ?? '-' }}</strong>{{ $lokasi ? ' / ' . $lokasi->nama_lokasi : '' }}</td>
        </tr>
        <tr>
            <td>4.</td>
            <td>Keperluan</td>
            <td>: {{ $keperluan ?? 'Mutasi / Peminjaman Aset' }}</td>
        </tr>
    </table>

    <p>Adapun barang-barang yang diserahterimakan adalah sebagai berikut:</p>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="15%">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="10%" class="text-center">Jumlah</th>
                <th width="15%">Kondisi</th>
                <th width="15%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->kode_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td class="text-center">{{ $item->jumlah }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $item->kondisi)) }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data aset.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p>Barang tersebut telah diterima dalam keadaan baik dan sesuai. Demikian berita acara ini dibuat untuk dipergunakan sebagaimana mestinya.</p>

    <table class="signature">
        <tr>
            <td>
                Pihak yang Menyerahkan,<br><br><br><br>
                <strong>( {{ $penyerah ?? '...........................' }} )</strong>
            </td>
            <td>
                Pihak yang Menerima,<br><br><br><br>
                <strong>( {{ $penerima ?? '...........................' }} )</strong>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <br><br>
                Mengetahui,<br>Pengurus Yayasan<br><br><br><br>
                <strong>( ..................................... )</strong>
            </td>
        </tr>
    </table>
</body>
</html>
