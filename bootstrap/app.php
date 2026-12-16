<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\ShareOrganizationData;
use App\Http\Middleware\SetApplicationLocale;
use App\Http\Middleware\DisableDebugbar;
use App\Http\Middleware\DebugbarPreference;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'developer.mode' => \App\Http\Middleware\DeveloperModeMiddleware::class,
            'check_banned_device' => \App\Http\Middleware\CheckBannedDevice::class,
            'detect.attack' => \App\Http\Middleware\DetectAttack::class,
            'debugbar.preference' => DebugbarPreference::class,

        ]);
        // ✅ ADD THIS PART (IMPORTANT)
        $middleware->web(append: [
            \App\Http\Middleware\UpdateLastSeen::class,
            ShareOrganizationData::class,
            SetApplicationLocale::class,
            DisableDebugbar::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
