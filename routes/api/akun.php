<?php
/*
| REST API modul Akun. Pemilik: Abiyyu Wahyu Adji
*/
use App\Http\Controllers\Api\Akun\AuthApiController;
use Illuminate\Support\Facades\Route;
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1')->name('login');
Route::middleware('auth:sanctum')->group(function () {
Route::get('/me', [AuthApiController::class, 'me'])->name('me');
Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');
});