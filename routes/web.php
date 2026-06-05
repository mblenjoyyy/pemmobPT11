<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Baris ini yang tadi kelupaan dimasukkan:
Route::resource('product', ProductController::class);