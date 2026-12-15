# PRD: Catatan Belajarku

> Aplikasi catatan belajar pribadi dengan autentikasi (register, login, logout) berbasis **REST API Laravel Sanctum** dan **website frontend Laravel terpisah**.
> Dokumen ini dirancang untuk **vibe coding**: tempel bagian yang relevan sebagai konteks ke AI assistant (Claude Code, Cursor, dll.), lalu kerjakan per fase.

---

## 0. Cara Memakai PRD Ini (Vibe Coding)

1. Mulai sesi baru di AI assistant dengan menempelkan **Bagian 1-4** (konteks tetap).
2. Kerjakan **fase satu per satu** (Bagian 9). Jangan minta semua sekaligus.
3. Setiap fase selesai: jalankan, uji (Postman/browser), commit. Baru lanjut.
4. Jika ada error, tempelkan pesan error lengkap + file terkait ke AI, jangan hanya "tidak jalan".
5. Urutan wajib dari LKPD: **sketsa -> API -> uji Postman -> frontend**.
6. Pahami setiap kode yang dihasilkan. Laporan meminta kamu menjelaskan alasan, bukan hanya menunjukkan hasil.

---

## 1. Ringkasan Produk

| Item | Isi |
|---|---|
| Nama | Catatan Belajarku |
| Tujuan | Pengguna dapat mendaftar, login, menulis dan membaca catatan pribadi, lalu logout |
| Pengguna | Siswa (individual, tugas LKPD RPL Kelas XI) |
| Arsitektur | 2 project Laravel terpisah: **API** (backend) dan **Frontend** (web) |
| Autentikasi | Laravel Sanctum (personal access token) |
| Database | MySQL |
| Alat uji | Postman |
| Repositori | Push API dan frontend ke GitHub (boleh 2 repo) |

### 1.1 Tujuan Pembelajaran
- Memahami beda register dan login.
- Memahami token, proteksi route, dan pencabutan token.
- Memahami kepemilikan data (catatan milik akun yang login).
- Memahami komunikasi frontend-API lewat HTTP client.

### 1.2 Di Luar Cakupan (Non-Goals)
- Edit/hapus catatan (tidak diwajibkan; boleh sebagai bonus setelah semua wajib selesai).
- Verifikasi email, reset password, OAuth, role/admin.
- Deploy ke production.
- Desain visual rumit (tampilan bebas, yang penting mudah dibaca).

---

## 2. Tech Stack & Aturan Teknis

| Lapisan | Pilihan |
|---|---|
| Framework | Laravel (versi terbaru yang stabil; PHP sesuai kebutuhan Laravel tersebut) |
| Auth API | Laravel Sanctum (`php artisan install:api`) |
| Database | MySQL |
| HTTP client frontend | `Illuminate\Support\Facades\Http` |
| Templating frontend | Blade (CSS bebas: Bootstrap/Tailwind/CSS biasa) |
| Uji API | Postman (export collection JSON) |

### 2.1 Aturan Wajib
- Semua request ke API memakai header `Accept: application/json`.
- Request POST JSON memakai `Content-Type: application/json`.
- Password disimpan sebagai **hash** (bukan teks biasa).
- **Jangan** push `.env` atau kredensial asli. Sediakan `.env.example`.
- Token **tidak ditampilkan di layar** frontend; disimpan di **session server** frontend.
- Pemilik catatan ditentukan dari **akun terautentikasi**, bukan dari `user_id` kiriman client.

### 2.2 Port & Alamat Lokal (disarankan)
- API: `http://127.0.0.1:8000` (`php artisan serve`)
- Frontend: `http://127.0.0.1:8001` (`php artisan serve --port=8001`)
- Frontend membaca alamat API dari `.env`: `API_BASE_URL=http://127.0.0.1:8000/api`

---

## 3. Model Data

### 3.1 Tabel `users`
| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK | |
| name | string | wajib |
| email | string | unik |
| password | string | hash |
| timestamps | | |

