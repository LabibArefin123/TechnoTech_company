<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DeveloperModeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('developer_mode')) {
            abort(404); // hide login page
        }

        return $next($request);
    }
}

// <?php

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Carbon\Carbon;

// class DeveloperModeMiddleware
// {
//     public function handle(Request $request, Closure $next)
//     {
//         $session = $request->session();

//         $developerMode = $session->get('developer_mode', false);

//         $expiresAt = $session->get('developer_mode_expires_at');

//         if (!$developerMode || !$expiresAt) {
//             abort(404);
//         }

//         try {
//             $expired = now()->greaterThanOrEqualTo(
//                 Carbon::parse($expiresAt)
//             );
//         } catch (\Throwable $exception) {
//             $expired = true;
//         }

//         if ($expired) {

//             $session->forget([
//                 'developer_mode',
//                 'developer_mode_started_at',
//                 'developer_mode_expires_at',
//             ]);

//             abort(404);
//         }

//         return $next($request);
//     }
// }
