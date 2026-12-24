<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

// full CRUD in one line - index, create, store, show, edit, update, destroy
Route::resource('products', ProductController::class);
