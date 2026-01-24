<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CargoResource\Pages;
use App\Models\Cargo;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;


class CargoResource extends Resource
{
    protected static ?string $model = Cargo::class;
    protected static ?string $navigationLabel = 'Мои грузы';
    protected static ?string $pluralModelLabel = 'Dct грузы';
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $slug = 'cargos';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->org_type == 'shipper');
    }

     public static function getLabel(): string
    {
        return 'груза';
    }

    public static function getPluralLabel(): string
    {
        return 'Груз';
    }


    public static function getNavigationLabel(): string
    {
        $user = auth()->user();

        if ($user?->hasRole('admin')) {
            return 'Все грузы';
        }

        return 'Мои грузы';
    }

    public static function getPluralModelLabel(): string
    {
        $user = auth()->user();

        if ($user?->hasRole('admin')) {
            return 'Все грузы';
        }

        return 'Мои грузы';
    }
    public static function getNavigationBadge(): ?string
    {
      $user = auth()->user();
      if ($user->hasRole('admin')) 
        return Cargo::count();
    return Cargo::where('user_id', auth()->id())->count();
}


public static function form(Forms\Form $form): Forms\Form
{
    return $form->schema([
           Forms\Components\TextInput::make('load_city')->label('Погрузка')->required()->required(),

        Forms\Components\Select::make('load_country')
        ->label('Страна погрузки')
    ->options(config('countries.iso')) // ← ключи ISO, значения русские
    ->searchable()->required()
    ->helperText('Определяется автоматически, можно изменить вручную.'),

    Forms\Components\TextInput::make('unload_city')->label('Выгрузка')->required(),

    Forms\Components\Select::make('unload_country')
    ->label('Страна выгрузки')
    ->options(config('countries.iso')) // ← ключи ISO, значения русские
    ->searchable()->required()
    ->helperText('Определяется автоматически, можно изменить вручную.'),

    Forms\Components\TextInput::make('date_load_ui')
    ->label('Дата и время погрузки')
    ->extraInputAttributes([
        'class' => 'js-picker-load',
        'autocomplete' => 'off',
    ])
    ->reactive()
    ->dehydrated(false), // НЕ отправлять в Livewire!

    Forms\Components\Hidden::make('date_load')
    ->required(),

    Forms\Components\TextInput::make('date_unload_ui')
    ->label('Дата и время выгрузки')
    ->extraInputAttributes([
        'class' => 'js-picker-unload',
        'autocomplete' => 'off',
    ])
    ->reactive()
    ->dehydrated(false),

    Forms\Components\Hidden::make('date_unload')
    ->required(),

    Forms\Components\TextInput::make('distance')->label('Расстояние (км)')->numeric()->nullable()->disabled(),

    Forms\Components\Fieldset::make('Максимальный размер погрузки')
    ->schema([
        Forms\Components\TextInput::make('max_length')
            ->numeric()->required()
            ->label('Длина (см)'),

        Forms\Components\TextInput::make('max_width')
            ->numeric()->required()
            ->label('Ширина (см)'),

        Forms\Components\TextInput::make('max_height')
            ->numeric()->required()
            ->label('Высота (см)'),
    ])
    ->columns(3),

    Forms\Components\Select::make('platform_type_id')->label('Тип платформы')->relationship('platformType', 'name'),
    Forms\Components\Select::make('loading_type_id')->label('Тип погрузки')->relationship('loadingType', 'name')->placeholder('мешки')->required(),

    Forms\Components\TextInput::make('cargo_type')->label('Тип груза')->placeholder('палеты')->required(),

    Forms\Components\TextInput::make('price')->label('Цена')->numeric(),

    Forms\Components\Select::make('price_unit_id')
    ->label('Валюта / ед. изм.')
    ->relationship('priceUnit', 'name'),

    Forms\Components\Select::make('payment_type')
    ->label('Тип оплаты')
    ->options([
        'cash' => 'Наличный',
        'bank' => 'Безналичный',
    ])->placeholder('Договорная')
    ->helperText(fn ($get) =>
        $get('payment_type') ? null : 'Договорная'
    ),

    Forms\Components\Textarea::make('comment')->label('Комментарий'),

    Forms\Components\Toggle::make('is_active')
    ->label('Статус груза')
    ->onColor('success')
    ->offColor('danger')
    ->onIcon('heroicon-s-check-circle')
    ->offIcon('heroicon-s-x-circle')
    ->default(true),
]);
}


    protected function getTableRedirectUrl(): string
{
    return request()->fullUrl();
}



public static function getPages(): array
{
    return [
        'index'  => Pages\ListCargos::route('/'),
        'create' => Pages\CreateCargo::route('/create'),
        'edit'   => Pages\EditCargo::route('/{record}/edit'),
    ];
}

public static function canEdit($record): bool
{
    $user = auth()->user();
    return $user && $user->isProfileComplete() && ! $user->isDeactivated();
}

public static function canDelete($record): bool
{
    $user = auth()->user();
    return $user && ! $user->isDeactivated();
}
}