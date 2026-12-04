<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('admin/*')) {

            $admin = Auth::guard('admin')->user();

            if ($admin && $admin->status !== 'active') {

                Auth::guard('admin')->logout();

                $request->session()->invalidate();

                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'هذا الحساب غير نشط.',
                    ]);
            }
        }

        return $next($request);
    }
}