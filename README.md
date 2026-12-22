# Lab10 PHP OOP: Praktikum 12 (REST API dan Fetch)

# Nama : Rifki Ade Tia
# Nim : 312510334
# Kelas : I253C

Aplikasi artikel PHP modular yang dilengkapi REST API berformat JSON, Fetch API (AJAX), login session, dan token CSRF.

## Cara Menjalankan
1. Salin folder `lab10_php_oop` ke `C:\xampp\htdocs`.
2. Jalankan **Apache** dan **MySQL** di XAMPP.
3. Di phpMyAdmin, import `database.sql`, lalu `praktikum12.sql`.
4. Sesuaikan `config.php` bila username/password MySQL berbeda.
5. Buka http://localhost/lab10_php_oop/auth/login

Akun uji (hanya untuk latihan lokal): `admin` / `admin123`

## Struktur Utama
```
api/artikel.php              endpoint REST API
assets/js/artikel-api.js     Fetch/AJAX
class/Database.php           koneksi dan query
module/artikel/              CRUD artikel dan halaman demo API
module/auth/                 login dan logout
index.php                    routing dan proteksi halaman
praktikum12.sql              tabel akun
```

## Halaman
| URL (awali `http://localhost/lab10_php_oop`) | Fungsi | Wajib login |
|---|---|---|
| `/auth/login` | Login | tidak |
| `/artikel/index` | Daftar artikel | tidak |
| `/artikel/tambah` | Tambah artikel | ya |
| `/artikel/ubah?id=1` | Ubah artikel | ya |
| `/artikel/api-demo` | Demo Fetch | ya |

## Endpoint API
URL: `http://localhost/lab10_php_oop/api/artikel.php`

| Method | Parameter | Fungsi | Sukses | Autentikasi |
|---|---|---|---|---|
| GET | - | Ambil semua artikel | 200 | tidak |
| POST | - | Tambah artikel | 201 | login + CSRF |
| PUT | `?id=1` | Ganti artikel | 200 | login + CSRF |
| PATCH | `?id=1` | Ubah sebagian | 200 | login + CSRF |
| DELETE | `?id=1` | Hapus artikel | 200 | login + CSRF |

## Format Request
Header untuk method selain GET: cookie session dan `X-CSRF-Token`. Body memakai `Content-Type: application/json`.

```json
{
  "judul": "Belajar API",
  "kategori": "Tutorial",
  "status": "publish",
  "tag": ["php", "web"],
  "isi": "Isi artikel"
}
```

- `judul` (maksimal 150 karakter) dan `isi` wajib diisi.
- `kategori`: Berita, Tutorial, Opini. `status`: draft, publish. `tag`: php, oop, mysql, web.
- Saat POST, `kategori` (Berita), `status` (draft), dan `tag` (kosong) boleh tidak dikirim.
- PUT sebaiknya mengirim semua field. `tag` yang tidak dikirim akan dikosongkan.

## Format Response
GET:
```json
{"success": true, "data": [{"id": "1", "judul": "Belajar API", "kategori": "Tutorial",
  "status": "publish", "tag": "php,web", "isi": "Isi artikel", "created_at": "2026-12-23 01:50:00"}]}
```
POST berhasil:
```json
{"success": true, "message": "Artikel berhasil ditambahkan"}
```
Gagal:
```json
{"success": false, "message": "Silakan login terlebih dahulu"}
```

| Status | Arti |
|---|---|
| 400 | Input atau ID tidak valid |
| 401 | Belum login |
| 403 | Token CSRF tidak valid |
| 404 | Artikel tidak ditemukan |
| 405 | Method tidak didukung |
| 500 | Kesalahan server |

## Keamanan
Prepared statement untuk input pengguna, password disimpan sebagai hash, validasi di server, token CSRF, dan tampilan data memakai `textContent`.

Keterbatasan: belum ada pembagian role, dan GET bersifat publik termasuk artikel draft.

## Bukti Pengujian
Tambahkan screenshot berikut:
- [ ] Import database
- [ ] JSON endpoint (GET)
- [ ] Network tab: POST 201
- [ ] Data tersimpan di phpMyAdmin
- [ ] POST tanpa login (401)
- [ ] POST input kosong (400)

## Kendala dan Debugging
_Isi sesuai pengalaman saat menjalankan project._
