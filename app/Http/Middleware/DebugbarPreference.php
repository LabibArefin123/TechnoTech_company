<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DebugbarPreference
{
    public function handle(Request $request, Closure $next): Response
    {
        if (class_exists(\Debugbar::class)) {
            if (Auth::check() && Auth::user()->is_debugbar) {
                \Debugbar::enable();
            } else {
                \Debugbar::disable();
            }
        }

        return $next($request);
    }
}
