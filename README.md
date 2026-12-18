# Sukabumi Serangkai CafeRoute ☕

**Aplikasi Rekomendasi Cafe dan Perencanaan Rute Cafe Hopping di Sukabumi**

## 1. Deskripsi Project

Sukabumi Serangkai CafeRoute merupakan aplikasi berbasis web yang dirancang untuk membantu pengguna menemukan cafe di wilayah Sukabumi serta merencanakan perjalanan cafe hopping dengan lebih mudah.

Aplikasi ini menyediakan informasi cafe, fasilitas yang tersedia, pencarian cafe berdasarkan nama atau area, serta rekomendasi urutan perjalanan menggunakan algoritma A*.

Dengan aplikasi ini, pengguna dapat mencari tempat untuk bersantai, bekerja (Work From Cafe), maupun mengunjungi beberapa cafe dalam satu perjalanan.

## 2. Fitur Aplikasi

### Beranda
- Menampilkan halaman utama aplikasi.
- Menampilkan informasi dan fitur unggulan.
- Menampilkan beberapa cafe pilihan.

### Jelajahi Cafe
- Menampilkan daftar cafe.
- Mencari cafe berdasarkan nama atau area.
- Memfilter cafe yang cocok untuk Work From Cafe (WFC).
- Menampilkan informasi fasilitas cafe.

### Detail Cafe
- Menampilkan nama dan kategori cafe.
- Menampilkan alamat dan deskripsi.
- Menampilkan kisaran harga.
- Menampilkan fasilitas WiFi dan stopkontak.
- Menampilkan jam operasional dan koordinat lokasi.

### Rencanakan Rute
- Memilih lokasi awal perjalanan.
- Memilih satu atau beberapa cafe tujuan.
- Menghitung rekomendasi urutan kunjungan menggunakan algoritma A*.
- Menampilkan estimasi total jarak perjalanan.
- Menampilkan peta dan titik lokasi cafe.
- Menyediakan fitur cetak rute.

### Admin
- Mengelola data cafe.
- Menambahkan data cafe.
- Mengedit data cafe.
- Menghapus atau menonaktifkan data cafe.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| MySQL | Database aplikasi |
| HTML | Struktur halaman web |
| CSS | Mengatur tampilan aplikasi |
| JavaScript | Interaksi pada halaman web |
| Leaflet.js | Menampilkan peta |
| OpenStreetMap | Sumber peta |
| Algoritma A* | Rekomendasi urutan perjalanan |

## 4. Struktur Folder

```text
Sukabumi_Serangkai_CafeRoute/
│
├── admin/
│   └── index.php
│
├── assets/
│   ├── app.js
│   └── style.css
│
├── config/
│   └── database.php
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── functions.php
│
├── index.php
├── cafes.php
├── detail.php
├── route.php
│
├── database.sql
└── README.md
```

## 5. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- PHP.
- MySQL atau MariaDB.
- Apache Web Server.
- Laragon atau XAMPP.
- Web browser seperti Google Chrome.

## 6. Cara Instalasi

1. Download atau salin folder project.
2. Letakkan folder `Sukabumi_Serangkai_CafeRoute` ke dalam direktori:

   `C:\laragon\www\`

3. Buka aplikasi Laragon.
4. Jalankan Apache dan MySQL dengan menekan tombol **Start All**.
5. Buka phpMyAdmin melalui browser.
6. Buat database dengan nama:

   `sukabumi_serangkai_caferoute`

7. Pilih database tersebut.
8. Import file `database.sql` ke dalam database.
9. Buka file `config/database.php`.
10. Sesuaikan konfigurasi database dengan pengaturan MySQL di komputer.

## 7. Konfigurasi Database

Pastikan konfigurasi pada `config/database.php` menggunakan nama database yang sesuai.

Contoh konfigurasi:

```php
<?php
$host = 'localhost';
$db = 'sukabumi_serangkai_caferoute';
$user = 'root';
$pass = '';

$pdo = new PDO(
    "mysql:host=$host;dbname=$db;charset=utf8mb4",
    $user,
    $pass
);
```

Sesuaikan username dan password database jika berbeda.

## 8. Cara Menjalankan Aplikasi

Setelah Apache dan MySQL aktif, buka browser dan akses:

```text
http://localhost/Sukabumi_Serangkai_CafeRoute/
```

Halaman utama aplikasi akan ditampilkan.

## 9. Algoritma yang Digunakan

Aplikasi menggunakan algoritma A* untuk membantu menentukan urutan perjalanan menuju cafe yang dipilih.

Algoritma A* memanfaatkan:
- **g(n):** Biaya perjalanan dari titik awal menuju titik saat ini.
- **h(n):** Estimasi jarak dari titik saat ini menuju tujuan.
- **f(n):** Total nilai biaya dan estimasi, yaitu g(n) + h(n).

Hasil perhitungan digunakan untuk membantu menentukan rekomendasi urutan kunjungan cafe.

**Catatan:** Estimasi jarak pada aplikasi menggunakan jarak garis lurus berdasarkan koordinat, bukan jarak jalan sebenarnya.

## 10. Catatan

- Data cafe bawaan merupakan data contoh atau demonstrasi.
- Informasi lokasi dan fasilitas perlu diverifikasi sebelum digunakan untuk perjalanan nyata.
- Aplikasi memerlukan koneksi internet untuk memuat peta dan library Leaflet dari CDN.

## 11. Pengembang

**Project:** Sukabumi Serangkai CafeRoute

**Kategori:** Aplikasi Web Rekomendasi Cafe dan Perencanaan Rute

**Wilayah:** Sukabumi, Jawa Barat

---