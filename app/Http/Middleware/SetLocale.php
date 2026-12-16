<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the storefront language: ?lang= (API) → session (web) → Arabic.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locales = array_keys(config('t2.locales'));
        $candidate = $request->query('lang');

        if (! is_string($candidate) || ! in_array($candidate, $locales, true)) {
            $candidate = $request->hasSession() ? $request->session()->get('locale') : null;
        }

        App::setLocale(in_array($candidate, $locales, true) ? $candidate : config('t2.default_locale'));

        return $next($request);
    }
}
