<?php
/*
| Modul Akun & Manajemen User. Pemilik: Abiyyu Wahyu Adji
*/
use App\Http\Controllers\Akun\AuthController;
use Illuminate\Support\Facades\Route;
Route::middleware('guest')->group(function () {
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');