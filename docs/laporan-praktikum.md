# Laporan Praktikum — Catatan Belajarku

> Template ini belum berisi hasil uji atau bukti. Jalankan skenario di Postman dan browser, isi hasil nyata, samarkan token, lalu ekspor dokumen final ke PDF.

## Identitas

- Nama:
- Kelas:
- Tanggal:
- Repository:

## Sketsa dan alur

Lampirkan sketsa wireframe register, login, dashboard, serta alur register → login → dashboard → logout.

## Hasil pengujian

| Skenario | Prediksi | Status aktual | Ringkasan respons | Bukti | Kesimpulan |
|---|---|---|---|---|---|
| Register valid akun A | 201, tanpa token | | | | |
| Register email duplikat | 422, error email | | | | |
| Konfirmasi password salah | 422, error password | | | | |
| Login benar akun A | 200 + token | | | | |
| Login salah | 401 | | | | |
| Profil tanpa/token acak | 401 JSON | | | | |
| Profil token valid | 200, data pemilik | | | | |
| Simpan catatan valid | 201 | | | | |
| Judul kosong / lebih dari 100 karakter | 422 | | | | |
| Akun B membaca daftar catatan | 200, tanpa catatan A | | | | |
| Logout lalu gunakan ulang token A | 200 lalu 401 | | | | |
| Alur frontend dan input tidak valid | Berjalan, input terjaga | | | | |

## Bukti

Lampirkan screenshot Postman (token disamarkan), register, login, dashboard kosong dan terisi, error validasi, serta database. Jangan sertakan `.env` atau kredensial asli.

## Analisis

1. **Perbedaan register dan login:** Register membuat akun baru dan tidak memberi token. Login memeriksa akun yang sudah ada dan memberi token jika kredensial cocok. Cocokkan dengan hasil register dan login di atas.
2. **Mengapa server menentukan `user_id`:** Jika client bebas mengirim pemilik catatan, ia dapat mencoba menulis atas nama akun lain. API memakai user dari token aktif; tunjukkan hasil uji yang mengirim `user_id` berbeda.
3. **Bukti logout mencabut akses:** Gunakan token yang sama untuk meminta profil sebelum dan sesudah logout. Hasil yang diharapkan 200 lalu 401, dan baris token terkait hilang dari `personal_access_tokens`.

## Tautan repository

- API:
- Frontend:
