<?php

use Illuminate\Support\Facades\Route;
use Modules\Contact\Http\Controllers\Api\ContactMessageApiController;

// Public route - Anyone can submit contact message
Route::post('contact', [ContactMessageApiController::class, 'store']);

// Protected routes - Admin only
Route::middleware('auth:sanctum')->prefix('contact')->group(function () {
    Route::get('messages', [ContactMessageApiController::class, 'index']);
    Route::get('messages/{message}', [ContactMessageApiController::class, 'show']);
    Route::put('messages/{message}/status', [ContactMessageApiController::class, 'updateStatus']);
    Route::post('messages/{message}/read', [ContactMessageApiController::class, 'markAsRead']);
    Route::delete('messages/{message}', [ContactMessageApiController::class, 'destroy']);
});

