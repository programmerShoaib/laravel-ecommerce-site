<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Redirect root URL to products index
Route::get('/', function () {
    return redirect()->route('products.index');
});

// OR directly use the products controller
// Route::get('/', [ProductController::class, 'index']);

Route::resource('products', ProductController::class);
Route::post('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
    ->name('products.toggle-status');
// Route::get('/test-controller', [App\Http\Controllers\ProductController::class, 'index']);