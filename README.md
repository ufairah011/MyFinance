## Persiapan Hosting

1. Siapkan hosting yang mendukung PHP dan MySQL.
2. Buat database MySQL melalui panel hosting.
3. Import database menggunakan phpMyAdmin.
4. Upload seluruh file aplikasi ke direktori website.
5. Salin `config/Database.example.php` menjadi `config/Database.php`.
6. Isi nama database, username, dan password sesuai informasi hosting.
7. Pastikan folder `config` tidak dapat diakses langsung melalui browser.
8. Aktifkan SSL/HTTPS.
9. Buka alamat website untuk menjalankan MyFinance.

## Catatan Keamanan

- Jangan mengunggah konfigurasi database yang berisi password asli.
- Jangan menghapus file `.htaccess`.
- Gunakan password database yang kuat.
- Gunakan koneksi HTTPS pada website hosting.
- Lakukan backup database secara berkala.
