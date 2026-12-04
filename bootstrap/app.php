<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

    $middleware->web(append: [
    \App\Http\Middleware\SetSanadLocale::class,
    \App\Http\Middleware\EnsureAdminIsActive::class,
    \App\Http\Middleware\PreventAdminTwoFactorDisable::class,
    ]);

    $middleware->redirectTo(
        guests: fn ($request) => $request->is('admin/*') ? '/admin/login' : '/user/login',
        users: fn ($request) => $request->is('admin/*') ? '/admin/dashboard' : '/user/dashboard',
    );

})
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
