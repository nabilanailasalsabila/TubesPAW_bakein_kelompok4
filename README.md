# Bake In - Website Pemesanan Custom Cake

Tugas Besar Pengembangan Aplikasi Web - Kelompok 4 (09-REG-02).

Aplikasi web pemesanan custom cake untuk toko Bake In Purwokerto. Fitur utama mencakup katalog kue, pemesanan custom cake, upload bukti pembayaran (QRIS/transfer), pelacakan status pesanan, kasir POS, dan laporan penjualan.

## Anggota Kelompok 4
- Abiyyu Wahyu Adji (109062500125) - Akun & Manajemen User
- Galih Irgy Fachridza (109062500042) - Katalog & Stok
- Nabila Naila Salsabila (109062500152) - Pesanan, Approval & Produksi
- Davina Farodisa (109062500068) - Pembayaran, Kasir POS & Laporan

## Teknologi
- Laravel 13 (PHP 8.3)
- MySQL
- Blade, CSS & JavaScript
- Laravel Sanctum (REST API)

## Cara Menjalankan
1. Jalankan `composer install`
2. Salin `.env.example` menjadi `.env` lalu atur koneksi database MySQL
3. Jalankan `php artisan key:generate`
4. Jalankan `php artisan migrate --seed`
5. Jalankan `php artisan storage:link`
6. Jalankan `php artisan serve`
