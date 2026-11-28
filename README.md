
# Lab9Web — PHP Modular

NAMA: MAYSCELA HERLIYAWATI
NIM:312510371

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

## Update setiap program
1. Tampilan <br>
Before <br>
Pada bagian ini, hanya database yang dihasilkan tanpa gaya tampilan
<img width="943" height="471" alt="image" src="https://github.com/user-attachments/assets/0d878a88-60ff-4aad-9509-c761c1ef5e10" />

After <br> 
Setelahnya, terdapat gaya tampilan dan struktur data yang lebih baik <br>
<img width="947" height="583" alt="image" src="https://github.com/user-attachments/assets/bbea0ae9-c769-4a52-88ad-4836c6c2215c" />
<img width="943" height="681" alt="image" src="https://github.com/user-attachments/assets/50378b09-56a2-48b8-aa32-68003bd1b944" />

2. Aksi CRUD <br>
Before <br> 
4. <img width="600" height="230" alt="image" src="https://github.com/user-attachments/assets/0087029b-fee2-496c-bd69-55bdd1e8a8cc" />

After <br> 
<img width="950" height="859" alt="image" src="https://github.com/user-attachments/assets/da32fa03-2028-4b6f-8c44-c0f53d4284ab" />

Before <br>
Terdapat 3 stock HP 
<img width="914" height="688" alt="image" src="https://github.com/user-attachments/assets/8ac0e293-540c-47ea-b178-45701b15fdf3" />


After <br>
Menampilkan notifikasi konfirmasi 
<img width="944" height="608" alt="image" src="https://github.com/user-attachments/assets/0c5ff6fd-e51d-4299-9d15-02eadd5714b9" />
<img width="929" height="630" alt="image" src="https://github.com/user-attachments/assets/4d9bf952-df87-40d1-8e54-330fdc2e19d1" />


Before <br>
<img width="929" height="630" alt="image" src="https://github.com/user-attachments/assets/4d9bf952-df87-40d1-8e54-330fdc2e19d1" />

After <br>
<img width="928" height="624" alt="image" src="https://github.com/user-attachments/assets/7cf52e12-b309-4c66-b72c-cebc53dc31b2" />

Before <br>
sebelumnya tidak ada stok untuk laptop lenovo LOQ 
<img width="929" height="630" alt="image" src="https://github.com/user-attachments/assets/4d9bf952-df87-40d1-8e54-330fdc2e19d1" />

After <br> 
<img width="921" height="731" alt="image" src="https://github.com/user-attachments/assets/d7d94853-9430-4a58-bbec-44aca3243ebe" />



