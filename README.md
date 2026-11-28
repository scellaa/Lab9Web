<<<<<<< HEAD
# Lab9Web — PHP Modular

Project ini merupakan pengembangan aplikasi CRUD Data Barang dari praktikum sebelumnya dengan menerapkan modularisasi PHP.

## Teknologi
- PHP
- MySQL / MariaDB
- MySQLi
- Apache (XAMPP/Laragon)

## Database
Gunakan database `latihan1` yang sudah dipakai project sebelumnya. Tabel `data_barang` harus memiliki kolom:
- `id_barang` (primary key)
- `nama`
- `kategori`
- `harga_jual`
- `harga_beli`
- `stok`
- `gambar`

File SQL tidak disertakan karena dump database tidak diberikan. Pastikan struktur tabel sesuai dengan kolom di atas.

## Cara menjalankan
1. Salin folder `Lab9Web` ke direktori web server, misalnya `htdocs`.
2. Jalankan Apache dan MySQL.
3. Pastikan database `latihan1` dan tabel `data_barang` tersedia.
4. Periksa konfigurasi koneksi di `config/database.php`.
5. Pastikan folder `gambar` dapat ditulisi oleh web server.
6. Buka `http://localhost/Lab9Web/`.

## Daftar route
- `index.php` — Dashboard
- `index.php?page=barang/list` — Daftar barang
- `index.php?page=barang/add` — Tambah barang
- `index.php?page=barang/edit&id=1` — Ubah barang berdasarkan ID
- `index.php?page=barang/delete` — Endpoint hapus (POST saja)

## Struktur direktori
- `config/` — konfigurasi database
- `views/` — template header, footer, dashboard, dan 404
- `helpers/` — function umum, flash message, CSRF, dan upload gambar
- `modules/barang/` — fitur CRUD barang
- `assets/css/` — stylesheet
- `gambar/` — tempat penyimpanan gambar upload

## Catatan
Router menggunakan whitelist sehingga nilai parameter `page` tidak langsung dijadikan path file. Operasi tambah, ubah, dan hapus menggunakan POST serta prepared statement untuk query yang menerima input.
=======
# Lab9Web
>>>>>>> c603cdcf8a03e41d11152bd64e617fd137bf31bb
