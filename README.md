# Absensi Karyawan Outsourcing (OS)

Aplikasi web sederhana untuk mencatat absensi masuk dan pulang karyawan outsourcing berdasarkan lokasi penempatan (site).

## Teknologi
- Laravel 12 (PHP 8.2+)
- MySQL / MariaDB
- Bootstrap 5.3.9 (CDN)
- Font Awesome 7.3.1 (CDN)

## Fitur Utama
- Daftar karyawan OS beserta lokasi site penempatan
- Absen masuk dan absen pulang dengan tanggal dan jam otomatis
- Validasi otomatis untuk mencegah absen masuk/pulang ganda dan absen pulang sebelum absen masuk
- Riwayat dan rekap absensi dengan filter tanggal dan site
- Tampilan responsif untuk komputer dan ponsel

## Cara Menjalankan
1. Copy `.env.example` dan paste menjadi `.env` lalu sesuaikan konfigurasi database MySQL (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
2. Jalankan perintah berikut:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
3. Buka `http://127.0.0.1:8000` di browser.
