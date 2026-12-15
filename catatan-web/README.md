# Catatan Belajarku — Frontend

Website Blade yang berkomunikasi melalui HTTP dengan Laravel API di project induk.

## Prasyarat

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- API berjalan di `http://127.0.0.1:8000`

## Instalasi

Jalankan dari folder `catatan-web`:

```sh
composer install
copy .env.example .env
php artisan key:generate
npm install
npm run build
```

Atur `API_BASE_URL=http://127.0.0.1:8000/api` pada `.env` bila alamat API berbeda. Website tidak membutuhkan database sendiri; token hanya disimpan pada session file server.

## Menjalankan

```sh
php artisan serve --host=127.0.0.1 --port=8001
```

Buka <http://127.0.0.1:8001>. Jalankan API dari folder project induk pada port 8000 terlebih dahulu.

## Alur

Register → login → dashboard → simpan catatan → logout. Kesalahan validasi ditampilkan per field. Token API tidak dikirim ke browser.
