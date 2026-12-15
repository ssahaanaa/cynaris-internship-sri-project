
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home');

Route::view('/products', 'products.index');

Route::view('/cart', 'cart.index');
