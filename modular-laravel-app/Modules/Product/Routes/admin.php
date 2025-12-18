<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Admin\ProductController;
use Modules\Product\Http\Controllers\Admin\ProductCategoryController;

Route::middleware(['web', 'auth', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::prefix('product')->name('product.')->group(function () {
            Route::resource('products', ProductController::class);
            
            Route::resource('categories', ProductCategoryController::class);
        });
    });
});

