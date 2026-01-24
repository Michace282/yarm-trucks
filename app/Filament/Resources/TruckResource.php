<?php
namespace App\Filament\Resources;

use App\Filament\Resources\TruckResource\Pages;
use App\Models\Truck;
use Filament\Forms;
use Filament\Tables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class TruckResource extends \Filament\Resources\Resource
{
    use InteractsWithTable;
    protected static ?string $model = Truck::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Мои машины';
    protected static ?string $pluralModelLabel = 'Мои машины';

    public static function getNavigationBadge(): ?string
    {
        $user = auth()->user();
        if ($user->hasRole('admin')) 
            return Truck::count();
        return Truck::where('user_id', auth()->id())->count();
    }

    public static function getLabel(): string
    {
        return 'машины';
    }

    public static function getPluralLabel(): string
    {
        return 'Машина';
    }


    public static function getNavigationLabel(): string
    {
        $user = auth()->user();

        if ($user?->hasRole('admin')) {
            return 'Все машины';
        }

        return 'Мои машины';
    }

    public static function getPluralModelLabel(): string
    {
        $user = auth()->user();

        if ($user?->hasRole('admin')) {
            return 'Все машины';
        }

        return 'Мои машины';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->org_type == 'carrier');
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('city')
    ->label('Город')
    ->required(),

Forms\Components\Select::make('country')
    ->label('Страна')
    ->options(config('countries.iso'))
    ->searchable()
    ->helperText('Определяется автоматически, можно изменить вручную.'),
        Forms\Components\TextInput::make('available_from_ui')
    ->label('Свободен с даты')
    ->extraInputAttributes([
        'class' => 'js-picker-free',
        'autocomplete' => 'off',
    ])
    ->reactive()
    ->dehydrated(false), // НЕ отправляем в Livewire

    Forms\Components\Hidden::make('available_from')
    ->dehydrated(true)  // ← обязательно!
    ->required()
    ->default(null),

Forms\Components\Fieldset::make('Максимальный размер погрузки')
    ->schema([
        Forms\Components\TextInput::make('max_length')
            ->numeric()
            ->label('Длина (см)'),

        Forms\Components\TextInput::make('max_width')
            ->numeric()
            ->label('Ширина (см)'),

        Forms\Components\TextInput::make('max_height')
            ->numeric()
            ->label('Высота (см)'),
    ])
    ->columns(3),
            Forms\Components\TextInput::make('brand')
            ->label('Марка авто')
            ->required(),
            Forms\Components\TextInput::make('plate_number')
            ->label('Номер машины')
            ->hint('Видно только вам')
            ->required(),
            Forms\Components\Select::make('platform_type_id')
            ->label('Тип платформы')
            ->relationship('platformType', 'name')
            ->required(),
            Forms\Components\Select::make('loading_type')
            ->label('Погрузка')
            ->options([
                'rear' => 'Сзади',
                'side' => 'Сбоку',
                'top'  => 'Сверху',
                'any'  => 'Любая',
            ])
            ->required(),
            Forms\Components\TextInput::make('capacity')
            ->label('Грузоподъёмность (т)'),
            Forms\Components\TextInput::make('volume')
            ->label('Объём (м³)'),
            Forms\Components\Textarea::make('comment')
            ->label('Комментарий по машине'),
             Forms\Components\Toggle::make('is_active')
    ->label('Статус машины')
    ->onColor('success')
    ->offColor('danger')
    ->onIcon('heroicon-s-check-circle')
    ->offIcon('heroicon-s-x-circle')
    ->default(true),
        ]);
    }

