<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');
Route::get('/manage', [ProductController::class, 'manage'])->name('products.manage');
Route::resource('products', ProductController::class);
