<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class DisableDebugbar
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->bound('debugbar')) {
            \Debugbar::disable();
        }

        return $next($request);
    }
}
