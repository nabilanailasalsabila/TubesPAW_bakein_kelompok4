<?php
/*
| Modul Pembayaran, Kasir POS & Laporan. Pemilik: Davina Farodisa
*/
use App\Http\Controllers\Pembayaran\MetodeBayarController;
use Illuminate\Support\Facades\Route;
// Khusus admin: kelola metode pembayaran
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
Route::resource('metode-bayar', MetodeBayarController::class)->parameters(['metode-bayar'
=> 'metode']);
});