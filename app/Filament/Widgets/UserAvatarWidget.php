<?php

namespace App\Filament\Widgets;

use Filament\Widgets\AccountWidget;

class UserAvatarWidget extends AccountWidget
{
    protected function getUserAvatarUrl(): ?string
    {
        return auth()->user()?->getFilamentAvatarUrl();
    }
}