<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', function () {
    $products = ['iphone', 'samsung', 'xiaomi'];

    return view('products', compact('products'));
})->name('products');

Route::get('/info', function () {
    return view('info');
})->name('info');