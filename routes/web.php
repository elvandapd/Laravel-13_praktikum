<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Route resource untuk products
Route::resource('/products', ProductController::class);

// Redirect halaman utama ke products
Route::get('/', function () {
    return redirect('/products');
});