public static function table(Tables\Table $table): Tables\Table
{
    return $table
        ->recordUrl(null)
        ->modifyQueryUsing(function (Builder $query) {
            $user = auth()->user();
            // права
            if (! $user->hasRole('admin')) {
                $query->where('user_id', $user->id);
            }
            // сортировка по created_at desc
            return $query->orderBy('created_at', 'desc');
        })
        ->columns([
             Tables\Columns\TextColumn::make('id')->label('ID'),


              Tables\Columns\TextColumn::make('user_id')
    ->label('Цена')
    ->formatStateUsing(function ($state, $record) {
        return "{$record->user->organization_name}<br>{$record->user->email}";
    })
    ->label('Перевозчик')
    ->html()->visible(fn () => auth()->user()->hasRole('admin'))
    ->sortable(),

                  Tables\Columns\TextColumn::make('city')
          ->label('Город')
          ->formatStateUsing(function ($state, $record) {
            if (!$record->country) {
                return $state;
            }

            $iso = strtolower($record->country);

            return "<div class='flex items-center gap-2'>
            <span>{$state}</span>
            <img src='/flags/{$iso}.svg' class='h-4 w-6 rounded-sm border' />";
        })
          ->html()->sortable(),
            
                      Tables\Columns\TextColumn::make('brand')->label('Марка'),
         Tables\Columns\TextColumn::make('plate_number')
    ->label('Номер')
    ->visible(fn ($record) =>
        $record && auth()->id() === $record->user_id
    )->sortable(),
          Tables\Columns\TextColumn::make('platformType.name')->label('Тип платформы')->placeholder('мешки'),
          Tables\Columns\TextColumn::make('volume')
                ->label('Обьем')
                ->formatStateUsing(fn($state) => $state ? $state . ' т' : '—')->sortable(),
          Tables\Columns\TextColumn::make('capacity')->label('Грузоподъёмность')->sortable(),
          Tables\Columns\TextColumn::make('comment')->label('Комментарий')->wrap()->sortable(),
            Tables\Columns\IconColumn::make('is_active')
                ->label('Статус')
                ->boolean()
                ->trueIcon('heroicon-s-check-circle')
                ->falseIcon('heroicon-s-x-circle')
                ->trueColor('success')
                ->falseColor('danger')
                ->action(
                    Tables\Actions\Action::make('toggleStatusPopup')
                        ->modalHeading(fn($record) =>
                            $record->is_active ? 'Деактивировать груз?' : 'Активировать груз?'
                        )
                        ->modalDescription(fn($record) =>
                            $record->is_active
                            ? 'Груз станет недоступным.'
                            : 'Груз будет активирован.'
                        )
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            $record->update([
                                'is_active' => ! $record->is_active
                            ]);
                        })
                ),
                Tables\Columns\TextColumn::make('available_from')->label('Дата')->dateTime('d.m.Y'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('is_active')
                ->label('Статус')
                ->options([
                    1 => 'Активные',
                    0 => 'Деактивированные',
                ]),
            Tables\Filters\SelectFilter::make('payment_type')
                ->label('Оплата')
                ->options([
                    'cash' => 'Наличный',
                    'bank' => 'Безналичный',
                ]),
        ])
       ->actions([
                // Редактирование
                \Filament\Tables\Actions\EditAction::make()
                    ->successRedirectUrl(fn () => url()->previous())->label(''),

                // Одиночное действие: В архив / Из архива
                \Filament\Tables\Actions\Action::make('toggleArchive')
                    ->label('')
                    ->icon(fn ($record) => $record->is_archived
                        ? 'heroicon-o-arrow-uturn-left'
                        : 'heroicon-o-archive-box')
                    ->color('warning')
                    ->tooltip(fn ($record) => $record->is_archived
                        ? 'Вернуть из архива'
                        : 'В архив')
                    ->requiresConfirmation()
                    ->modalHeading(fn ($record) => $record->is_archived
                        ? 'Вернуть машину в активный список?'
                        : 'Архивировать машину?')
                    ->action(function ($record) {
                        $record->update([
                            'is_archived' => ! $record->is_archived,
                            'is_active'   => ! $record->is_active,
                        ]);
                    })
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),

                \Filament\Tables\Actions\DeleteAction::make()
                    ->visible(fn () => ! auth()->user()->hasRole('admin'))->label(''),
            ])
        ->actionsColumnLabel('Редактирование')
        // ✅ подпись колонки
        ->recordClasses(fn ($record) => $record->is_active ? null : 'truck-inactive')
        // ✅ bulkActions дублируется в твоём коде — оставь только один блок (я объединил выше)
       ->bulkActions([
                \Filament\Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),

                // МАССОВОЕ ДЕЙСТВИЕ: Архивировать ↔ Вернуть из архива
                \Filament\Tables\Actions\BulkAction::make('onArchive')
                    ->label(fn () => 'Архивировать выбранные')
                    ->icon(fn () => 'heroicon-o-archive-box')
                    ->color(fn () => 'warning')
                    ->requiresConfirmation()
                    ->modalHeading(fn () =>  'Архивировать выбранные машины?')
                    ->modalDescription(fn () => 'Машины исчезнут из активного списка и попадут в архив.')
                    ->action(function ($records) {

                        $records->each->update([
                            'is_archived' => 1,
                            'is_active'   => 0,
                        ]);
                    })
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),

                     \Filament\Tables\Actions\BulkAction::make('offArchive')
                    ->label(fn () =>  'Вернуть из архива')
                    ->icon(fn () =>
                     'heroicon-o-arrow-uturn-left'
                       )
                    ->color(fn () =>  'success' )
                    ->requiresConfirmation()
                    ->modalHeading(fn () =>
                       'Вернуть выбранные машины в активный список?')
                    ->modalDescription(fn () =>
                         'Машины снова появятся в основном списке и станут активными.')
                    ->action(function ($records) {

                        $records->each->update([
                            'is_archived' => 0,
                            'is_active'   => 1,
                        ]);
                    })
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),
            ]);
}

    protected function getTableRedirectUrl(): string
{
    return request()->fullUrl();
}


    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTrucks::route('/'),
            'create' => Pages\CreateTruck::route('/create'),
            'edit'   => Pages\EditTruck::route('/{record}/edit'),
        ];
    }
}