### 3.2 Tabel `catatan`
| Kolom | Tipe | Catatan |
|---|---|---|
| id | bigint PK | |
| user_id | foreignId -> users.id | `cascadeOnDelete`, diisi server |
| judul | string(100) | wajib |
| isi | text | wajib |
| timestamps | | |

Relasi: `User hasMany Catatan`, `Catatan belongsTo User`.
Catatan: nama tabel/model memakai Bahasa Indonesia (`catatan`). Karena Laravel menebak nama tabel jamak Inggris, set `protected $table = 'catatan';` pada model `Catatan` dan fillable `['judul', 'isi']` (**jangan** masukkan `user_id` agar tidak bisa di-mass-assign dari client).

---

## 4. Spesifikasi API

Base URL: `{API}/api`. Format error validasi: standar Laravel (HTTP 422).

```json
{
  "message": "The email has already been taken.",
  "errors": { "email": ["The email has already been taken."] }
}
```

### 4.1 Ringkasan Endpoint

| Method | Path | Auth | Fungsi |
|---|---|---|---|
| POST | /api/register | Tidak | Buat akun (tanpa token) |
| POST | /api/login | Tidak | Periksa akun, beri token |
| GET | /api/profil | Sanctum | Identitas akun aktif |
| POST | /api/logout | Sanctum | Cabut token aktif |
| GET | /api/catatan | Sanctum | Daftar catatan milik akun aktif |
| POST | /api/catatan | Sanctum | Simpan catatan pribadi |

### 4.2 `POST /api/register`
**Request**
```json
{
  "name": "Andi",
  "email": "andi@example.com",
  "password": "rahasia123",
  "password_confirmation": "rahasia123"
}
```
**Validasi**
- `name`: required, string, max 255
- `email`: required, email, unique:users,email
- `password`: required, min:8, confirmed (field `password_confirmation` harus cocok)

**Respons sukses (201)** - **tanpa token** (register tidak otomatis login):
```json
{
  "message": "Registrasi berhasil. Silakan login.",
  "data": { "id": 1, "name": "Andi", "email": "andi@example.com" }
}
```
**Gagal:** 422 (format di atas). Respons **tidak boleh** memuat password/hash.

### 4.3 `POST /api/login`
**Request**
```json
{ "email": "andi@example.com", "password": "rahasia123" }
```
**Validasi:** email required|email, password required.
**Respons sukses (200):**
```json
{
  "message": "Login berhasil.",
  "data": {
    "token": "1|abcDEF...",
    "token_type": "Bearer",
    "user": { "id": 1, "name": "Andi", "email": "andi@example.com" }
  }
}
```
**Gagal kredensial salah (401):**
```json
{ "message": "Email atau password salah." }
```
Gunakan pesan yang sama untuk email tidak ditemukan maupun password salah (jangan bocorkan mana yang salah).

### 4.4 `GET /api/profil` (Sanctum)
Header: `Authorization: Bearer {token}`
**200:**
```json
{ "data": { "id": 1, "name": "Andi", "email": "andi@example.com" } }
```
**Tanpa token / token acak / token dicabut:** 401 `{"message": "Unauthenticated."}` (pastikan JSON, bukan redirect HTML; butuh header `Accept: application/json`).

### 4.5 `POST /api/logout` (Sanctum)
Mencabut **hanya token yang sedang dipakai** (`$request->user()->currentAccessToken()->delete()`).
**200:** `{ "message": "Logout berhasil." }`
Setelah logout, token yang sama dipakai lagi -> **401**.

### 4.6 `GET /api/catatan` (Sanctum)
Hanya catatan milik akun yang sedang login, urut terbaru dulu.
**200:**
```json
{
  "data": [
    { "id": 5, "judul": "Belajar Sanctum", "isi": "Token disimpan ...", "created_at": "2026-12-15T07:10:00.000000Z" }
  ]
}
```
Daftar kosong -> `"data": []`.

### 4.7 `POST /api/catatan` (Sanctum)
**Request**
```json
{ "judul": "Belajar Sanctum", "isi": "Token dikirim lewat header Authorization." }
```
**Validasi**
- `judul`: required, string, max:100
- `isi`: required, string

