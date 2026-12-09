<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Loader REST API per modul, semua berada di /api/v1/*
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->name('api.')->group(function () {
    foreach (['akun', 'katalog', 'pesanan', 'pembayaran'] as $modul) {
        $file = __DIR__."/api/{$modul}.php";

        if (file_exists($file)) {
            require $file;
        }
    }
});
