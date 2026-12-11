<?php

use App\Http\Controllers\User\AidRequestController;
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

    Route::get('/projects', [
        AidRequestController::class, 'projects'
    ])->name('projects');

    Route::get('/aid-requests', [
        AidRequestController::class, 'index'
    ])->name('aid-requests.index');

    Route::get('/aid-requests/create', [
        AidRequestController::class, 'create'
    ])->name('aid-requests.create');

    Route::post('/aid-requests', [
        AidRequestController::class, 'store'
    ])->middleware('throttle:10,1')
        ->name('aid-requests.store');

});