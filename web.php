<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index'); // /products
    Route::get('/create', [ProductController::class, 'create'])->name('create'); // /products/create
    Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit'); // /products/edit/{id}
    Route::post('/store', [ProductController::class, 'store'])->name('store'); // /products/store
    Route::post('/update/{id}', [ProductController::class, 'update'])->name('update'); // /products/update/{id}
    Route::get('/show/{id}', [ProductController::class, 'show'])->name('show'); // /products/show/{id}
});


Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('index');
});

Route::get('/tentang-kami', function () {
    return view('about', [
        'myname' => 'Muhammad Ariiq'
        ] );
});