`user_id` **diabaikan jika dikirim client**; selalu diambil dari `$request->user()`.
**201:**
```json
{
  "message": "Catatan tersimpan.",
  "data": { "id": 5, "judul": "Belajar Sanctum", "isi": "Token dikirim ...", "created_at": "..." }
}
```
**Gagal:** 422 (judul kosong / lebih dari 100 karakter / isi kosong).

### 4.8 Struktur Project API (acuan)
```
catatan-api/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php      # register, login, logout, profil
│   │   └── CatatanController.php   # index, store
│   ├── Http/Requests/              # (opsional) RegisterRequest, LoginRequest, StoreCatatanRequest
│   └── Models/ (User.php, Catatan.php)
├── database/migrations/ (users, personal_access_tokens, catatan)
├── routes/api.php
└── .env.example
```

`routes/api.php` (acuan):
```php
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profil', [AuthController::class, 'profil']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/catatan', [CatatanController::class, 'index']);
    Route::post('/catatan', [CatatanController::class, 'store']);
});
```

---

## 5. Spesifikasi Frontend (Project Laravel Terpisah)

### 5.1 Halaman & Route

| Method | Path | Halaman/Aksi | Akses |
|---|---|---|---|
| GET | /register | Form register: nama, email, password, konfirmasi | Tamu |
| POST | /register | Kirim ke API register | Tamu |
| GET | /login | Form login: email, password | Tamu |
| POST | /login | Kirim ke API login, simpan token di session | Tamu |
| GET | /dashboard | Nama akun, daftar catatan, form judul/isi, tombol Logout | Login |
| POST | /catatan | Kirim catatan baru ke API | Login |
| POST | /logout | Panggil API logout, hapus session | Login |

`GET /` mengarahkan ke `/dashboard` (jika punya token di session) atau `/login`.

### 5.2 Alur Pengguna
1. **Register** berhasil -> redirect ke **Login** dengan pesan sukses.
2. **Login** berhasil -> token disimpan di `session('api_token')` -> redirect **Dashboard**.
3. **Dashboard** memuat nama akun (dari `/api/profil`) dan daftar catatan (dari `/api/catatan`).
4. Tambah catatan -> redirect kembali ke Dashboard -> catatan baru **muncul di daftar**.
5. **Logout** -> API cabut token -> session dibersihkan -> redirect Login.
6. Setelah logout, membuka `/dashboard` -> diarahkan ke **Login** kembali.

### 5.3 Aturan Frontend
- Controller memakai `Http::withHeaders(['Accept' => 'application/json'])`, untuk route terlindungi tambahkan `->withToken(session('api_token'))`.
- Token **hanya** di session server; **jangan** ditampilkan di Blade, `dd()`, flash, atau URL.
- Saat API membalas **422**: tampilkan pesan error dari API (`errors`) di bawah field terkait (`back()->withErrors($response->json('errors'))->withInput($request->except('password', 'password_confirmation'))`) -> **input dipertahankan kecuali password**.
- Saat login salah (401): tampilkan pesan API ("Email atau password salah.") dan pertahankan email.
- Saat API membalas **401** pada halaman terlindungi (token tidak berlaku): `session()->flush()` lalu redirect Login dengan pesan.
- Tangani API mati (`ConnectionException`): tampilkan pesan ramah ("Layanan tidak dapat dihubungi"), bukan halaman error mentah.
- Middleware custom (mis. `EnsureApiToken`): jika tidak ada `api_token` di session -> redirect `/login`. Middleware tamu: jika sudah login, `/login` & `/register` -> redirect `/dashboard`.
- Daftar hanya berisi catatan akun yang sedang login (sudah dijamin API).
- Tampilan bebas, tetapi mudah dibaca: label jelas, jarak cukup, pesan error terlihat, kontras baik.

