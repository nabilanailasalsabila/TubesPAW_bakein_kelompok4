<?php

/*
| Modul Pesanan & Produksi. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Pesanan\LacakController;
use App\Http\Controllers\Pesanan\PesanController;
use App\Http\Controllers\Pesanan\PesananAdminController;
use App\Http\Controllers\Pesanan\PesananController;
use App\Http\Controllers\Pesanan\ProduksiController;
use App\Http\Controllers\Pesanan\RasaController;
use App\Http\Controllers\Pesanan\UkuranController;
use Illuminate\Support\Facades\Route;

// Publik: use case "Melacak Status Pesanan"
Route::get('/lacak', [LacakController::class, 'index'])->name('lacak.index');
Route::get('/lacak/hasil', [LacakController::class, 'search'])->middleware('throttle:20,1')->name('lacak.search');

// Pelanggan: use case "Memesan Custom Cake"
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesan', [PesanController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{order}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{order}/ubah', [PesananController::class, 'edit'])->name('pesanan.edit');
    Route::put('/pesanan/{order}', [PesananController::class, 'update'])->name('pesanan.update');
    Route::patch('/pesanan/{order}/batal', [PesananController::class, 'cancel'])->name('pesanan.cancel');
});

// Admin dan kasir: use case "Menyetujui Pesanan", "Memperbarui Produksi", dan master data rasa serta ukuran
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
    Route::get('/pesanan', [PesananAdminController::class, 'index'])->name('admin.pesanan.index');
    Route::get('/pesanan/{order}', [PesananAdminController::class, 'show'])->name('admin.pesanan.show');
    Route::patch('/pesanan/{order}/setujui', [PesananAdminController::class, 'approve'])->name('admin.pesanan.approve');
    Route::patch('/pesanan/{order}/tolak', [PesananAdminController::class, 'reject'])->name('admin.pesanan.reject');
    Route::delete('/pesanan/{order}', [PesananAdminController::class, 'destroy'])->middleware('role:admin')->name('admin.pesanan.destroy');

    Route::get('/produksi', [ProduksiController::class, 'index'])->name('produksi.index');
    Route::patch('/produksi/{order}', [ProduksiController::class, 'update'])->name('produksi.update');

    // Master data pilihan custom cake
    Route::resource('rasa', RasaController::class)->parameters(['rasa' => 'rasa']);
    Route::resource('ukuran', UkuranController::class)->parameters(['ukuran' => 'ukuran']);
});