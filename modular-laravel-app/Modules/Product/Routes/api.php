<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Api\ProductApiController;
use Modules\Product\Http\Controllers\Api\ProductCategoryApiController;

Route::prefix('products')->group(function () {
    Route::get('/', [ProductApiController::class, 'index']);
    Route::get('/{product}', [ProductApiController::class, 'show']);
    
    Route::get('categories', [ProductCategoryApiController::class, 'index']);
    Route::get('categories/{category}', [ProductCategoryApiController::class, 'show']);
});

Route::middleware('auth:sanctum')->prefix('products')->group(function () {
    Route::post('/', [ProductApiController::class, 'store']);
    Route::put('/{product}', [ProductApiController::class, 'update']);
    Route::delete('/{product}', [ProductApiController::class, 'destroy']);
    
    Route::post('categories', [ProductCategoryApiController::class, 'store']);
    Route::put('categories/{category}', [ProductCategoryApiController::class, 'update']);
    Route::delete('categories/{category}', [ProductCategoryApiController::class, 'destroy']);
});

