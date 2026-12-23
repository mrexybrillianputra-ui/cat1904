CAT 1904 - Laravel MVC (starter lengkap fitur inti)
===================================================

Kebutuhan:
- Laragon 6
- PHP 8.2+
- MySQL
- Composer

INSTALASI DI LARAGON:
1. Ekstrak folder cat1904 ke C:\laragon\www\cat1904
2. Buka Terminal Laragon di folder tersebut.
3. Jalankan:
   composer install
   copy .env.example .env
   php artisan key:generate
4. Buat database MySQL bernama cat1904 di HeidiSQL/phpMyAdmin.
5. Edit .env:
   DB_DATABASE=cat1904
   DB_USERNAME=root
   DB_PASSWORD=
6. Jalankan:
   php artisan migrate --seed
   php artisan serve
7. Buka http://127.0.0.1:8000
   Atau konfigurasi Virtual Host Laragon dan buka http://cat1904.test

LOGIN DEMO:
Admin:
  username: admin
  password: password

Control:
  masuk halaman /control/login
  gunakan kode kegiatan DEMO1904
  kode ini hanya contoh dan harus diganti di panel Admin.

CATATAN:
- Laravel 11; pastikan PHP CLI Laragon menggunakan PHP 8.2+.
- Control session dikaitkan ke kegiatan tertentu; akses route control dibatasi middleware.
- Publik dapat mengerjakan kuis aktif yang berada di kegiatan dengan kode yang benar.
- Fitur utama tersedia dalam starter ini. Sebelum dipakai produksi, tambahkan rate limiting, audit log, backup, pengujian keamanan, dan konfigurasi HTTPS.
