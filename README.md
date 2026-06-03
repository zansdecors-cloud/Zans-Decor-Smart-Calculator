# Zans Decor Smart Calculator Pro

Aplikasi PHP Native + MySQL untuk kalkulator harga jual gorden, iklan Shopee, kebutuhan kain/ring, target penjualan, riwayat otomatis, dashboard analitik, dark mode, dan export laporan.

## Instalasi Cepat

Panduan lengkap tersedia di `INSTALL.md`.

Ringkasan instalasi cPanel:

1. Upload seluruh file ke hosting.
2. Buat database MySQL bernama `zans_decor` atau sesuaikan nama database di hosting.
3. Import `database/database.sql` melalui phpMyAdmin.
4. Sesuaikan kredensial database di `config/config.php` jika berbeda.
5. Login default:
   - Email: `admin@zansdecor.local`
   - Password: `admin123`

## Export PDF

Jika paket DOMPDF tersedia melalui `vendor/autoload.php`, laporan akan diekspor sebagai PDF. Jalankan `composer install` untuk memasang DOMPDF. Jika DOMPDF belum tersedia, sistem tetap menghasilkan file laporan HTML yang bisa dicetak dari browser.
