# SIKA - Sistem Informasi Akademik

SIKA adalah aplikasi web sederhana yang dibuat untuk membantu pengelolaan data mahasiswa secara digital. Sebelumnya, data mahasiswa sering dicatat secara manual dan tersebar, sehingga sulit untuk dicari, diubah, dan diperbarui. Melalui aplikasi ini, proses pengelolaan data menjadi lebih cepat, rapi, dan terpusat dalam satu tempat.

Aplikasi ini dibuat menggunakan PHP Native dan MySQL, dengan tujuan sebagai media pembelajaran dasar dalam pembuatan aplikasi web berbasis database.

## Fitur Utama

1.  **Menampilkan Data Mahasiswa**
    Menampilkan seluruh data mahasiswa yang tersimpan di database dalam bentuk tabel, agar mudah dibaca dan dicari.

2.  **Menambah Data Mahasiswa**
    Digunakan untuk menambahkan data mahasiswa baru, seperti NIM, nama, jurusan, dan angkatan melalui formulir.

3.  **Mengubah Data Mahasiswa**
    Digunakan untuk memperbaiki data mahasiswa yang sudah ada apabila terjadi kesalahan penulisan atau perubahan data.

4.  **Menghapus Data Mahasiswa**
    Digunakan untuk menghapus data mahasiswa yang sudah tidak diperlukan lagi, misalnya karena sudah lulus atau mengundurkan diri.

## Struktur Folder

- `config/` : Berisi file koneksi ke database.
- `mahasiswa/` : Berisi halaman utama CRUD (index, tambah, edit, hapus).
- `assets/css/` : Berisi file style.css untuk tampilan.
- `database/` : Berisi file sika.sql sebagai backup database.
- `docs/` : Berisi dokumentasi keamanan dan pengujian.
- `README.md` : Penjelasan umum tentang proyek ini.

## Cara Menjalankan Aplikasi

1.  Pastikan XAMPP sudah terinstall dan Apache serta MySQL sudah berjalan.
2.  Salin folder proyek `SIKA` ke dalam folder `htdocs` pada XAMPP.
3.  Buka phpMyAdmin melalui browser di `http://localhost/phpmyadmin`.
4.  Buat database baru dengan nama `sika`.
5.  Pilih database `sika`, klik menu Import, lalu pilih file `database/sika.sql`.
6.  Salin file `config/database.example.php` menjadi `config/database.php`, lalu sesuaikan username dan password MySQL jika diperlukan.
7.  Buka aplikasi di browser melalui alamat `http://localhost/SIKA/mahasiswa/`.

## Teknologi yang Digunakan

- PHP Native sebagai bahasa pemrograman utama.
- MySQL sebagai tempat penyimpanan data.
- HTML sebagai struktur halaman web.
- CSS sebagai pengatur tampilan halaman.
- XAMPP sebagai server lokal.

## Penulis

Proyek ini dibuat sebagai tugas pembelajaran dasar pemrograman web.