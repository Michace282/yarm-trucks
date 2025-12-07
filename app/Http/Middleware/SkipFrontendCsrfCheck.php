<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

class SkipFrontendCsrfCheck extends VerifyCsrfToken
{
    protected function tokensMatch($request)
    {
        // если стоит флаг csrf_off — пропускаем CSRF
        if ($request->attributes->get('csrf_off') === true) {
            return true;
        }

        return parent::tokensMatch($request);
    }
}