### 5.4 Struktur Project Frontend (acuan)
```
catatan-web/
├── app/Http/
│   ├── Controllers/ (AuthController.php, DashboardController.php)
│   └── Middleware/ (EnsureApiToken.php, RedirectIfAuthenticatedApi.php)
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── auth/ (register.blade.php, login.blade.php)
│   └── dashboard.blade.php
├── routes/web.php
├── config/services.php        # 'api' => ['base_url' => env('API_BASE_URL')]
└── .env.example               # API_BASE_URL=http://127.0.0.1:8000/api
```
Session driver `file` atau `database` sudah cukup. Frontend **tidak perlu** tabel `users` sendiri (autentikasi sepenuhnya dari API).

### 5.5 Sketsa Wireframe (buat sebelum coding; gambar tangan/Figma/Excalidraw)
```
[Register]                [Login]                 [Dashboard]
Nama        [______]      Email    [______]       Halo, {nama}        [Logout]
Email       [______]      Password [______]       ---------------------------
Password    [______]      [Masuk]                 Tulis catatan
Konfirmasi  [______]      Belum punya akun?       Judul [______________]
[Daftar]                  Daftar                  Isi   [______________]
Sudah punya akun? Login                           [Simpan]
                                                  ---------------------------
                                                  Catatanku
                                                  • Judul 1 (tanggal)
                                                    isi ...
```

---

## 6. Keamanan & Kualitas

| Risiko | Mitigasi |
|---|---|
| Password bocor | Simpan hash (`Hash::make` / cast `hashed`), jangan kembalikan di respons |
| Client memalsukan pemilik catatan | `user_id` dari `$request->user()`; tidak ada di `$fillable` |
| Akses tanpa login | `auth:sanctum` pada profil, logout, catatan |
| Token terlihat | Simpan di session server; samarkan token di screenshot/laporan |
| Token tetap berlaku setelah logout | Hapus `currentAccessToken()`; uji ulang token lama -> 401 |
| Enumerasi akun | Pesan login salah sama untuk email/password |
| Kredensial ter-push | `.env` di `.gitignore`; sediakan `.env.example` |
| Respons HTML saat error | Wajib header `Accept: application/json` |

---

## 7. Kriteria Penerimaan (Acceptance Criteria)

**API**
- [ ] Register valid -> 201 tanpa token; data tersimpan, password ter-hash di DB.
- [ ] Register email duplikat / konfirmasi tidak cocok / password < 8 -> 422 dengan pesan field.
- [ ] Login benar -> 200 + token; login salah -> 401.
- [ ] Profil tanpa token / token acak -> 401; token valid -> 200.
- [ ] Logout mencabut token; token yang sama setelahnya -> 401 (dan baris token hilang dari `personal_access_tokens`).
- [ ] POST catatan valid -> 201, `user_id` = akun login walau client mengirim `user_id` lain.
- [ ] POST catatan judul kosong / > 100 karakter / isi kosong -> 422.
- [ ] GET catatan akun B tidak memuat catatan akun A.

**Frontend**
- [ ] Register -> Login -> Dashboard -> tambah catatan -> Logout berjalan penuh.
- [ ] Pesan validasi API tampil; input selain password dipertahankan.
- [ ] Token tidak tampil di layar.
- [ ] Setelah logout, `/dashboard` mengarahkan ke Login.
- [ ] Dashboard hanya menampilkan catatan akun aktif.

**Pengumpulan**
- [ ] README lengkap, `.env` tidak ter-push, repo dapat dibuka, collection Postman, laporan PDF.

---

## 8. Rencana Pengujian (Dua Akun: A dan B)

Aturan: **tulis prediksi sebelum menekan Send**. Header: `Accept: application/json`; POST JSON: `Content-Type: application/json`. Samarkan token di bukti.

