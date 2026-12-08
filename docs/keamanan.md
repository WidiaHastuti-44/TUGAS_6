# Catatan Keamanan SIKA

Dokumen ini menjelaskan upaya keamanan sederhana yang diterapkan dalam proyek SIKA, agar data tidak mudah bocor atau disalahgunakan.

## 1. File Konfigurasi Tidak Diunggah
File `config/database.php` berisi informasi sensitif seperti username dan password database. Oleh karena itu, file tersebut tidak boleh diunggah ke Github atau dibagikan ke publik.

Sebagai gantinya, disediakan file `config/database.example.php` yang hanya berisi contoh format konfigurasi tanpa password asli. Hal ini diatur melalui file `.gitignore`.

## 2. Validasi Input
Setiap data yang dimasukkan melalui formulir harus diperiksa terlebih dahulu sebelum disimpan ke database. Tujuannya adalah untuk mencegah data kosong, data yang tidak sesuai format, dan mencegah terjadinya kesalahan dalam penyimpanan.

## 3. Pembatasan Akses File
Hanya file yang memang dibutuhkan pengguna yang dapat diakses melalui browser, seperti file yang ada di folder `mahasiswa/` dan `assets/`. File konfigurasi dan dokumentasi tidak ditujukan untuk diakses langsung oleh pengguna umum.

## 4. Pengembangan Selanjutnya
Untuk pengembangan lebih lanjut, disarankan untuk menambahkan sistem login, pembatasan hak akses pengguna, dan penggunaan prepared statement agar lebih aman dari serangan SQL Injection.