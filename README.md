# TravSure

TravSure adalah aplikasi web layanan travel antarkota. **Buyer** dapat mencari jadwal, memesan kursi, membayar, mengubah jadwal, dan memantau perjalanan. **Seller** dapat memantau pesanan, testimoni pelanggan, dan notifikasi operasional.

Proyek mata kuliah oleh **Kelompok 10**.

## Anggota Kelompok

| NRP | Nama | Bagian yang dikerjakan |
|---|---|---|
| 5026241084 | Muhammad Rizqy Aulia | - |
| 5026241118 | Muhammad Rifqi Ahnaf Novanto | Registrasi, login, dashboard buyer dan seller |
| 5026241134 | Muhammad Ghazy | Pemesanan travel, reschedule, lacak perjalanan, hubungi driver, kelola pesanan |
| 5026241150 | Muhammad Rafi Aryandono | Testimoni dan tanggapan seller, syarat dan ketentuan |
| 5026241158 | Raffly Faizal Altariq | Notifikasi, pusat bantuan, customer service |

## Fitur

### Buyer
- Registrasi, login, logout, dan dashboard
- Pencarian jadwal, detail perjalanan, dan pemilihan kursi
- Pemesanan, pembayaran (simulasi), dan e-ticket
- Daftar pesanan dan pengajuan reschedule
- Pelacakan perjalanan dan menghubungi driver
- Notifikasi, pusat bantuan, dan customer service
- Testimoni serta syarat dan ketentuan

### Seller
- Login, logout, dan dashboard
- Daftar dan detail pesanan
- Testimoni pelanggan dan tanggapan
- Notifikasi

### Belum tersedia
Halaman berikut masih berupa tampilan statis: profil buyer, reset password seller, pengelolaan jadwal dan driver, serta penugasan driver.

## Teknologi

- PHP 8.4 dan Laravel 13
- Blade dan Vite
- SQLite (bawaan untuk lokal)
- Pest untuk pengujian

## Menjalankan di Lokal

Prasyarat: PHP 8.4 atau lebih baru, Composer, dan Node.js.

```bash
git clone https://github.com/MuhammadGhazy134/TravSure.git
cd TravSure
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=BookingDemoSeeder
php artisan db:seed --class=RescheduleDemoSeeder
php artisan db:seed --class=TrackingDemoSeeder
php artisan db:seed --class=PusatBantuanSeeder
php artisan storage:link
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000. Gunakan `APP_ENV=local` di `.env`, karena halaman statis (`/preview/...`) hanya aktif pada mode local.

Untuk mengulang data dari awal, jalankan `php artisan migrate:fresh`, lalu ulangi perintah seeder.

## Akun Demo

| Peran | Email | Kata sandi |
|---|---|---|
| Buyer | `demo.buyer@travsure.test` | `password` |
| Seller | `demo.seller@travsure.test` | `password` |

## Pengujian

```bash
php artisan test
```

## Alur Kolaborasi

1. Buat branch fitur dari `develop`.
2. Commit perubahan, lalu push branch tersebut.
3. Ajukan Pull Request ke `develop` dan jalankan test sebelum merge.
