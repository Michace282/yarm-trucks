<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Домашний маршрут для редиректа после авторизации.
     */
    public const HOME = '/';

    /**
     * Регистрация маршрутов приложения.
     */
    public function boot(): void
    {
        // Здесь можно настроить namespace, если нужно, но по умолчанию Laravel использует классы с полным пространством
        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));
        });
    }
}