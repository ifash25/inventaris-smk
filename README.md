# Inventaris SMK â€” Sistem Inventarisasi Aset Sekolah

Aplikasi manajemen inventaris aset berbasis **Laravel 13** dan **Filament 5** untuk yayasan pendidikan dengan banyak unit sekolah/lembaga (SD, SMP, SMK, RQ, dsb). Mendukung multi-tenant per unit, pencatatan barang & aset, foto barang, QR code, ekspor Excel, cetak PDF, log aktivitas, serta siklus hidup aset (mutasi, peminjaman, maintenance, penghapusan).

## Fitur

### Manajemen Aset
- **Multi-tenant per Unit** â€” data barang, kategori, lokasi, dan pengguna ter-scope ke unit masing-masing. Pengurus yayasan dapat berpindah tenant lewat dropdown switcher.
- **Kelola Unit Sekolah / Lembaga** â€” tambah/ubah unit baru (kode unik + nama) langsung dari panel admin, tanpa mengedit seeder.
- **Data Barang & Aset** â€” kode barang (unik per unit), nama, kategori, lokasi, jumlah, harga beli, tanggal beli, sumber dana, kondisi, keterangan, dan foto.
- **Kategori & Lokasi/Ruangan** â€” pengelolaan kategori dan ruang/kelas per unit, lengkap dengan jumlah variasi barang.
- **Scan QR / Barcode** â€” halaman scan QR untuk identifikasi barang.
- **Kelola Pengguna** â€” role `yayasan` (akses semua unit) dan `admin_unit` (akses unit miliknya).
- **Log Aktivitas** â€” pencatatan aktivitas global via `spatie/laravel-activitylog` (khusus pengurus yayasan).
- **Ekspor & Cetak** â€” ekspor Excel (`pxlrbt/filament-excel`), cetak PDF (`barryvdh/laravel-dompdf`), dan pembuatan QR code (`simplesoftwareio/simple-qrcode`).

### Siklus Hidup & Transaksi Aset
- **Mutasi / Transfer Aset** â€” pemindahan barang antar unit dan/atau ruangan (mis. proyektor dari SD ke SMP, atau dari Gudang ke Lab). Saat mutasi dibuat, lokasi/unit barang otomatis berpindah dan riwayat perpindahan tersimpan sebagai **audit trail**.
- **Peminjaman & Pengembalian** â€” pencatatan peminjam (guru/staf/siswa), jumlah, tanggal pinjam, estimasi kembali, tanggal kembali, dan kondisi saat dikembalikan. Stok barang otomatis berkurang saat dipinjam dan bertambah saat dikembalikan; kondisi barang ikut diperbarui.
- **Pelaporan Kerusakan & Maintenance** â€” tiket perbaikan dengan foto kerusakan, deskripsi, estimasi & biaya aktual, vendor/teknisi, tanggal lapor/mulai/selesai, dan status pengerjaan (`Dilaporkan`, `Sedang Diperbaiki`, `Selesai`, `Rusak Berat`).
- **Penghapusan Aset (Disposal)** â€” alur pengajuan penghapusan barang rusak berat/afkir dengan metode `Dijual/Lelang`, `Dihibahkan`, atau `Dimusnahkan`. Wajib melalui **persetujuan yayasan** (aksi Setujui/Tolak hanya untuk role `yayasan`); stok barang berkurang saat disetujui.
- **Audit Trail per Barang** â€” halaman edit Barang memiliki tab riwayat: Mutasi, Peminjaman, Maintenance, dan Penghapusan.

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

- `yayasan@example.com` â€” role `yayasan`
- `smk@example.com` â€” role `admin_unit`, unit SMK

> Kata sandi default dapat dilihat di `database/seeders/` (ubah sebelum digunakan di lingkungan produksi).

## Struktur Utama

```
app/
â”œâ”€â”€ Filament/
â”‚   â”œâ”€â”€ Pages/ScanQrCode.php          # Halaman scan QR / barcode
â”‚   â”œâ”€â”€ Resources/
â”‚   â”‚   â”œâ”€â”€ Activities/               # Log aktivitas (global)
â”‚   â”‚   â”œâ”€â”€ AssetDisposals/           # Penghapusan aset + persetujuan yayasan
â”‚   â”‚   â”œâ”€â”€ AssetLoans/               # Peminjaman & pengembalian
â”‚   â”‚   â”œâ”€â”€ AssetMaintenances/        # Kerusakan & maintenance
â”‚   â”‚   â”œâ”€â”€ AssetMutations/           # Mutasi / transfer aset
â”‚   â”‚   â”œâ”€â”€ Barangs/                  # Data barang & aset (+ RelationManagers audit trail)
â”‚   â”‚   â”œâ”€â”€ Kategoris/                # Kategori barang
â”‚   â”‚   â”œâ”€â”€ Lokasis/                  # Lokasi / ruangan
â”‚   â”‚   â”œâ”€â”€ Units/                    # Kelola unit sekolah / lembaga
â”‚   â”‚   â””â”€â”€ Users/                    # Kelola pengguna
â”‚   â””â”€â”€ Widgets/                      # Statistik & rekap yayasan
â”œâ”€â”€ Http/Responses/LoginResponse.php  # Redirect login per role/tenant
â”œâ”€â”€ Models/                           # Barang, Kategori, Lokasi, Unit, User,
â”‚                                     # AssetMutation, AssetLoan, AssetMaintenance, AssetDisposal
â””â”€â”€ Providers/Filament/AdminPanelProvider.php
```

## Perintah Berguna

```bash
php artisan migrate:fresh --seed   # reset database + seed awal
php artisan route:list --path=asset # cek rute modul transaksi aset
php artisan route:list --path=units # cek rute resource unit
php artisan optimize:clear         # bersihkan cache (termasuk cache Filament)
php artisan test                   # jalankan test suite
composer lint                      # format kode (Pint)
```

## Catatan Multi-Tenant

- Tenant ditentukan oleh model `Unit` pada `AdminPanelProvider` (`->tenant(Unit::class)`).
- Resource yang bukan milik unit (seperti **Unit** dan **Log Aktivitas**) menonaktifkan scoping dengan `protected static bool $isScopedToTenant = false;`.
- Resource transaksi aset (Mutasi, Peminjaman, Maintenance, Penghapusan) memakai `$isScopedToTenant = true` dengan relasi `unit`.
- Dropdown **Barang** di form transaksi di-scope ke tenant aktif agar tidak memilih barang unit lain.
- Akses lintas tenant diatur di `User::getTenants()`, `User::canAccessTenant()`, dan `User::getDefaultTenant()`.

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
