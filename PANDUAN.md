# Panduan: Register, Login, dan CRUD Dashboard Admin DistribuMart

## 0. Persiapan (sekali saja)

1. Pasang **XAMPP** (atau Laragon), lalu nyalakan **Apache** dan **MySQL**.
2. Salin folder `Web_Distribumart` ke `C:\xampp\htdocs\` (Laragon: `C:\laragon\www\`).
3. Buka `http://localhost/phpmyadmin` > tab **SQL** > tempel isi file `database.sql` > klik **Go**.
   Ini membuat database `distribumart` dengan tabel `users` dan `produk`, satu akun admin, dan 4 contoh produk.
4. Jika password MySQL Anda bukan kosong, ubah 4 baris di `koneksi.php`.
5. Buka `http://localhost/Web_Distribumart/login.php`.

Akun admin awal: `admin@distribumart.id` / `admin12345` (ganti setelah praktik).

## 1. Cara kerja register dan login

Alurnya:

```
register.php  --(INSERT, password di-hash)-->  tabel users
login.php     --(SELECT + password_verify)-->  $_SESSION  -->  admin/index.php atau dashboard.php
```

Konsep yang dipakai, dan boleh Anda jelaskan saat presentasi:

| Konsep | Di mana | Fungsinya |
|---|---|---|
| `PDO` + prepared statement (`?`) | semua query | Mencegah SQL injection |
| `password_hash()` / `password_verify()` | register / login | Password tidak pernah disimpan polos |
| `session_regenerate_id(true)` | login.php | Mencegah session fixation |
| `role` (`admin` / `mitra`) | tabel users, `admin/_auth.php` | Hanya admin yang boleh buka `/admin` |
| `e()` = `htmlspecialchars` | semua output | Mencegah XSS |
| Token CSRF | form tambah, edit, hapus | Mencegah form dikirim dari situs lain |

Perubahan pada file lama Anda:

- `register.php`: validasi lengkap, cek email/WhatsApp ganda, simpan ke database, lalu arahkan ke login dengan pesan sukses. Link `login.html` diperbaiki menjadi `login.php`.
- `login.php`: cek ke database (boleh pakai email **atau** nomor HP), arahkan admin ke `admin/index.php` dan mitra ke `dashboard.php`. Link `register.html` diperbaiki menjadi `register.php`, tanda ``` yang tidak sengaja ada di akhir file dihapus, dan kotak "akun demo" dihapus karena tidak aman menampilkan password.
- `dashboard.php`: pengecekan login memakai `user_id`.

### Uji coba (centang satu per satu)

- [ ] Daftar dengan password kurang dari 8 karakter: muncul pesan error.
- [ ] Daftar dengan data benar: pindah ke login dengan pesan hijau.
- [ ] Daftar ulang dengan email yang sama: ditolak.
- [ ] Login dengan password salah: ditolak.
- [ ] Login akun mitra: masuk `dashboard.php`. Coba buka `/admin/index.php`: muncul "Akses ditolak".
- [ ] Login akun admin: masuk `/admin/index.php`.
- [ ] Buka `/admin/index.php` tanpa login: dikembalikan ke login.
- [ ] Buka phpMyAdmin > tabel `users`: kolom `password_hash` berisi teks acak `$2y$...`, bukan password asli.

## 2. CRUD yang dipilih: Produk

| Operasi | File | Keterangan |
|---|---|---|
| **C**reate | `admin/produk_form.php` | Form kosong, lalu `INSERT` |
| **R**ead | `admin/produk.php` | Tabel + pencarian + filter kategori + pagination |
| **U**pdate | `admin/produk_form.php?id=3` | Form yang sama, terisi data lama, lalu `UPDATE` |
| **D**elete | `admin/produk_hapus.php` | Hanya menerima POST + CSRF, ada konfirmasi `confirm()` |

Satu form dipakai untuk Create dan Update. Pembedanya hanya variabel `$edit` (ada `id` atau tidak).

### Uji coba CRUD

- [ ] Tambah produk dengan kolom kosong: pesan error merah muncul di tiap kolom.
- [ ] Tambah produk benar: muncul di tabel, ada pesan hijau.
- [ ] Klik **Edit**, ubah harga, simpan: harga di tabel berubah.
- [ ] Klik **Hapus**, pilih OK: baris hilang.
- [ ] Isi stok kurang dari atau sama dengan batas minimum: produk muncul di "Stok Menipis" pada dashboard.
- [ ] Cari "beras": hanya produk beras yang tampil.

## 3. Peta file

```
Web_Distribumart/
├─ database.sql        <- jalankan sekali di phpMyAdmin
├─ koneksi.php         <- koneksi database (PDO)
├─ helper.php          <- e(), rupiah(), flash, CSRF
├─ register.php        <- diubah
├─ login.php           <- diubah
├─ logout.php          <- tetap
├─ dashboard.php       <- dashboard mitra (tetap, guard diubah)
└─ admin/
   ├─ admin.css        <- gaya sesuai desain (navy, biru, hijau)
   ├─ _auth.php        <- penjaga: wajib login + role admin
   ├─ _layout.php      <- sidebar + header (dipakai semua halaman admin)
   ├─ index.php        <- Dashboard (angka dari database)
   ├─ produk.php       <- READ
   ├─ produk_form.php  <- CREATE + UPDATE
   └─ produk_hapus.php <- DELETE
```

## 4. Menambah halaman admin lain (pola yang sama)

Menu Pesanan, Mitra Warung, dan lainnya di sidebar masih abu-abu. Untuk membuat satu halaman, misalnya `admin/pelanggan.php`:

1. Salin `produk.php` menjadi `pelanggan.php`.
2. Ganti query ke `SELECT ... FROM users WHERE role='mitra'` dan sesuaikan kolom tabel.
3. Di `_layout.php`, ubah `null` pada menu "Mitra Warung" menjadi `"pelanggan.php"`.
4. Tampilannya mengikuti desain di kanvas (kelas CSS `.card`, `.tbl`, `.badge` sudah tersedia di `admin.css`).

Urutan yang disarankan: Mitra Warung (read-only), Pesanan, Transaksi, Laporan.

## 5. Masalah yang sering muncul

| Gejala | Penyebab | Solusi |
|---|---|---|
| "Koneksi database gagal" | MySQL belum menyala / nama DB salah | Nyalakan MySQL di XAMPP, cek `koneksi.php` |
| Halaman putih | Error PHP tersembunyi | Aktifkan `display_errors` di `php.ini` |
| Login selalu salah | Akun dibuat sebelum memakai hash | Daftar ulang lewat `register.php` |
| CSS admin tidak muncul | Salah folder | Pastikan `admin/admin.css` ada |
| "Permintaan tidak valid" saat hapus | Sesi habis | Muat ulang halaman, coba lagi |
