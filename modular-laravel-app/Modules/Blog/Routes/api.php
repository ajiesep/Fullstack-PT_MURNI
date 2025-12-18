<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\Http\Controllers\Api\BlogPostApiController;
use Modules\Blog\Http\Controllers\Api\BlogCategoryApiController;

Route::prefix('blog')->group(function () {
    Route::get('posts', [BlogPostApiController::class, 'index']);
    Route::get('posts/{post}', [BlogPostApiController::class, 'show']);
    
    Route::get('categories', [BlogCategoryApiController::class, 'index']);
    Route::get('categories/{category}', [BlogCategoryApiController::class, 'show']);
});

Route::middleware('auth:sanctum')->prefix('blog')->group(function () {
    Route::post('posts', [BlogPostApiController::class, 'store']);
    Route::put('posts/{post}', [BlogPostApiController::class, 'update']);
    Route::delete('posts/{post}', [BlogPostApiController::class, 'destroy']);
    
    Route::post('categories', [BlogCategoryApiController::class, 'store']);
    Route::put('categories/{category}', [BlogCategoryApiController::class, 'update']);
    Route::delete('categories/{category}', [BlogCategoryApiController::class, 'destroy']);
});

