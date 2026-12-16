<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetApplicationLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('app_locale', config('app.locale', 'en'));

        if (!in_array($locale, ['en', 'bn'])) {
            $locale = 'en';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
