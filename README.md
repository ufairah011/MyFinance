# MyFinance

Aplikasi Pengelolaan Keuangan Pribadi berbasis PHP Native dan MySQL.

MyFinance membantu pengguna mencatat pemasukan, pengeluaran, mengatur anggaran, memantau tabungan, dan melihat laporan keuangan.

## Teknologi

- PHP Native
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- Git dan GitHub

## Fitur Aplikasi

1. Registrasi akun pengguna.
2. Login dan logout.
3. Dashboard ringkasan keuangan.
4. Tambah transaksi pemasukan.
5. Tambah transaksi pengeluaran.
6. Riwayat dan penghapusan transaksi.
7. Laporan keuangan.
8. Pengaturan anggaran bulanan.
9. Target tabungan dan penambahan setoran.
10. Pengaturan profil akun.
11. Pengubahan password.
12. Penghapusan akun.

## Persyaratan

Pastikan perangkat sudah memiliki:

- XAMPP.
- PHP 8.0 atau lebih baru.
- MySQL atau MariaDB.
- Browser.
- Visual Studio Code (opsional).

## Cara Instalasi

### 1. Siapkan XAMPP

1. Jalankan XAMPP Control Panel.
2. Aktifkan Apache.
3. Aktifkan MySQL.

### 2. Salin Proyek

1. Unduh atau clone repository MyFinance.
2. Letakkan folder proyek di:

   `C:\xampp\htdocs\MyFinance-main`

3. Buka folder tersebut menggunakan Visual Studio Code.

### 3. Buat Database

1. Buka browser.
2. Kunjungi `http://localhost/phpmyadmin`.
3. Buat database sesuai nama database yang digunakan pada konfigurasi lokal.
4. Pilih database tersebut.
5. Buka menu Import.
6. Pilih file `database.sql`.
7. Jalankan proses import.

### 4. Konfigurasi Database

1. Buka folder `config`.
2. Buat file `Database.php` berdasarkan `Database.example.php`.
3. Sesuaikan nama database, username, dan password MySQL dengan pengaturan XAMPP di perangkat masing-masing.

File `Database.php` berisi konfigurasi lokal dan tidak boleh diunggah ke repository.

### 5. Jalankan Aplikasi

Buka browser dan kunjungi:

`http://localhost/MyFinance-main/`

Daftarkan akun baru untuk mulai menggunakan aplikasi.

## Struktur Folder

```text
MyFinance-main/
│
├── assets/
│   └── css/
│       └── style.css
│
├── classes/
│   ├── KeuanganService.php
│   ├── Pemasukan.php
│   ├── Pengeluaran.php
│   ├── RingkasanKeuangan.php
│   ├── Transaksi.php
│   └── TransaksiInterface.php
│
├── config/
│   ├── .htaccess
│   ├── Database.example.php
│   └── Database.php
│
├── includes/
│   ├── bootstrap.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
│
├── anggaran.php
├── dashboard.php
├── database.sql
├── hapus.php
├── index.php
├── laporan.php
├── login.php
├── logout.php
├── pengaturan.php
├── register.php
├── tabungan.php
├── tambah.php
├── transaksi.php
├── .gitattributes
├── .gitignore
└── README.md
```

## Keamanan

- Password pengguna disimpan menggunakan password hashing.
- Query database menggunakan prepared statements.
- Form menggunakan perlindungan CSRF.
- Halaman pribadi hanya dapat diakses setelah login.
- Data transaksi dan keuangan dibatasi berdasarkan akun pengguna.
- Konfigurasi database lokal tidak disimpan di repository.

## Repository

GitHub: https://github.com/ufairah011/MyFinance

## Pengembang

Proyek kelompok mahasiswa Teknik Informatika.

---

**MyFinance — Kelola keuanganmu lebih mudah!**
