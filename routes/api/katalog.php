<?php

/*
| REST API modul Katalog. Pemilik: Galih Irgy Fachridza
| Data katalog bersifat publik, sama seperti halaman katalog di web.
*/

use App\Http\Controllers\Api\Katalog\CategoryApiController;
use App\Http\Controllers\Api\Katalog\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductApiController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductApiController::class, 'show'])->name('products.show');
Route::get('/categories', [CategoryApiController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryApiController::class, 'show'])->name('categories.show');