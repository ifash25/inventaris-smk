# Inventaris SMK - Sistem Inventarisasi Aset Sekolah

Aplikasi manajemen inventaris aset berbasis **Laravel 13** dan **Filament 5** untuk yayasan pendidikan dengan banyak unit sekolah/lembaga (SD, SMP, SMK, RQ, dsb). Mendukung multi-tenant per unit, pencatatan barang & aset, foto barang, QR code, ekspor Excel, cetak PDF, log aktivitas, siklus hidup aset (mutasi, peminjaman, maintenance, penghapusan), dashboard analitik yayasan, perhitungan penyusutan, serta laporan KIR/BAST/Audit Tahunan.

## Fitur

### Manajemen Aset

- **Multi-tenant per Unit** - data barang, kategori, lokasi, dan pengguna ter-scope ke unit masing-masing. Pengurus yayasan dapat berpindah tenant lewat dropdown switcher.
- **Kelola Unit Sekolah / Lembaga** - tambah/ubah unit baru (kode unik + nama) langsung dari panel admin, tanpa mengedit seeder.
- **Data Barang & Aset** - kode barang (unik per unit), nama, kategori, lokasi, jumlah, harga beli, tanggal beli, sumber dana, kondisi, keterangan, dan foto.
- **Kategori & Lokasi/Ruangan** - pengelolaan kategori dan ruang/kelas per unit, lengkap dengan jumlah variasi barang.
- **Scan QR / Barcode** - halaman scan QR untuk identifikasi barang.
- **Kelola Pengguna** - role `yayasan` (akses semua unit) dan `admin_unit` (akses unit miliknya).
- **Log Aktivitas** - pencatatan aktivitas global via `spatie/laravel-activitylog` (khusus pengurus yayasan).
- **Ekspor & Cetak** - ekspor Excel (`pxlrbt/filament-excel`), cetak PDF (`barryvdh/laravel-dompdf`), dan pembuatan QR code (`simplesoftwareio/simple-qrcode`).

### Siklus Hidup & Transaksi Aset

- **Mutasi / Transfer Aset** - pemindahan barang antar unit dan/atau ruangan (mis. proyektor dari SD ke SMP, atau dari Gudang ke Lab). Saat mutasi dibuat, lokasi/unit barang otomatis berpindah dan riwayat perpindahan tersimpan sebagai **audit trail**.
- **Peminjaman & Pengembalian** - pencatatan peminjam (guru/staf/siswa), jumlah, tanggal pinjam, estimasi kembali, tanggal kembali, dan kondisi saat dikembalikan. Stok barang otomatis berkurang saat dipinjam dan bertambah saat dikembalikan; kondisi barang ikut diperbarui.
- **Pelaporan Kerusakan & Maintenance** - tiket perbaikan dengan foto kerusakan, deskripsi, estimasi & biaya aktual, vendor/teknisi, tanggal lapor/mulai/selesai, dan status pengerjaan (`Dilaporkan`, `Sedang Diperbaiki`, `Selesai`, `Rusak Berat`).
- **Penghapusan Aset (Disposal)** - alur pengajuan penghapusan barang rusak berat/afkir dengan metode `Dijual/Lelang`, `Dihibahkan`, atau `Dimusnahkan`. Wajib melalui **persetujuan yayasan** (aksi Setujui/Tolak hanya untuk role `yayasan`); stok barang berkurang saat disetujui.
- **Audit Trail per Barang** - halaman edit Barang memiliki tab riwayat: Mutasi, Peminjaman, Maintenance, dan Penghapusan.

### Pelaporan, Penyusutan & Export Data

- **Dashboard Analitik Yayasan** (khusus role `yayasan`):
  - Total nilai perolehan, total nilai buku, dan total penyusutan aset seluruh unit.
  - Grafik perbandingan jumlah aset per unit.
  - Grafik persentase kondisi barang (Baik / Rusak Ringan / Rusak Berat).
  - Tabel aset paling sering rusak/diperbaiki berdasarkan tiket maintenance.
- **Perhitungan Penyusutan (Depreciation)** - nilai buku aset dihitung otomatis dengan metode garis lurus berdasarkan `harga_beli`, `umur_ekonomis`, `nilai_residu`, dan `tanggal_beli`. Tersedia di form, tabel Barang, dan export.
- **Laporan & Export Dokumen** (menu **Laporan & Export**):
  - **Kartu Inventaris Ruangan (KIR)** - PDF siap tempel di dinding, bisa difilter per ruangan.
  - **Berita Acara Serah Terima (BAST)** - PDF dengan input penyerah/penerima/jabatan/keperluan dan pilihan barang.
  - **Laporan Audit Tahunan** - PDF ringkasan aset, harga beli, dan nilai buku per tahun.
  - **Export Excel & CSV** - unduh daftar inventaris (termasuk nilai buku & penyusutan) sesuai filter ruangan.

