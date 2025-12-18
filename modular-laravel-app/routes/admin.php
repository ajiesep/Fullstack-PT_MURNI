<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\UserController;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Module Management
    Route::prefix('modules')->name('modules.')->group(function () {
        Route::get('/', [ModuleController::class, 'index'])->name('index');
        Route::post('/{module}/enable', [ModuleController::class, 'enable'])->name('enable');
        Route::post('/{module}/disable', [ModuleController::class, 'disable'])->name('disable');
        Route::post('/{module}/install', [ModuleController::class, 'install'])->name('install');
        Route::delete('/{module}/uninstall', [ModuleController::class, 'uninstall'])->name('uninstall');
    });
    
    // User Management
    Route::resource('users', UserController::class);
    
    // Role & Permission Management
    Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
    Route::get('permissions', [\App\Http\Controllers\Admin\PermissionController::class, 'index'])->name('permissions.index');
});