<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DeveloperModeMiddlewareX
{
    public function handle(Request $request, Closure $next)
    {
        $expiresAt = $request->session()->get(
            'developer_mode_expires_at'
        );

        if (
            !$request->session()->get('developer_mode') ||
            !$expiresAt ||
            now()->greaterThanOrEqualTo(Carbon::parse($expiresAt))
        ) {
            $request->session()->forget([
                'developer_mode',
                'developer_mode_expires_at',
            ]);

            abort(404);
        }

        return $next($request);
    }
}
