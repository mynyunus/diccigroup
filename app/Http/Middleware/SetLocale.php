<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check session first, then default to Bahasa Malaysia
        $locale = session('locale');
        
        if ($locale && in_array($locale, config('app.locales', ['ms', 'en']))) {
            App::setLocale($locale);
        } else {
            // Default to Bahasa Malaysia
            App::setLocale(config('app.locale', 'ms'));
        }

        return $next($request);
    }
}
