<?php

/*
| Modul Katalog & Stok. Pemilik: Galih Irgy Fachridza
*/

use App\Http\Controllers\Katalog\KategoriController;
use Illuminate\Support\Facades\Route;

// Kelola data katalog (admin dan kasir)
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori']);
});