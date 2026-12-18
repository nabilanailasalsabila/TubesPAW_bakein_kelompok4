<?php
/*
| Modul Akun & Manajemen User. Pemilik: Abiyyu Wahyu Adji
*/
use App\Http\Controllers\Akun\AuthController;
use App\Http\Controllers\Akun\PenggunaController;
use App\Http\Controllers\Akun\ProfilController;
use App\Http\Controllers\Akun\RingkasanController;
use Illuminate\Support\Facades\Route;
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
Route::get('/akun/profil', [ProfilController::class, 'edit'])->name('profil.edit');
Route::put('/akun/profil', [ProfilController::class, 'update'])->name('profil.update');
});
Route::middleware(['auth', 'role:admin,kasir'])->prefix('dashboard')->group(function () {
Route::get('/', RingkasanController::class)->name('dashboard');
});
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
Route::resource('pengguna', PenggunaController::class)->parameters(['pengguna' => 
'pengguna']);
});