<?php

namespace App\Http\Middleware;

use Closure;

class DisableCsrf
{
    public function handle($request, Closure $next)
    {
        // Отключаем CSRF-проверку для маршрутов, которые используют этот middleware
        $request->attributes->set('csrf_off', true);

        return $next($request);
    }
}
