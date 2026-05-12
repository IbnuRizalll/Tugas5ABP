<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [SiteController::class, 'login'])->name('login');
Route::post('/auth', [SiteController::class, 'auth']);
Route::get('/logout', [SiteController::class, 'logout']);

Route::resource('products', ProductController::class)->middleware('auth');