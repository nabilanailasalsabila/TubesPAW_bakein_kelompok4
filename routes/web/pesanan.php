<?php

/*
| Modul Pesanan & Produksi. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Pesanan\RasaController;
use App\Http\Controllers\Pesanan\UkuranController;
use Illuminate\Support\Facades\Route;

// Admin dan kasir: master data rasa serta ukuran
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    // Master data pilihan custom cake
    Route::resource('rasa', RasaController::class)->parameters(['rasa' => 'rasa']);
    Route::resource('ukuran', UkuranController::class)->parameters(['ukuran' => 'ukuran']);
});