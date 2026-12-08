# Dokumentasi Pengujian SIKA

Pengujian dilakukan untuk memastikan semua fitur dalam aplikasi SIKA berjalan dengan baik dan sesuai dengan yang diharapkan.

## Alat Pengujian
- Browser Google Chrome
- XAMPP (Apache dan MySQL)
- phpMyAdmin

## Langkah Pengujian

### 1. Pengujian Menampilkan Data
- Buka alamat `http://localhost/SIKA/mahasiswa/`
- Hasil yang diharapkan: Tabel data mahasiswa muncul dengan lengkap dan tampilan rapi.

### 2. Pengujian Menambah Data
- Klik tombol Tambah.
- Isi semua kolom pada formulir, lalu klik Simpan.
- Hasil yang diharapkan: Data baru muncul di tabel dan tersimpan di database.

### 3. Pengujian Mengubah Data
- Klik tombol Edit pada salah satu data.
- Ubah nama atau jurusan, lalu klik Simpan.
- Hasil yang diharapkan: Data yang diubah sudah berubah di tabel dan di database.

### 4. Pengujian Menghapus Data
- Klik tombol Hapus pada salah satu data.
- Hasil yang diharapkan: Data tersebut hilang dari tabel dan dari database.

## Hasil Pengujian
Semua fitur utama, yaitu tampil, tambah, edit, dan hapus, telah berhasil diuji dan berjalan dengan baik tanpa terjadi error.