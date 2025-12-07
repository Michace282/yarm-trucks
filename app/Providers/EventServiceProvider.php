<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * События и слушатели приложения.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Регистрация любых дополнительных событий.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Определить, следует ли автоматически обнаруживать события и слушателей.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}