| No | Skenario | Prediksi | Status Aktual | Ringkasan Respons | Bukti | Kesimpulan |
|---|---|---|---|---|---|---|
| 1a | Register valid (akun A) | 201, tanpa token | | | | |
| 1b | Register email duplikat | 422, error email | | | | |
| 1c | Register konfirmasi tidak cocok | 422, error password | | | | |
| 2a | Login benar (A) | 200 + token | | | | |
| 2b | Login salah | 401 | | | | |
| 3a | Profil tanpa token | 401 | | | | |
| 3b | Profil token acak | 401 | | | | |
| 3c | Profil token valid (A) | 200, data A | | | | |
| 4a | Tambah catatan valid (A) | 201 | | | | |
| 4b | Tambah catatan judul kosong | 422 | | | | |
| 4c | Tambah catatan judul > 100 karakter | 422 | | | | |
| 5 | Login B, lihat catatan | 200, daftar tidak memuat catatan A | | | | |
| 6a | Logout A | 200 | | | | |
| 6b | Pakai ulang token A yang sama | 401 | | | | |
| F1 | Frontend: register -> login -> tambah -> logout | Alur berhasil | | | | |
| F2 | Frontend: input invalid | Pesan API tampil, input terjaga | | | | |
| F3 | Cocokkan dengan database | Data dan hash sesuai | | | | |

Bukti database: `SELECT id, name, email, LEFT(password, 7) FROM users;`, `SELECT * FROM catatan;`, `SELECT id, tokenable_id, name FROM personal_access_tokens;` (cek baris token hilang setelah logout).

---

## 9. Rencana Pengerjaan per Fase (Prompt Vibe Coding)

Setiap fase: berikan konteks (Bagian 1-4), tempel prompt, jalankan, uji, commit.

### Fase 0: Sketsa
Gambar wireframe 3 halaman (lihat 5.5) dan alur panah register -> login -> dashboard -> logout. Tidak perlu AI.

### Fase 1: Setup API
> Buat project Laravel baru `catatan-api`, konfigurasi MySQL di `.env` (database `catatan_api`), jalankan `php artisan install:api` untuk Sanctum, pastikan `User` memakai trait `HasApiTokens`. Buat migrasi dan model `Catatan` sesuai PRD bagian 3 (tabel `catatan`, `user_id` foreign key cascade, `judul` string 100, `isi` text), relasi `User hasMany Catatan`. `user_id` tidak boleh ada di `$fillable`. Jalankan migrate.

### Fase 2: Autentikasi API
> Buat `AuthController` dengan `register`, `login`, `profil`, `logout` sesuai PRD bagian 4.2-4.5. Register tidak mengembalikan token. Login mengembalikan token Sanctum `createToken('api-token')->plainTextToken`. Logout hanya menghapus token aktif. Validasi persis seperti PRD. Pastikan semua error API berupa JSON (401 JSON untuk Unauthenticated).

### Fase 3: Catatan API
> Buat `CatatanController` dengan `index` (hanya milik `$request->user()`, terbaru dulu) dan `store` (validasi judul required|max:100, isi required; `user_id` diambil dari user login, abaikan `user_id` dari request). Daftarkan route di `routes/api.php` dengan middleware `auth:sanctum` seperti PRD 4.8.

### Fase 4: Uji Postman
> Bantu saya menyusun daftar request Postman untuk skenario tabel pengujian di PRD bagian 8, dengan environment variable `base_url` dan `token_a`, `token_b`, plus header `Accept: application/json`. Tambahkan tes sederhana (status code) pada tiap request.

Lakukan pengujian manual, isi kolom prediksi **sebelum** Send, ambil screenshot, export collection JSON.

### Fase 5: Setup Frontend
> Buat project Laravel baru `catatan-web` (terpisah). Tambahkan `API_BASE_URL` di `.env` dan `.env.example`, config di `config/services.php`. Buat layout Blade sederhana yang rapi, route dan controller untuk register, login, dashboard, tambah catatan, logout sesuai PRD bagian 5. Gunakan `Http` facade; token disimpan di `session('api_token')`, tidak boleh tampil di view.

### Fase 6: Proteksi & Penanganan Error Frontend
> Tambahkan middleware yang mengarahkan ke `/login` jika tidak ada `api_token` di session, dan mengarahkan tamu yang sudah login dari `/login`/`/register` ke `/dashboard`. Tampilkan error 422 dari API per field, pertahankan input kecuali password, tangani 401 (flush session, redirect login) dan `ConnectionException`.

