<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This is the path to redirect users after login based on their role.
     */
    public const HOME = '/redirect-by-role';

    /**
     * Define your route model bindings, pattern filters, etc.
     */
    public function boot(): void
    {
        /*
         * IMPORTANT:
         * Register explicit model bindings BEFORE the route definitions ($this->routes(...))
         * so Laravel knows how to resolve the {role} parameter.
         */
        Route::model('role', \Spatie\Permission\Models\Role::class);

        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));
        });
    }
}
