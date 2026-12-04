<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('user.dashboard');
})->middleware('auth:web')->name('dashboard');

require __DIR__.'/dashboard.php';
require __DIR__.'/user.php';
require __DIR__.'/language.php';