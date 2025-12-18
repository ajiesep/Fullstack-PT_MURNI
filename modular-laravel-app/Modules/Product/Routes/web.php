<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Frontend\ProductController;

Route::middleware(['web'])->prefix('products')->name('product.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/category/{category}', [ProductController::class, 'category'])->name('category');
    Route::get('/{product}', [ProductController::class, 'show'])->name('show');
});

