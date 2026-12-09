<?php

/*
|--------------------------------------------------------------------------
| Loader route web per modul
|--------------------------------------------------------------------------
| Setiap anggota hanya mengubah file modulnya sendiri di folder routes/web.
| File ini tidak perlu disentuh lagi, sehingga tidak ada konflik Git.
|
| akun.php        : Abiyyu Wahyu Adji (manajemen user, login, register)
| katalog.php     : Galih Irgy Fachridza (katalog, produk, kategori, rasa, ukuran)
| pesanan.php     : Nabila Naila Salsabila (pesanan, approval, produksi, lacak)
| pembayaran.php  : Davina Farodisa (metode bayar, pembayaran, kasir POS, laporan)
*/

foreach (['akun', 'katalog', 'pesanan', 'pembayaran'] as $modul) {
    $file = __DIR__."/web/{$modul}.php";

    if (file_exists($file)) {
        require $file;
    }
}
