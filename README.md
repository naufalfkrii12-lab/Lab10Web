# Lab10Web — PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: class & object, class library (Form, Database),
aplikasi modular dengan front controller, routing whitelist, halaman 404, dan URL rewrite.

## Kebutuhan Perangkat
- PHP 8.0+ (ekstensi `mysqli` dan `mysqlnd`), Apache dengan `mod_rewrite`
- MySQL/MariaDB
- XAMPP atau Laragon, browser, Visual Studio Code

## Instalasi
1. Ekstrak folder `lab10_php_oop` ke docroot (`htdocs` di XAMPP / `www` di Laragon).
2. Jalankan Apache dan MySQL.
3. Impor database: buka phpMyAdmin → tab **Import** → pilih `database.sql`
   (atau jalankan `mysql -u root < database.sql`).
4. Sesuaikan `config.php` bila perlu.
5. Buka `http://localhost/lab10_php_oop/`.

## Konfigurasi Database
Edit `config.php`:

| Kunci      | Default           | Keterangan                                   |
|------------|-------------------|----------------------------------------------|
| host       | localhost         | Host MySQL                                   |
| username   | root              | User MySQL                                   |
| password   | (kosong)          | Password MySQL                               |
| db_name    | latihan_oop       | Nama database                                |
| base_url   | /lab10_php_oop    | Path folder project di web server            |

Jika nama folder berbeda, ubah juga `RewriteBase` di `.htaccess` dan `base_url` di `config.php`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess            # URL rewrite ke index.php
├── config.php           # Konfigurasi database & base_url
├── database.sql         # Skema + data contoh
├── index.php            # Front controller + router (whitelist)
├── class/
│   ├── Form.php         # Class library Form dinamis
│   └── Database.php     # Class library Database (prepared statement)
├── module/
│   ├── artikel/         # index, tambah, ubah, hapus (+ _form.php bersama)
│   └── kategori/        # index, tambah, ubah, hapus (+ _form.php bersama)
├── template/            # header, sidebar, footer
├── assets/css/style.css
├── mobil.php                # Praktik class Mobil
├── latihan1_mahasiswa.php   # Latihan 1
├── latihan_produk.php       # Pengayaan A
├── form_input.php, simpan.php   # Latihan 2 (Form + penerima POST)
├── test_koneksi.php         # Latihan 3 (uji koneksi)
└── user_input.php           # Integrasi Form + Database (Bagian 6)
```

## Daftar Route
| URL                                   | Fungsi                         |
|---------------------------------------|--------------------------------|
| `/lab10_php_oop/` atau `/artikel/index` | Daftar artikel               |
| `/artikel/tambah`                     | Form tambah artikel            |
| `/artikel/ubah?id=N`                  | Form ubah artikel              |
| `/artikel/hapus` (POST)               | Hapus artikel                  |
| `/kategori/index`                     | Daftar kategori                |
| `/kategori/tambah`                    | Form tambah kategori           |
| `/kategori/ubah?id=N`                 | Form ubah kategori             |
| `/kategori/hapus` (POST)              | Hapus kategori                 |
| route lain                            | Halaman 404                    |

## Langkah Pengujian
1. Buka `mobil.php`, `latihan1_mahasiswa.php`, `latihan_produk.php` → object independen.
2. Buka `form_input.php`, isi semua jenis input (centang beberapa hobi) → cek `simpan.php`.
3. Buka `test_koneksi.php` → "Koneksi database berhasil."
4. Buka `user_input.php` → tambah dan hapus user; coba email ganda dan input berisi tanda kutip (`O'Brien`).
5. Routing: `/artikel/index`, `/artikel/tambah`, `/artikel/ubah?id=1` harus tampil.
6. `/admin/rahasia` dan `/artikel/tidakada` harus menampilkan **404**.
7. CRUD artikel & kategori: tambah, ubah, hapus; kosongkan field wajib → pesan error tanpa menghilangkan input.

## Catatan Keamanan
- Semua query berinput memakai prepared statement; nama tabel di-whitelist, nama kolom divalidasi.
- Output di-escape dengan `htmlspecialchars`.
- Router memakai whitelist route (tidak membentuk path file dari URL).
- Form ubah/tambah/hapus memakai token CSRF berbasis session.

## Kendala dan Solusi
| Kendala | Solusi |
|---------|--------|
| URL cantik tidak terbaca (404 Apache) | Aktifkan `mod_rewrite`, set `AllowOverride All`, cocokkan `RewriteBase` |
| `Class not found` | Gunakan `require_once` dengan `__DIR__` |
| CSS tidak tampil | Pastikan `base_url` di `config.php` sesuai nama folder |
| Koneksi gagal | Periksa `config.php` dan service MySQL |

*(Tambahkan kendala pribadi Anda di bagian ini.)*
