<?php

/*
| API Modul Pesanan. Pemilik: Nabila Naila Salsabila
*/

use App\Http\Controllers\Api\Pesanan\OrderApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/orders', [OrderApiController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderApiController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/status-logs', [OrderApiController::class, 'statusLogs'])->name('orders.status-logs');
});