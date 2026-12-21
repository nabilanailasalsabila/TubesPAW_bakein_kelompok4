<?php

/*
| Modul Katalog & Stok. Pemilik: Galih Irgy Fachridza
*/

use App\Http\Controllers\Katalog\BerandaController;
use App\Http\Controllers\Katalog\KatalogController;
use App\Http\Controllers\Katalog\KategoriController;
use App\Http\Controllers\Katalog\ProdukController;
use Illuminate\Support\Facades\Route;

// Halaman publik (use case "Melihat Katalog Kue")
Route::get('/', BerandaController::class)->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{product:slug}', [KatalogController::class, 'show'])->name('katalog.show');

// Kelola data katalog (admin dan kasir)
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::resource('produk', ProdukController::class)->parameters(['produk' => 'produk']);
    Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori']);
});