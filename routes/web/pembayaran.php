<?php

/*
| Modul Pembayaran, Kasir POS & Laporan. Pemilik: Davina Farodisa
*/

use App\Http\Controllers\Pembayaran\KasirController;
use App\Http\Controllers\Pembayaran\MetodeBayarController;
use App\Http\Controllers\Pembayaran\PembayaranController;
use Illuminate\Support\Facades\Route;

// Pelanggan: use case "Membayar Pesanan"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan/{order}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pesanan/{order}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// Admin dan kasir: POS dan laporan
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
});

// Khusus admin: kelola metode pembayaran
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::resource('metode-bayar', MetodeBayarController::class)->parameters(['metode-bayar' => 'metode']);
});