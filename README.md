# Catatan Belajarku — API

Backend REST API Laravel untuk registrasi, login Sanctum, profil akun, logout, dan catatan pribadi.

## Prasyarat

- PHP 8.3 atau lebih baru
- Composer
- MySQL

## Instalasi

```sh
composer install
copy .env.example .env
php artisan key:generate
```

Buat database MySQL `catatan_belajarku`, lalu sesuaikan `DB_*` pada `.env`. Jalankan migrasi setelah memastikan `.env` menunjuk ke database yang benar:

```sh
php artisan migrate
```

## Menjalankan API

```sh
php artisan serve --host=127.0.0.1 --port=8000
```

Base URL API: <http://127.0.0.1:8000/api>

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/register` | Publik |
| POST | `/login` | Publik |
| GET | `/profil` | Bearer token |
| POST | `/logout` | Bearer token |
| GET | `/catatan` | Bearer token |
| POST | `/catatan` | Bearer token |

Semua request API gunakan `Accept: application/json`. Request JSON juga gunakan `Content-Type: application/json`.

## Frontend dan Postman

- Frontend Laravel terpisah berada di [`catatan-web/`](catatan-web/README.md); jalankan di port 8001 dan arahkan `API_BASE_URL` ke API di port 8000.
- Collection dan environment Postman berada di `postman/`. Isi password akun uji secara lokal; file environment tidak menyertakan password atau token.
- Kerangka laporan praktikum berada di [`docs/laporan-praktikum.md`](docs/laporan-praktikum.md). Isi dengan hasil uji nyata, identitas, dan screenshot sebelum ekspor PDF.

## Keamanan

- Password disimpan sebagai hash.
- Pemilik catatan diambil dari akun pada token aktif; `user_id` client diabaikan.
- Jangan commit `.env`, token, atau bukti yang menampilkan token.

API dan frontend berada dalam satu workspace/repository ini, tetapi masing-masing adalah aplikasi Laravel dengan route, konfigurasi, dan proses server sendiri. Jika pengumpulan meminta dua URL repository, push folder API dan `catatan-web` ke repository terpisah.
