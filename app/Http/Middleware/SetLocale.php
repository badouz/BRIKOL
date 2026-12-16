<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $availableLocales = ['fr', 'ar'];

        $locale = Session::get('locale');

        if (!$locale && Auth::check() && in_array(Auth::user()->locale, $availableLocales)) {
            $locale = Auth::user()->locale;
            Session::put('locale', $locale);
        }

        if (!in_array($locale, $availableLocales)) {
            $locale = config('app.locale', 'fr');
        }

        App::setLocale($locale);

        return $next($request);
    }
}