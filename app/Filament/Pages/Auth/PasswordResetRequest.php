<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\PasswordReset\RequestPasswordReset as BaseRequest;

class PasswordResetRequest extends BaseRequest
{
    protected static string $layout = 'filament.auth-layout';
}