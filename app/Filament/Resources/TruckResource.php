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
            // Режим архива
            if (request()->boolean('archive')) {
                $query->where('is_archived', true);
            } else {
                $query->where('is_archived', false);
            }
            // сортировка по created_at desc
            return $query->orderBy('created_at', 'desc');
        })
        ->columns([
            Tables\Columns\TextColumn::make('load_city')
                ->label('Погрузка')
                ->formatStateUsing(function ($state, $record) {
                    $flag = $record->load_country_flag_url;
                    if ($flag) {
                        return "<div class='flex items-center gap-2'>
                                    <span>{$state}</span>
                                    <img src='{$flag}' class='h-4 w-6 rounded-sm border' />
                                </div>";
                    }
                    return $state;
                })
                ->html()
                ->sortable(),
            Tables\Columns\TextColumn::make('unload_city')
                ->label('Выгрузка')
                ->formatStateUsing(function ($state, $record) {
                    $flag = $record->unload_country_flag_url;
                    if ($flag) {
                        return "<div class='flex items-center gap-2'>
                                    <span>{$state}</span>
                                    <img src='{$flag}' class='h-4 w-6 rounded-sm border' />
                                </div>";
                    }
                    return $state;
                })
                ->html()
                ->sortable(),
            Tables\Columns\TextColumn::make('date_load')
                ->label('Дата погрузки')
                ->dateTime('d.m.Y H:i')
                ->sortable(),
            Tables\Columns\TextColumn::make('date_unload')
                ->label('Дата выгрузки')
                ->dateTime('d.m.Y H:i')
                ->sortable(),
            Tables\Columns\TextColumn::make('distance')->label('Км')->sortable(),
            Tables\Columns\TextColumn::make('weight')
                ->label('Вес')
                ->formatStateUsing(fn($state) => $state ? $state . ' т' : '—'),
            Tables\Columns\TextColumn::make('cargo_type')->label('Тип груза')->wrap(),
            Tables\Columns\TextColumn::make('size')->label('Размер')->wrap(),
            Tables\Columns\TextColumn::make('platformType.name')->label('Тип платформы'),
            Tables\Columns\TextColumn::make('loadingType.name')->label('Тип погрузки'),
            // 👉 Объединённая цена + валюта
            Tables\Columns\TextColumn::make('price')
                ->label('Цена')
                ->formatStateUsing(function ($state, $record) {
                    if (!$state || !$record->priceUnit?->name) return '—';
                    return $state . ' ' . $record->priceUnit->name;
                })
                ->sortable(),
            Tables\Columns\TextColumn::make('payment_type')
                ->label('Оплата')
                ->badge()
                ->formatStateUsing(fn($state) => $state === 'cash' ? 'Наличный' : 'Безналичный')
                ->color(fn($state) => $state === 'cash' ? 'success' : 'warning'),
           
            Tables\Columns\TextColumn::make('created_at')
                ->label('Создан')
                ->dateTime('d.m.Y H:i'),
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
                        // ✅ КЛЮЧЕВОЕ: редирект после действия, чтобы сохранить ?archive=1
                        ->after(function () {
                            return redirect(request()->fullUrl());
                        })
                )
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make()
                ->label('Удалить выбранные'),
            Tables\Actions\BulkAction::make('archiveSelected')
                ->label('Архивировать выбранные')
                ->icon('heroicon-o-archive-box')
                ->requiresConfirmation()
                ->modalHeading('Архивировать выбранные?')
                ->modalDescription('Все выбранные грузы будут перемещены в архив.')
                ->action(function ($records) {
                    foreach ($records as $record) {
                        $record->update(['is_archived' => true]);
                    }
                })
                // ✅ КЛЮЧЕВОЕ: редирект после bulk action
                ->after(function () {
                    return redirect(request()->fullUrl());
                })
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
                    ->visible(fn () => ! auth()->user()->hasRole('admin'))
                    ->successRedirectUrl(fn () => url()->previous()),

                // Одиночное действие: В архив / Из архива
                \Filament\Tables\Actions\Action::make('toggleArchive')
                    ->label('')
                    ->icon(fn ($record) => $this->archive || $record->is_archived
                        ? 'heroicon-o-arrow-uturn-left'
                        : 'heroicon-o-archive-box')
                    ->color('warning')
                    ->tooltip(fn ($record) => $this->archive || $record->is_archived
                        ? 'Вернуть из архива'
                        : 'В архив')
                    ->requiresConfirmation()
                    ->modalHeading(fn ($record) => $this->archive || $record->is_archived
                        ? 'Вернуть груз в активный список?'
                        : 'Архивировать груз?')
                    ->action(function ($record) {
                        $record->update([
                            'is_archived' => ! $record->is_archived,
                            'is_active'   => ! $record->is_archived,
                        ]);
                    })
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),

                \Filament\Tables\Actions\DeleteAction::make()
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),
            ])
        ->actionsColumnLabel('Редактирование')
        // ✅ подпись колонки
        ->recordClasses(fn ($record) => $record->is_active ? null : 'truck-inactive')
        // ✅ bulkActions дублируется в твоём коде — оставь только один блок (я объединил выше)
       ->bulkActions([
                \Filament\Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),

                // МАССОВОЕ ДЕЙСТВИЕ: Архивировать ↔ Вернуть из архива
                \Filament\Tables\Actions\BulkAction::make('toggleArchive')
                    ->label(fn () => $this->archive ? 'Вернуть из архива' : 'Архивировать выбранные')
                    ->icon(fn () => $this->archive
                        ? 'heroicon-o-arrow-uturn-left'
                        : 'heroicon-o-archive-box')
                    ->color(fn () => $this->archive ? 'success' : 'warning')
                    ->requiresConfirmation()
                    ->modalHeading(fn () => $this->archive
                        ? 'Вернуть выбранные грузы в активный список?'
                        : 'Архивировать выбранные грузы?')
                    ->modalDescription(fn () => $this->archive
                        ? 'Грузы снова появятся в основном списке и станут активными.'
                        : 'Грузы исчезнут из активного списка и попадут в архив.')
                    ->action(function ($records) {
                        $shouldUnarchive = $this->archive;

                        $records->each->update([
                            'is_archived' => ! $shouldUnarchive,
                            'is_active'   => ! $shouldUnarchive,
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