### Fase 7: Uji Frontend, README, Laporan
- Uji alur penuh di browser, ambil screenshot, cocokkan dengan database.
- Tulis README untuk kedua project (lihat Bagian 10).
- Susun laporan PDF (Bagian 11).
- Push ke GitHub; cek `.env` tidak ikut (`git ls-files | grep .env`).

### Tips Prompt Debugging
> Berikut error saat saya `[aksi]`: `[tempel error lengkap]`. File terkait: `[tempel kode]`. Jelaskan penyebabnya dulu, lalu beri perbaikan minimal.

---

## 10. Template README (untuk masing-masing project)

```markdown
# Catatan Belajarku - [API / Frontend]

## Deskripsi
Singkat tentang project ini.

## Prasyarat
PHP >= (sesuai Laravel), Composer, MySQL.

## Instalasi
git clone <url-repo>
cd <folder>
composer install
cp .env.example .env
php artisan key:generate
# atur DB_* di .env (API) / API_BASE_URL (Frontend)
php artisan migrate        # hanya API

## Menjalankan
API:      php artisan serve            -> http://127.0.0.1:8000
Frontend: php artisan serve --port=8001 -> http://127.0.0.1:8001
(Jalankan API terlebih dahulu.)

## Alamat API
Base URL: http://127.0.0.1:8000/api
Endpoint: POST /register, POST /login, GET /profil, POST /logout, GET /catatan, POST /catatan

## Catatan
Header wajib: Accept: application/json. Jangan commit .env.
```

---

## 11. Kerangka Laporan PDF

1. **Identitas**: nama, kelas, tanggal.
2. **Sketsa** wireframe.
3. **Tabel uji** (Bagian 8) lengkap: skenario, prediksi, status aktual, ringkasan respons, bukti, kesimpulan.
4. **Screenshot**: Postman (token disamarkan), frontend (register, login, dashboard, pesan validasi), database.
5. **Jawaban analisis** (singkat, sertakan satu contoh dari hasil ujimu):
   1. Apa perbedaan register dan login?
   2. Mengapa `user_id` catatan harus ditentukan server dari akun aktif?
   3. Bukti apa yang menunjukkan logout benar-benar mencabut akses?
6. **Tautan repository** API dan frontend.

### Petunjuk Jawaban Analisis (kerangka berpikir; tulis dengan kata sendiri)
- **Register vs login:** register membuat identitas baru (data akun tersimpan, tanpa token); login membuktikan identitas yang sudah ada dan menghasilkan token. Contoh: uji 1a (201 tanpa token) vs 2a (200 dengan token).
- **user_id dari server:** jika client boleh menentukan `user_id`, akun lain bisa menulis atas nama orang lain. Server mempercayai token, bukan data kiriman. Contoh: kirim `user_id` akun lain pada POST catatan, lalu tunjukkan di database bahwa `user_id` tetap akun pemilik token.
- **Bukti logout:** token yang sama sebelum logout -> 200, sesudah logout -> 401, dan baris token hilang dari `personal_access_tokens`. Contoh: uji 6a dan 6b.

---

## 12. Checklist Pengumpulan

- [ ] Repository GitHub API (publik/akses guru)
- [ ] Repository GitHub Frontend
- [ ] Collection Postman (`.json`)
- [ ] Laporan PDF (tabel uji, screenshot, jawaban analisis)
- [ ] README kedua project (instalasi, alamat API, cara menjalankan)
- [ ] `.env` dan kredensial asli **tidak** ter-push
- [ ] Token disamarkan pada semua screenshot/bukti

---

## 13. Pengembangan Lanjutan (Opsional, Setelah Semua Wajib Selesai)
- Edit dan hapus catatan (cek kepemilikan via policy; akun lain -> 404/403).
- Pagination dan pencarian catatan.
- Rate limiting pada `/login` (`throttle`).
- Test otomatis dengan Pest/PHPUnit (Feature test untuk alur auth dan kepemilikan catatan).
- Token dengan masa kedaluwarsa (`expiration` di `config/sanctum.php`).