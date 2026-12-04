<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventAdminTwoFactorDisable
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('admin/*') &&
            $request->routeIs('two-factor.disable')) {

            abort(403, 'Two-factor authentication is mandatory for admins.');
        }

        return $next($request);
    }
}