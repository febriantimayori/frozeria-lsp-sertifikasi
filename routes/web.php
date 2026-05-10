<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk resource categories
Route::resource('categories', CategoryController::class);

// Route untuk resource Produts
Route::resource('products', ProductController::class);

// Route untuk halaman help
Route::view('/bantuan', 'help')
    ->name('help');