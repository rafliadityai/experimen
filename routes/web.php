<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/products', function () {
    return view('products');
})->name('products');

Route::get('/news', function () {
    return view('news');
})->name('news');

Route::get('/career', function () {
    return view('career');
})->name('career');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', function () {
    return response()->json(['success' => true, 'message' => 'Pesan Anda berhasil dikirim.']);
})->name('contact.store');

Route::get('/privacy', function () {
    return view('home');
})->name('privacy');

Route::get('/terms', function () {
    return view('home');
})->name('terms');