## Persyaratan

- PHP 8.3+
- Composer
- Node.js & npm (Vite)
- MySQL / MariaDB (default: `db_inventaris_smk`)

## Instalasi

```bash
# 1. Klon repositori
cd inventaris-smk

# 2. Install dependensi PHP dan JS
composer install
npm install

# 3. Salin konfigurasi lingkungan & generate key
cp .env.example .env
php artisan key:generate

# 4. Atur koneksi database di .env, lalu jalankan migrasi + seeder
php artisan migrate --seed

# 5. Build aset frontend
npm run build

# 6. Jalankan aplikasi
php artisan serve
```

Atau gunakan script siap pakai:

```bash
composer setup   # install, migrate, build
composer dev     # jalankan server pengembangan
```

## Akun & Akses

| Role | Akses |
|---|---|
| `yayasan` | Seluruh unit, termasuk **Kelola Pengguna**, **Unit Sekolah / Lembaga**, **Log Aktivitas**, dan **persetujuan Penghapusan Aset** |
| `admin_unit` | Hanya unit miliknya (barang, kategori, lokasi, scan QR, mutasi, peminjaman, maintenance, pengajuan penghapusan) |

Panel admin tersedia di `/admin`. Setelah login:

- `yayasan` diarahkan ke tenant default (unit pertama).
- `admin_unit` diarahkan ke `/admin/{unit_id}` miliknya.

### Akun contoh (hasil seeder)

- `yayasan@example.com` - role `yayasan`
- `smk@example.com` - role `admin_unit`, unit SMK

> Kata sandi default dapat dilihat di `database/seeders/` (ubah sebelum digunakan di lingkungan produksi).

## Struktur Utama

```
app/
|-- Exports/InventarisExport.php      # Export Excel/CSV daftar inventaris
|-- Filament/
|   |-- Pages/
|   |   |-- LaporanExport.php         # Halaman KIR, BAST, Audit Tahunan
|   |   `-- ScanQrCode.php            # Halaman scan QR / barcode
|   |-- Resources/
|   |   |-- Activities/               # Log aktivitas (global)
|   |   |-- AssetDisposals/           # Penghapusan aset + persetujuan yayasan
|   |   |-- AssetLoans/               # Peminjaman & pengembalian
|   |   |-- AssetMaintenances/        # Kerusakan & maintenance
|   |   |-- AssetMutations/           # Mutasi / transfer aset
|   |   |-- Barangs/                  # Data barang & aset (+ RelationManagers audit trail)
|   |   |-- Kategoris/                # Kategori barang
|   |   |-- Lokasis/                  # Lokasi / ruangan
|   |   |-- Units/                    # Kelola unit sekolah / lembaga
|   |   `-- Users/                    # Kelola pengguna
|   `-- Widgets/                      # Statistik, grafik, & rekap yayasan
|                                     # (NilaiAsetOverview, AsetPerUnitChart,
|                                     #  KondisiBarangChart, AsetSeringRusakTable)
|-- Http/Responses/LoginResponse.php  # Redirect login per role/tenant
|-- Models/                           # Barang, Kategori, Lokasi, Unit, User,
|                                     # AssetMutation, AssetLoan, AssetMaintenance, AssetDisposal
`-- Providers/Filament/AdminPanelProvider.php
```

## Perintah Berguna

```bash
php artisan migrate:fresh --seed    # reset database + seed awal
php artisan route:list --path=asset   # cek rute modul transaksi aset
php artisan route:list --path=laporan # cek rute halaman Laporan & Export
php artisan route:list --path=units   # cek rute resource unit
php artisan optimize:clear          # bersihkan cache (termasuk cache Filament)
php artisan test                    # jalankan test suite
composer lint                       # format kode (Pint)
```

## Catatan Multi-Tenant

- Tenant ditentukan oleh model `Unit` pada `AdminPanelProvider` (`->tenant(Unit::class)`).
- Resource yang bukan milik unit (seperti **Unit** dan **Log Aktivitas**) menonaktifkan scoping dengan `protected static bool $isScopedToTenant = false;`.
- Resource transaksi aset (Mutasi, Peminjaman, Maintenance, Penghapusan) memakai `$isScopedToTenant = true` dengan relasi `unit`.
- Dropdown **Barang** di form transaksi di-scope ke tenant aktif agar tidak memilih barang unit lain.
- Widget dashboard yayasan memakai `withoutGlobalScopes()` agar agregat mencakup seluruh unit.
- Akses lintas tenant diatur di `User::getTenants()`, `User::canAccessTenant()`, dan `User::getDefaultTenant()`.

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
