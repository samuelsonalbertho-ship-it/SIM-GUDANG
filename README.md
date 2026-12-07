# SIM Gudang

Aplikasi web untuk pengelolaan inventaris dan operasional gudang berbasis Laravel 11 dan PostgreSQL. Dibangun untuk mencatat keluar-masuk barang, memantau stok per lokasi, proses persetujuan barang keluar, stock opname, hingga rekap laporan.

## Stack yang Dipakai

- **Backend:** PHP 8.2+, Laravel 11
- **Database:** PostgreSQL
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Library Tambahan:** `barryvdh/laravel-dompdf` (export PDF)

## Hak Akses (Role)

Sistem membagi akses menjadi 3 role:

- **Admin** — Akses penuh ke seluruh modul, manajemen pengguna, audit log, pengaturan sistem, dan backup database.
- **Staf** — Mengelola master data (barang, kategori, satuan, supplier, lokasi), mencatat barang masuk, mengajukan barang keluar, mengatur stok minimum, dan melakukan stock opname.
- **Manager** — Memantau dashboard dan stok, menyetujui atau menolak pengajuan barang keluar, serta melihat dan mencetak laporan.

## Fitur yang Tersedia

- **Autentikasi & Akun:** Login dengan rate limiting, reset password via email (SMTP), ubah profil/password mandiri, dan validasi status akun aktif.
- **Dashboard & Notifikasi:** Ringkasan data gudang, grafik barang masuk vs keluar, daftar stok menipis, transaksi terbaru, serta notifikasi otomatis untuk stok menipis dan status approval.
- **Master Data:** Pengelolaan data barang (`BRG-001`, upload foto & detail kartu stok), kategori (`KTG-001`), satuan (`SAT-001`), supplier (`SUP-001`), dan lokasi/rak gudang (`LOK-001`) lengkap dengan indikator kapasitas terpakai.
- **Transaksi Barang Masuk & Keluar:** Penomoran otomatis (`BM-YYYY-001` dan `BK-YYYY-001`), cetak bukti transaksi, serta alur approval Manager untuk barang keluar agar stok tidak minus.
- **Stok & Stock Opname:** Pemantauan stok vs batas minimum, mutasi kartu stok, dan lembar stock opname (`SO-YYYY-001`) per lokasi beserta penyesuaian selisih stok.
- **Laporan:** Laporan stok, barang masuk, barang keluar, dan kartu stok dengan export PDF, Excel (`.xls`), dan cetak.
- **Administrasi (Admin):** Manajemen akun pengguna, audit log aktivitas sistem (read-only), pengaturan umum/stok/keamanan, dan download backup database.

## Cara Menjalankan di Lokal

### Kebutuhan Sistem
- PHP >= 8.2 (pastikan ekstensi `pdo_pgsql`, `pgsql`, `gd`, `fileinfo`, `mbstring`, `openssl`, `zip` aktif)
- Composer
- PostgreSQL >= 14
- Node.js & npm

### Langkah Setup

1. Clone repository dan masuk ke folder project:
   ```bash
   git clone https://github.com/samuelsonalbertho-ship-it/SIM-GUDANG.git
   cd SIM-GUDANG
   ```

2. Install dependensi PHP dan frontend, lalu build aset:
   ```bash
   composer install
   npm install
   npm run build
   ```

3. Salin file environment dan generate app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat database kosong di PostgreSQL (misalnya `sim_gudang`), lalu sesuaikan konfigurasi database di `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=sim_gudang
   DB_USERNAME=postgres
   DB_PASSWORD=password_anda
   ```

5. Jalankan migrasi, seeder data awal, dan buat storage link untuk foto barang:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000`.

## Akun Demo (Hasil Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gudang.com` | `admin123` |
| Staf | `staf@gudang.com` | `staf123` |
| Manager | `manager@gudang.com` | `manager123` |

## Catatan Konfigurasi Email (Lupa Password)

Jika ingin menguji fitur lupa password dengan Gmail SMTP, aktifkan **2-Step Verification** di akun Google lalu buat **App Password** di halaman keamanan akun Google. Setelah itu isi bagian mail di `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailanda@gmail.com
MAIL_PASSWORD=16_karakter_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="emailanda@gmail.com"
MAIL_FROM_NAME="SIM Gudang"
```

Lalu jalankan `php artisan config:clear`.
