<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureAdminTwoFactor;
use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\ActivityLogController;
use App\Http\Controllers\RolePermession\RoleController;
use App\Http\Controllers\RolePermession\UserRoleController;

Route::group([
    'prefix' => 'admin/dashboard',
    'as' => 'dashboard.',
    'middleware' => ['auth:admin'],
], function () {

    Route::get('/two-factor-auth', function () {
        return response()
            ->view('admin.two-factor-auth')
            ->header('Cache-Control', 'no-store');
    })->middleware('password.confirm')
      ->name('two-factor-auth');

    Route::middleware([EnsureAdminTwoFactor::class])
        ->group(function () {

            Route::get('/', function () {
                return view('admin.dashboard');
            })->name('index');

            Route::get('/roles/assignments',
                [UserRoleController::class, 'index'])
                ->name('roles.users.index');

            Route::put('/roles/assignments/{admin}',
                [UserRoleController::class, 'update'])
                ->name('roles.users.update');

            Route::resource('roles', RoleController::class)
                ->except(['show']);

            Route::get('activity-logs',
                [ActivityLogController::class, 'index'])
                ->name('logs.index');

            Route::patch('admins/{admin}/status',
                [AdminController::class, 'updateStatus'])
                ->name('admins.status');

            Route::resource('admins', AdminController::class)
                ->except(['show', 'destroy']);

        });

});