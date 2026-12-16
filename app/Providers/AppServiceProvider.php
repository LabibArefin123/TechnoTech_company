<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Middleware alias
        app('router')->aliasMiddleware('permission', \App\Http\Middleware\CheckPermission::class);
        Paginator::useBootstrap();
    }
}
