<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

// Route::get('/', function () {
//     return view('welcome');
// });

// route untuk produk
Route::redirect('/products', '/');

Route::get('/', [ProductController::class, 'index'])
    ->name('products.index');

Route::resource('products', ProductController::class)
    ->except(['index']);

// route untuk kategori
Route::resource('categories', CategoryController::class);

// route untuk bantuan
Route::view('/helper', 'help')->name('help');