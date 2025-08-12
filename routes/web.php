<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);

// Index  /products GET
// Store /products POST
// Update /products PUT 
// edit /products/{id} GET 
// delete /products/{id} DELETE