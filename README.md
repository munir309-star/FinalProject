# Toko Sembako Munir - UAS Pemrograman Web Dasar

Pengembangan dari mini project UTS menjadi aplikasi web dinamis
(HTML5, CSS3, JavaScript, PHP Native, MySQL). Tanpa framework PHP dan tanpa Bootstrap/Tailwind.

## Cara menjalankan (XAMPP / Laragon)
1. Salin folder `sembako-munir` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan Apache dan MySQL.
3. Buka phpMyAdmin > tab **Import** > pilih `database.sql` > **Go**
   (otomatis membuat database `toko_sembako_munir`).
4. Jika user/password MySQL berbeda, ubah `config/koneksi.php`.
5. Buka `http://localhost/sembako-munir/`

**Login admin:** `http://localhost/sembako-munir/admin/login.php`
Username `admin` | Password `admin123`

## Struktur folder
```
sembako-munir/
├── index.php, tentang.php, produk.php, detail.php, kontak.php   (halaman visitor)
├── admin/
│   ├── login.php, logout.php
│   ├── index.php            (dashboard)
│   ├── produk.php           (daftar produk)
│   ├── produk_form.php      (tambah & ubah)
│   ├── produk_hapus.php     (hapus)
│   ├── pesan.php            (pesan masuk dari visitor)
│   └── includes/            (header & footer admin)
├── includes/                (header & footer visitor)
├── config/                  (koneksi.php, helpers.php)
├── assets/                  (css, js, img)
├── uploads/                 (foto produk)
└── database.sql
```

## Kesesuaian dengan ketentuan UAS
| Ketentuan | Implementasi |
|---|---|
| CRUD minimal 1 tabel | Tabel `produk` (lihat, tambah, ubah, hapus) |
| Min. 3 halaman visitor | Beranda, Tentang Kami, Produk, Detail Produk, Kontak |
| Min. 3 halaman admin | Dashboard, Kelola Produk, Form Produk, Pesan Masuk |
| Login admin, visitor tanpa login | `admin/login.php`; halaman visitor terbuka |
| Pembatasan hak akses | `require_admin()` di semua halaman admin |
| Password tidak plaintext | `password_hash()` / `password_verify()` |
| Hapus/ubah hanya admin | Aksi lewat POST + token CSRF + cek sesi admin |
| Input divalidasi & aman | Validasi server, prepared statement, `htmlspecialchars`, validasi upload |
| Responsif | Media query + menu hamburger |
| Info dipublikasikan admin | Kolom `tampil`: hanya produk berstatus Tampil yang muncul ke visitor |

## Catatan keamanan
- Semua query memakai prepared statement (mencegah SQL injection).
- Semua output di-escape dengan `e()` (mencegah XSS).
- Form memakai token CSRF; login punya batas percobaan (5x gagal, tunggu 1 menit).
- Upload gambar dicek tipe asli file (bukan hanya ekstensi), maks. 2 MB, nama file diacak.
- Folder `config/`, `includes/`, dan `uploads/` dilindungi lewat `.htaccess`.
- Ganti password admin sebelum dipakai sungguhan.
