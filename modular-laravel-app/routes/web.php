<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\PageController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-auth', function () {
    if (!auth()->check()) {
        return 'NOT LOGGED IN';
    }
    return 'LOGGED IN as: ' . auth()->user()->name . ' (' . auth()->user()->email . ')';
});

Route::get('/test-admin', function () {
    $user = auth()->user();
    if (!$user) {
        return 'NOT LOGGED IN';
    }
    
    $isAdmin = $user->isAdmin();
    $role = $user->role ? $user->role->name : 'NO ROLE';
    
    return "User: {$user->name}<br>Role: {$role}<br>Is Admin: " . ($isAdmin ? 'YES' : 'NO');
})->middleware('auth');

Route::get('/test-blog-permission', function () {
    $user = auth()->user();
    if (!$user) {
        return 'NOT LOGGED IN';
    }
    
    $hasPermission = $user->hasPermission('blog.create');
    
    return "User: {$user->name}<br>Has blog.create permission: " . ($hasPermission ? 'YES' : 'NO');
})->middleware('auth');

Route::get('/test-permission-middleware', function () {
    return 'Permission middleware test PASSED!';
})->middleware(['auth', 'permission:blog.create']);

Route::get('/test-admin-middleware', function () {
    return 'Admin middleware test PASSED!';
})->middleware(['auth', 'admin']);

Route::get('/test-both-middleware', function () {
    return 'Both middleware test PASSED!';
})->middleware(['auth', 'admin', 'permission:blog.create']);

// Static Pages
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/privacy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('pages.terms');

require __DIR__.'/auth.php';