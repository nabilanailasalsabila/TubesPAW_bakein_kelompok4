<?php

/*
| API Modul Pembayaran. Pemilik: Davina Farodisa
*/

use App\Http\Controllers\Api\Pembayaran\PaymentApiController;
use App\Http\Controllers\Api\Pembayaran\PaymentMethodApiController;
use Illuminate\Support\Facades\Route;

Route::get('/payment-methods', [PaymentMethodApiController::class, 'index'])->name('payment-methods.index');
Route::get('/payment-methods/{paymentMethod}', [PaymentMethodApiController::class, 'show'])->name('payment-methods.show');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/payments', [PaymentApiController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [PaymentApiController::class, 'show'])->name('payments.show');
});