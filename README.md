# ERP OVOEGG (ERP Telur)

Aplikasi ERP berbasis Laravel untuk operasional produksi telur olahan (contoh: liquid egg). Sistem ini mencakup master data, transaksi produksi, quality control, outbound/pengiriman, laporan PDF, audit log, dan manajemen user berbasis role.

## Fitur Utama

- **Dashboard operasional**: ringkasan bahan baku, produk, produksi, pengguna, grafik produksi mingguan, ringkasan QC, dan okupansi gudang.
- **Master data**: satuan, supplier, jenis produk, bahan baku, kemasan, gudang, produk.
- **Komposisi Produk / Resep (Baru)**:
  - Menu khusus **Admin** dan **Pimpinan (Owner)**.
  - 1 produk memiliki 1 resep utama (MVP).
  - Komponen resep: bahan baku + qty per batch, kemasan + qty per batch.
  - Parameter resep: basis batch (kg), target hasil (kg), toleransi (%), catatan, status aktif/nonaktif.
  - Validasi make-sense: minimal 1 komponen, qty > 0, tidak boleh duplikat, target hasil tidak wajar ditolak.
  - Integrasi ke produksi: **warning saja** (tidak memblokir simpan) jika aktual produksi menyimpang dari resep.
- **Transaksi inbound/material**:
  - Penerimaan bahan baku (menambah stok bahan & kapasitas terpakai gudang).
  - Penerimaan kemasan (menambah stok kemasan & kapasitas terpakai gudang).
- **Produksi**:
  - Input produksi multi-bahan baku.
  - Validasi stok bahan per gudang, stok kemasan, dan kapasitas gudang tujuan.
  - Pemotongan stok bahan/kemasan dan penambahan stok produk jadi.
  - Pencatatan audit log.
- **Quality Control (QC)**: pencatatan pemeriksaan dan status lulus/gagal.
- **Outbound / Pengiriman**:
  - Master customer dan ekspedisi.
  - Pengiriman multi-item.
  - Status workflow (draft/diproses/dikirim/selesai/dibatalkan/retur) dengan log status.
  - Reservasi stok saat draft/diproses, pengurangan stok saat dikirim, pengembalian stok saat batal/retur (sesuai alur).
  - Upload bukti serah terima (POD) dan cetak surat jalan PDF.
- **Laporan**: laporan produksi, QC, stok, dan outbound (termasuk export PDF).
- **Audit log**: pencatatan aksi penting (tambah/ubah/hapus/transaksi).
- **UI**: layout Blade + Bootstrap, sidebar role-based, animasi dashboard, smooth scroll/spotlight, toggle dark/light mode.

## Role & Hak Akses

Role yang digunakan aplikasi:
- `Admin`
- `Pimpinan` (Owner)
- `Produksi`
- `QC`
- `Gudang`

Gambaran akses (ringkas):
- **Admin**: akses penuh master data, user, audit log, dan transaksi terkait.
- **Pimpinan/Owner**: akses dashboard, laporan, dan menu **Komposisi Produk/Resep** (tanpa akses CRUD user/master admin-only).
- **Produksi**: bahan baku/produk (read), produksi, laporan produksi.
- **QC**: jenis produk (read), QC, laporan QC.
- **Gudang**: gudang (read), penerimaan bahan/kemasan, customer/ekspedisi/outbound, laporan stok/outbound.

> Catatan: detail akses final mengikuti definisi route middleware di `routes/web.php`.

## Tech Stack

- PHP `^8.2`
- Laravel `^12`
- SQLite (default)
- Blade + Bootstrap 5 + Font Awesome
- Chart.js (dashboard)
- `barryvdh/laravel-dompdf` (PDF)

## Struktur Modul (Ringkas)

- `app/Models` : model domain (Produk, Produksi, Pengiriman, ProductComposition, dll.)
- `app/Http/Controllers` : logic modul
- `resources/views` : UI Blade per modul
- `routes/web.php` : route web + middleware role
- `database/migrations` : skema database
- `database/seeders/UserSeeder.php` : seeder user default

## Instalasi & Menjalankan Project

### 1. Prasyarat
- PHP 8.2+
- Composer
- Node.js + npm (opsional, jika ingin menjalankan asset pipeline Vite)

### 2. Setup cepat
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=UserSeeder
```

Untuk Windows PowerShell (jika `cp` tidak ada):
```powershell
Copy-Item .env.example .env
```

### 3. Jalankan aplikasi
```bash
php artisan serve
```

Buka: `http://127.0.0.1:8000`

### 4. (Opsional) Mode dev lengkap
```bash
composer run dev
```

## Akun Default (Seeder)

Jika menjalankan `UserSeeder`, akun default:
- Email: `admin@ovoegg.com`
- Password: `admin123`
- Role: `Admin`

Disarankan mengganti password setelah login pertama.

## Catatan Fitur Komposisi Produk

- Menu: **Master Data > Komposisi Produk** (Admin/Pimpinan).
- Gunakan fitur ini untuk mendefinisikan resep standar per produk (bahan, kemasan, basis batch, target hasil, toleransi).
- Saat transaksi **Produksi** disimpan:
  - sistem akan membandingkan input aktual dengan resep aktif produk,
  - jika tidak sesuai, sistem menampilkan **warning**,
  - transaksi **tetap tersimpan** (sesuai kebutuhan operasional saat ini).

## Perintah Berguna

```bash
php artisan migrate --force
php artisan route:list
php artisan test
php artisan view:clear
```

## Catatan Pengembangan

- Project ini menggunakan SQLite secara default (`.env`).
- Beberapa file lokal/sensitif (mis. file password lokal, template office lokal) sebaiknya tetap di-ignore oleh Git.
- Jika fitur baru ditambahkan, pastikan route + middleware role + UI sidebar diperbarui bersama.
