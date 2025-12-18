<?php

use Illuminate\Support\Facades\Route;
use Modules\Contact\Http\Controllers\Admin\ContactMessageController;

Route::middleware(['web', 'auth', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::prefix('contact')->name('contact.')->group(function () {
            Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
            Route::get('messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
            Route::post('messages/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
            Route::put('messages/{message}/status', [ContactMessageController::class, 'updateStatus'])->name('messages.status');
            Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');
        });
    });
});

