<?php

use Illuminate\Support\Facades\Route;

// Routing ke halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('guest.landing');

// Routing ke halaman about
Route::get('/about', function () {
    return view('about');
})->name('about');
