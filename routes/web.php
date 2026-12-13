<?php

use App\Models\Barang;

Route::get('/admin/cetak-laporan-barang', function () {
    $barangs = Barang::with(['kategori', 'lokasi'])->get();
    return view('pdf.laporan-barang', compact('barangs'));
})->middleware(['auth'])->name('cetak.laporan.barang');
