<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('admin')->user();

        if (!$admin->two_factor_secret ||
            !$admin->two_factor_confirmed_at) {

            return redirect()->route('dashboard.two-factor-auth');
        }

        return $next($request);
    }
}