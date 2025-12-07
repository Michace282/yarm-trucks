<?php

namespace App\Http\Middleware;

use Closure;

class DisableFrontendCsrf
{
    public function handle($request, Closure $next)
    {
        // полностью отключаем CSRF-проверку для этих маршрутов
        return $next($request);
    }
}
