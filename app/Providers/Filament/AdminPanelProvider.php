<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\MenuItem;
use Illuminate\Support\Facades\Auth;
use App\Filament\Pages\ProfilePage;
use Filament\View\PanelsRenderHook;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentView;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Auth\Register;
use App\Filament\Pages\Auth\PasswordReset;
use App\Filament\Pages\Auth\PasswordResetRequest;



class AdminPanelProvider extends PanelProvider
{

    public function panel(Panel $panel): Panel
    {
           FilamentView::registerRenderHook(
        'panels::auth.start',
        fn (): string => view('layouts.partials.header.navbar')->render()
    );


       FilamentAsset::register([
         Js::make('jquery', asset('js/filament/filament/jquery.min.js')),

        Css::make('datetimepicker-css', asset('js/filament/filament/jquery.datetimepicker.min.css')),
        Js::make('datetimepicker-js', asset('js/filament/filament/jquery.datetimepicker.full.min.js')),
        Js::make('cargo-datetime', asset('js/filament/filament/cargo-datetime.js')),
        Js::make('fancy1', asset('plugins/fancyuploder/jquery.ui.widget.js')),
         Js::make('fancy2', asset('plugins/fancyuploder/jquery.iframe-transport.js')),
        Js::make('fancy3', asset('plugins/fancyuploder/jquery.fileupload.js')),
        Js::make('fancy4', asset('plugins/fancyuploder/jquery.fancy-fileupload.js')),
         Css::make('fancy-css', asset('/plugins/fancyuploder/fancy_fileupload.css')),
    ]);
       return $panel

       ->renderHook(
        PanelsRenderHook::USER_MENU_BEFORE,
        fn () => view('filament.hooks.user-label', [
            'text' => auth()->user()?->hasRole('admin') ? 'Админ' : (auth()->user()?->org_type == 'shipper' ? auth()->user()?->name . ' Отправитель грузов' : (auth()->user()?->org_type == 'carrier' ? auth()->user()?->name . ' Перевозчик' : '')),
        ])
    )
       ->default()
       ->id('admin')
       ->path('admin')
       ->login(Login::class)
    ->registration(Register::class)              // ← включает кастомную регистрацию
    ->passwordReset(PasswordResetRequest::class,PasswordReset::class)      // ← обязательно!

       ->colors([
        'primary' => Color::Amber,
    ])
       ->pages([
        ProfilePage::class,
    ])
        ->brandName('') // убираем текст "Laravel"
        ->userMenuItems([
            MenuItem::make()
            ->label(fn () => Auth::user()?->email ?? 'Без имени')
            ->icon('heroicon-o-user')
        ->url('#'), // можешь заменить на route('profile') или просто убрать
    ])
        ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
        ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
        ->pages([
            \App\Filament\Pages\Workspace::class,
        ])
        ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
        ->widgets([
            Widgets\AccountWidget::class,
            Widgets\FilamentInfoWidget::class,
             \App\Filament\Widgets\UserAvatarWidget::class,
        ])
        ->middleware([
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            AuthenticateSession::class,
            ShareErrorsFromSession::class,
            //VerifyCsrfToken::class,
            SubstituteBindings::class,
            DisableBladeIconComponents::class,
            DispatchServingFilamentEvent::class,
        ])
        ->authMiddleware([
            Authenticate::class,
        ]);
    }

    public function boot(): void
{
    \Filament\Support\Facades\FilamentView::registerRenderHook(
        'tables::actions.confirmation.modal.heading',
        fn () => 'Подтвердите действие'
    );
}
}
