<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'user',
    'as' => 'user.',
    'middleware' => ['auth:web'],
], function () {

    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    Route::view('/profile', 'user.profile')
        ->name('profile');

    Route::get('/two-factor-auth', function () {
        return response()
            ->view('user.two-factor-auth')
            ->header('Cache-Control', 'no-store');
    })->middleware('password.confirm')
      ->name('two-factor-auth');

});