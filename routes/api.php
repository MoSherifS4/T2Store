<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
| Public, read-only catalog API + stateless cart arithmetic.
| Add ?lang=en for English names and formatted amounts (Arabic by default).
*/

Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('api.products.show');
Route::get('/categories', [CatalogController::class, 'categories'])->name('api.categories');
Route::get('/colors', [CatalogController::class, 'colors'])->name('api.colors');
Route::get('/governorates', [CatalogController::class, 'governorates'])->name('api.governorates');

Route::post('/cart/calculate', [CartController::class, 'calculate'])->name('api.cart.calculate');
Route::post('/cart/validate-discount', [CartController::class, 'validateDiscount'])->name('api.cart.validate-discount');
