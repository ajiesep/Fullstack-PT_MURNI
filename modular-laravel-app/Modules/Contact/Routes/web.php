<?php

use Illuminate\Support\Facades\Route;
use Modules\Contact\Http\Controllers\Frontend\ContactController;

Route::middleware(['web'])->prefix('contact')->name('contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/', [ContactController::class, 'store'])->name('store');
});

