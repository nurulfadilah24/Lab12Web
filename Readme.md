# Praktikum 12: Autentikasi dan Session  
# Mata Kuliah: Pemrograman Web 1   
# Nama: Nurul fadilah
# NIM: 312410689

---

## Tujuan Proyek
Proyek ini dibuat dengan tujuan:
1. Mempermudah pengguna dalam mengelola [data/fitur tertentu, misal: inventaris, penjualan, peminjaman buku].
2. Menyediakan sistem yang terstruktur dan mudah digunakan, termasuk login, CRUD data, dan laporan.
3. Mengimplementasikan konsep pemrograman modern seperti OOP, modularisasi, dan penggunaan database.
4. Menjadi referensi atau bahan pembelajaran bagi mahasiswa atau developer baru.
5. Meningkatkan efisiensi kerja dan mengurangi kesalahan manual dalam pengolahan data.

## Implementasi 
1. Import database latihan_oop.sql ke MySQL:
CREATE DATABASE latihan_oop;
USE latihan_oop;

## Penggunaan
Contoh cara menggunakan aplikasi:
Buka browser dan akses http://localhost/lab11_php_oop/artikel/index
Login menggunakan akun demo:
Username: admin
Password: admin123
Coba fitur-fitur seperti tambah/lihat profil/ data
Generate laporan atau export data sesuai kebutuhan

## Teknologi yang Digunakan
Bahasa Pemrograman: Python
Database: MySQL
Framework/Library: Bootstrap 5, jQuery, Laravel/Flask/Django (sesuaikan)
Tools: VSCode, Git

## Screenshot Preview:

# Halaman Login
<img src="<img width="424" height="588" alt="login" src="https://github.com/user-attachments/assets/4f18f332-e92a-4beb-81c9-b4c47f44f4a2" />



Fungsi:
- Halaman ini adalah gerbang masuk aplikasi.
- Form login biasanya memiliki:
- Username/email
- Password
- Tombol Login
- Sistem akan memeriksa data di database dan membuat session untuk autentikasi.

Tujuan: Menjamin bahwa hanya pengguna yang terdaftar yang dapat mengakses fitur aplikasi, meningkatkan keamanan sistem.

# Halaman Data Artikel 
<img src="<img width="627" height="583" alt="halaman_home" src="https://github.com/user-attachments/assets/85d8dc28-d5c4-4886-b373-1daf2cb623b3" />
" width="450">
>

Fungsi:
- Menampilkan daftar semua artikel yang sudah tersimpan.
- Fitur yang tersedia:
- Edit: Mengubah artikel yang sudah ada.
- Hapus: Menghapus artikel dari database.
- Filter/Search: (Jika ada) Mempermudah pencarian artikel.

Tujuan: Memberikan kontrol penuh terhadap konten, sehingga admin dapat mengelola artikel dengan mudah.

# Halaman Tambah Artikel 
<img src="<img width="661" height="574" alt="form_tambah_user" src="https://github.com/user-attachments/assets/f10ef72a-14aa-4823-906e-cf5fc15f65c5" />
" width="450">



Fungsi:
- Halaman ini digunakan untuk menambahkan artikel baru ke database.
- Terdapat form input:
- Judul Artikel: Untuk menuliskan judul artikel.
- Isi Artikel: Untuk menuliskan konten artikel.
- Tombol Simpan: Untuk menyimpan artikel ke database.

Tujuan: Memudahkan admin/user untuk memasukkan konten baru secara cepat dan terstruktur.

## Halaman Profil 
<img src="<img width="664" height="600" alt="halaman_profile" src="https://github.com/user-attachments/assets/36e2a40b-5c07-432e-855e-7392acccab3f" />
" width="450">



Fungsi:
- Menampilkan informasi akun pengguna yang sedang login.
- Informasi yang ditampilkan biasanya:
- Nama pengguna
- Email
- Username
- Foto profil
- Fitur tambahan:
- Edit Profil: Mengubah data pribadi pengguna.
- Ganti Password: Memperbarui keamanan akun.

Tujuan: Memberikan pengguna akses untuk mengelola data pribadinya dengan aman dan mudah.

## Kesimpulan

Proyek ini berhasil dibuat dengan tujuan untuk mempermudah pengelolaan data dan konten melalui sistem yang terstruktur dan aman. Dengan fitur-fitur seperti login/logout, CRUD data artikel, profil pengguna, dan laporan, pengguna dapat:
- Mengelola konten dengan mudah dan efisien.
- Menjaga keamanan data melalui autentikasi dan session.
- Memperoleh sistem yang terstruktur dan mudah dikembangkan.
Secara keseluruhan, proyek ini tidak hanya memenuhi tujuan fungsional, tetapi juga menjadi referensi pembelajaran bagi mahasiswa atau developer pemula yang ingin memahami implementasi database, OOP, dan autentikasi sederhana.
