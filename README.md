# TravSure

Aplikasi pemesanan travel (Laravel 13) - Kelompok 10.

## Menjalankan di lokal

Prasyarat: PHP 8.4+, Composer, Node.js.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000. Pastikan `APP_ENV=local` di `.env`, karena halaman `/preview/...` hanya aktif di mode local.

`php artisan migrate --seed` juga mengisi data demo (jadwal, armada, kursi). Mengulang `--seed` pada database yang sama akan menambah jadwal ganda, jadi gunakan `php artisan migrate:fresh --seed` untuk mengulang dari awal.

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Buyer | demo.buyer@travsure.test | password |
| Seller | demo.seller@travsure.test | password |

## Menjalankan test

```bash
php artisan test
```

## Alur kolaborasi

Buat branch fitur dari `develop`, lalu ajukan Pull Request ke `develop`. Jangan commit langsung ke `develop` atau `main`.
