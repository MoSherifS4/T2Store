<?php

use App\Http\Controllers\Web\BagController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\CollectionController;
use App\Http\Controllers\Web\LocaleController;
use App\Http\Controllers\Web\PageController;
use App\Http\Controllers\Web\ProductController;
use Illuminate\Support\Facades\Route;

// Pages
Route::get('/', CollectionController::class)->name('home');
Route::get('/product/{id}', ProductController::class)->name('product.show');
Route::get('/cart', CartController::class)->name('cart.show');

foreach (PageController::PAGES as $page) {
    Route::get("/$page", PageController::class)->defaults('page', $page)->name("page.$page");
}

// Language switch (Arabic / English)
Route::post('/locale/{locale}', LocaleController::class)
    ->whereIn('locale', ['ar', 'en'])
    ->name('locale.switch');

// Demo bag (JSON, session based). Nothing here creates an order or takes payment.
Route::prefix('bag')->name('bag.')->controller(BagController::class)->group(function () {
    Route::get('/', 'show')->name('show');
    Route::post('/items', 'store')->name('items.store');
    Route::patch('/items/{key}', 'update')->name('items.update');
    Route::delete('/items/{key}', 'destroy')->name('items.destroy');
    Route::patch('/preferences', 'preferences')->name('preferences');
    Route::post('/discount', 'applyDiscount')->name('discount.store');
    Route::delete('/discount', 'removeDiscount')->name('discount.destroy');
});

// Unknown URLs still get the session (language, bag badge) on the 404 page.
Route::fallback(fn () => abort(404));
