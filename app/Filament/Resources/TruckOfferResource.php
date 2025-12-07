<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TruckOfferResource\Pages;
use App\Models\TruckOffer;
use Filament\Forms;
use Filament\Tables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class TruckOfferResource extends \Filament\Resources\Resource
{
    protected static ?string $model = TruckOffer::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Машины на доске';
    protected static ?string $pluralModelLabel = 'Машины на доске';

    public static function shouldRegisterNavigation(): bool
    {
        return 0;
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Select::make('truck_id')
            ->label('Моя машина')
            ->options(
                \App\Models\Truck::query()
                ->where('user_id', Auth::id())
                ->where('is_active', true)
                ->pluck('brand', 'id')
            )
            ->required(),

            Forms\Components\TextInput::make('load_city')->label('Город погрузки'),
            Forms\Components\TextInput::make('unload_city')->label('Город выгрузки'),
            Forms\Components\TextInput::make('price')->label('Цена'),
            Forms\Components\Textarea::make('comment')->label('Комментарий'),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
        ->modifyQueryUsing(function ($query) {
            $user = auth()->user();

            if (!$user->hasRole('admin')) {
                $query->where('user_id', $user->id);
            }

            return $query;
        })
        ->columns([
            Tables\Columns\TextColumn::make('truck.brand')->label('Марка авто'),
            Tables\Columns\TextColumn::make('truck.plate_number')
            ->label('Номер машины')
            ->tooltip('Видно только вам'),
            Tables\Columns\TextColumn::make('truck.platformType.name')->label('Тип платформы'),
            Tables\Columns\TextColumn::make('truck.capacity')->label('Грузоподъёмность (т)'),
            Tables\Columns\TextColumn::make('truck.loading_type')
            ->label('Погрузка')
            ->formatStateUsing(fn ($state) => match ($state) {
                'rear' => 'Сзади',
                'side' => 'Сбоку',
                'top'  => 'Сверху',
                'any'  => 'Любая',
                default => '—',
            }),
            Tables\Columns\TextColumn::make('truck.volume')->label('Объём (м³)'),
            Tables\Columns\TextColumn::make('truck.max_size')->label('Макс. размер'),
            Tables\Columns\TextColumn::make('truck.comment')->label('Комментарий по машине')->limit(40),
            Tables\Columns\TextColumn::make('load_city')->label('Погрузка')->sortable(),
            Tables\Columns\TextColumn::make('unload_city')->label('Выгрузка')->sortable(),
            Tables\Columns\TextColumn::make('price')->label('Цена'),
            Tables\Columns\TextColumn::make('created_at')->label('Дата')->dateTime('d.m.Y H:i'),
        ])
            ->recordUrl(null)
        ->actions([
            Tables\Actions\EditAction::make()->label(''),
            Tables\Actions\DeleteAction::make()->label(''),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTruckOffers::route('/'),
            'create' => Pages\CreateTruckOffer::route('/create'),
            'edit'   => Pages\EditTruckOffer::route('/{record}/edit'),
        ];
    }
}
