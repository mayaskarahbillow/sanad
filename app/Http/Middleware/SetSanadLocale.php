<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Melbedran\Multira\Facades\Multira;
use Symfony\Component\HttpFoundation\Response;

class SetSanadLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->cookie('sanad_locale', 'ar');
        if (!is_string($locale) || !in_array($locale, config('multira.supported', ['ar', 'en']), true)) {
            $locale = 'ar';
        }
        Multira::setLocale($locale);
        app()->setLocale($locale);
        return $next($request);
    }
}
