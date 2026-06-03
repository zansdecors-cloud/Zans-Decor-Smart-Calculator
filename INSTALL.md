# Cara Menjalankan Zans Decor Smart Calculator Pro

## A. Menjalankan di cPanel / Hosting

1. Upload semua file project ke folder website, misalnya `public_html`.
2. Buka menu **MySQL Databases** di cPanel.
3. Buat database bernama `zans_decor` atau nama lain sesuai hosting.
4. Buat user database, lalu berikan hak akses **ALL PRIVILEGES** ke database tersebut.
5. Buka **phpMyAdmin**, pilih database, lalu import file `database/database.sql`.
6. Edit `config/config.php` dan sesuaikan bagian berikut jika data hosting berbeda:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
7. Buka website di browser.
8. Login awal:
   - Email: `admin@zansdecor.local`
   - Password: `admin123`
9. Setelah berhasil login, langsung ganti password dari menu **Profil**.

## B. Menjalankan di Komputer Lokal

Syarat:

- PHP 8.1 atau lebih baru.
- MySQL/MariaDB aktif.
- Extension PHP `pdo_mysql` aktif.

Langkah:

```bash
mysql -u root -p < database/database.sql
php -S 127.0.0.1:8000
```

Lalu buka:

```text
http://127.0.0.1:8000
```

## C. DOMPDF untuk Export PDF

Jika ingin export PDF asli, install DOMPDF dengan Composer:

```bash
composer install
```

Jika DOMPDF belum tersedia, halaman export tetap menghasilkan laporan HTML yang bisa dicetak ke PDF dari browser.

## D. Catatan Environment Test Saat Ini

Di environment agent ini PHP tersedia, tetapi service MySQL/MariaDB tidak tersedia. Karena itu aplikasi bisa dijalankan sampai halaman pemeriksaan koneksi database, tetapi login dan dashboard membutuhkan MySQL aktif.
