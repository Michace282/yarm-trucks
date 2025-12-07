<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Workspace extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'Рабочее пространство';
    protected static ?string $slug = 'workspace';
    protected static string $view = 'filament.pages.workspace';
    protected static ?int $navigationSort = -1;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check();
    }

    public function getTitle(): string
    {
        return 'Рабочее пространство';
    }
}
