<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\Http\Controllers\Admin\BlogPostController;
use Modules\Blog\Http\Controllers\Admin\BlogCategoryController;

Route::middleware(['web', 'auth', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::prefix('blog')->name('blog.')->group(function () {
            // Blog Posts
            Route::resource('posts', BlogPostController::class);
            Route::post('posts/{post}/publish', [BlogPostController::class, 'publish'])->name('posts.publish');
            Route::post('posts/{post}/unpublish', [BlogPostController::class, 'unpublish'])->name('posts.unpublish');
            
            // Blog Categories
            Route::resource('categories', BlogCategoryController::class);
        });
    });
});