<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DeveloperModeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $session = $request->session();

        $developerMode = $session->get('developer_mode', false);

        $authRoutes = [
            'login',
            'register',
            'password.request',
            'password.email',
            'password.reset',
            'password.store',
        ];

        $isAuthRoute = $request->routeIs($authRoutes);

        // Normal users can use the application normally.
        if (!$developerMode) {

            if ($isAuthRoute) {
                abort(404);
            }

            return $next($request);
        }

        $expiresAt = $session->get('developer_mode_expires_at');

        try {
            $expired = !$expiresAt ||
                now()->greaterThanOrEqualTo(Carbon::parse($expiresAt));
        } catch (\Throwable $exception) {
            $expired = true;
        }

        if ($expired) {

            $session->forget([
                'developer_mode',
                'developer_mode_started_at',
                'developer_mode_expires_at',
            ]);

            if (Auth::check()) {

                Auth::logout();

                $session->invalidate();
                $session->regenerateToken();

                return redirect()->route('welcome');
            }

            abort(404);
        }

        return $next($request);
    }
}
