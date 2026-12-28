<?php

/*
| Modul Pembayaran, Kasir POS & Laporan. Pemilik: Davina Farodisa
*/

use App\Http\Controllers\Pembayaran\KasirController;
use App\Http\Controllers\Pembayaran\LaporanController;
use App\Http\Controllers\Pembayaran\MetodeBayarController;
use App\Http\Controllers\Pembayaran\PembayaranController;
use App\Http\Controllers\Pembayaran\StrukController;
use Illuminate\Support\Facades\Route;

// Pelanggan: use case "Membayar Pesanan"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan/{order}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pesanan/{order}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// Struk: pemilik pesanan atau staf (dicek lewat OrderPolicy)
Route::get('/struk/{order}', StrukController::class)->middleware('auth')->name('struk.show');

// Admin dan kasir: POS dan laporan
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/ekspor', [LaporanController::class, 'export'])->name('laporan.export');
});

// Khusus admin: kelola metode pembayaran
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::resource('metode-bayar', MetodeBayarController::class)->parameters(['metode-bayar' => 'metode']);
});