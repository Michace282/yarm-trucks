<?php

namespace App\Filament\Resources\TruckResource\Pages;

use App\Filament\Resources\TruckResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTrucks extends ListRecords
{
    protected static string $resource = TruckResource::class;



    protected function getHeaderActions(): array
    {
        $user = auth()->user();
        $blocked = ! $user->isProfileComplete() || $user->isDeactivated();

         if ($user->hasRole('admin')) 
            return [];

        return [
        // === Добавить машину ===
            \Filament\Actions\Action::make('addTruck')
            ->label('Добавить машину')
            ->icon('heroicon-o-plus')
            ->disabled($blocked)
            ->modalHeading('Добавление машины')
            ->modalWidth('xl')
            ->form([
                \Filament\Forms\Components\TextInput::make('city')
    ->label('Город')
    ->required(),

\Filament\Forms\Components\Select::make('country')
    ->label('Страна')
    ->options(config('countries.iso'))
    ->searchable()
    ->helperText('Определяется автоматически, можно изменить вручную.'),

\Filament\Forms\Components\Fieldset::make('Максимальный размер погрузки')
    ->schema([
        \Filament\Forms\Components\TextInput::make('max_length')
            ->numeric()
            ->label('Длина (см)'),

        \Filament\Forms\Components\TextInput::make('max_width')
            ->numeric()
            ->label('Ширина (см)'),

        \Filament\Forms\Components\TextInput::make('max_height')
            ->numeric()
            ->label('Высота (см)'),
    ])
    ->columns(3),
                \Filament\Forms\Components\TextInput::make('brand')
                ->label('Марка авто')
                ->required(),
                \Filament\Forms\Components\TextInput::make('plate_number')
                ->label('Номер машины')
                ->hint('Видно только вам')
                ->required(),
                \Filament\Forms\Components\Select::make('platform_type_id')
                ->label('Тип платформы')
                ->relationship('platformType', 'name')
                ->required()->placeholder('мешки'),
                \Filament\Forms\Components\Select::make('loading_type')
                ->label('Погрузка')->placeholder('палеты')
                ->options([
                    'rear' => 'Сзади',
                    'side' => 'Сбоку',
                    'top'  => 'Сверху',
                    'any'  => 'Любая',
                ])
                ->required(),
                \Filament\Forms\Components\TextInput::make('capacity')
                ->label('Грузоподъёмность (т)'),
                \Filament\Forms\Components\TextInput::make('volume')
                ->label('Объём (м³)'),
                \Filament\Forms\Components\Textarea::make('comment')
                ->label('Комментарий по машине'),
                 \Filament\Forms\Components\Toggle::make('is_active')
    ->label('Статус машины')
    ->onColor('success')
    ->offColor('danger')
    ->onIcon('heroicon-s-check-circle')
    ->offIcon('heroicon-s-x-circle')
    ->default(true),
            ])
            ->action(function (array $data) {
                $data['user_id'] = auth()->id();
                \App\Models\Truck::create($data);
            }),

        // === Добавить машину в предложения ===
            \Filament\Actions\Action::make('addToOffers')
            ->label('Добавить машину на доску')
            ->icon('heroicon-o-truck')
            ->disabled($blocked)
            ->modalHeading('Добавление в предложения')
            ->modalWidth('lg')
            ->form([
                \Filament\Forms\Components\Select::make('truck_id')
                ->label('Моя машина')
                ->options(
                    \App\Models\Truck::query()
                    ->where('user_id', auth()->id())
                ->where('is_active', true) // ✅ только активные
                ->pluck('brand', 'id')
            )
                ->required(),
                \Filament\Forms\Components\TextInput::make('load_city')->label('Город погрузки'),
                \Filament\Forms\Components\TextInput::make('unload_city')->label('Город выгрузки'),
                \Filament\Forms\Components\TextInput::make('price')->label('Цена'),
                \Filament\Forms\Components\Textarea::make('comment')->label('Комментарий'),
               
            ])
            ->action(function (array $data) {
                \App\Models\TruckOffer::create([
                    'truck_id' => $data['truck_id'],
                    'user_id' => auth()->id(),
                    'load_city' => $data['load_city'],
                    'unload_city' => $data['unload_city'],
                    'price' => $data['price'],
                    'comment' => $data['comment'] ?? null,
                ]);
            }),
        ];
    }
}