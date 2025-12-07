<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    // ← ГЛАВНОЕ: задаём свой layout
    protected static string $layout = 'filament.auth-layout';
}