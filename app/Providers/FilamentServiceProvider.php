<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class FilamentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Этот callback выполняется, когда Filament полностью загружен
        Filament::serving(function () {
            // Разрешаем доступ в админку только админам
            Filament::auth(function () {
                $user = Auth::user();
                return $user && $user->hasRole('admin');
            });

            // Группы навигации в боковом меню
            Filament::registerNavigationGroups([
                'Администрирование',
            ]);
        });
    }
}