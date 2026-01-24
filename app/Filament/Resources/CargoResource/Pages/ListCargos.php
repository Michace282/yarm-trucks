<?php

namespace App\Filament\Resources\CargoResource\Pages;

use App\Filament\Resources\CargoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Filament\Forms;

class ListCargos extends ListRecords
{
    use Tables\Concerns\InteractsWithTable;

    protected static string $resource = CargoResource::class;

    #[Url(as: 'archive')]
    public bool $isArchiveMode = false;

    protected function getTableQuery(): ?Builder
    {
        $query = CargoResource::getEloquentQuery();

        if (! auth()->user()->hasRole('admin')) {
            $query->where('user_id', auth()->id());
        }

        $query->where('is_archived', $this->isArchiveMode);

        return $query->orderBy('created_at', 'desc');
    }

    public function getTitle(): string
    {
       $user = auth()->user();

        return $this->isArchiveMode ? ($user?->hasRole('admin') ? 'Архив всех грузов' : 'Архив моих грузов') : ($user?->hasRole('admin') ? 'Все грузы' : 'Мои грузы');
    }

    protected function getHeaderActions(): array
    {
        $user = auth()->user();
        $blocked = ! $user->isProfileComplete() || $user->isDeactivated();

        if ($user->hasRole('admin')) return [];

        return [
            Actions\CreateAction::make()
    ->label('Создать груз')
    ->modalHeading('Создание нового груза')
    ->modalSubmitActionLabel('Сохранить')
    ->modalCancelActionLabel('Отмена')
     ->form(fn () => CargoResource::form([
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
    ->default(true),]
    )->getSchema()),

            Actions\Action::make('toggleArchive')
                ->label($this->isArchiveMode ? 'Мои грузы' : 'Архив')
                ->icon($this->isArchiveMode ? 'heroicon-o-arrow-left' : 'heroicon-o-archive-box')
                ->url(fn () => route('filament.admin.resources.cargos.index', [
                    'archive' => $this->isArchiveMode ? null : true
                ])),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())   // ← ЭТО ОБЯЗАТЕЛЬНО!
            ->columns([
                 Tables\Columns\TextColumn::make('id')->label('ID'),
                  Tables\Columns\TextColumn::make('user_id')
    ->label('Цена')
    ->formatStateUsing(function ($state, $record) {
        return "{$record->user->name}<br>{$record->user->email}";
    })
    ->label('Отправитель')
    ->html()->visible(fn () => auth()->user()->hasRole('admin'))
    ->sortable(),
                Tables\Columns\TextColumn::make('load_city')
                    ->label('Погрузка')
                    ->formatStateUsing(fn ($state, $record) => $record->load_country_flag_url
                        ? "<div class='flex items-center gap-2'><span>{$state}</span><img src='{$record->load_country_flag_url}' class='h-4 w-6 rounded-sm border' /></div>"
                        : $state)
                    ->html()
                    ->sortable(),

                Tables\Columns\TextColumn::make('unload_city')
                    ->label('Выгрузка')
                    ->formatStateUsing(fn ($state, $record) => $record->unload_country_flag_url
                        ? "<div class='flex items-center gap-2'><span>{$state}</span><img src='{$record->unload_country_flag_url}' class='h-4 w-6 rounded-sm border' /></div>"
                        : $state)
                    ->html()
                    ->sortable(),

                Tables\Columns\TextColumn::make('date_load')
    ->label('Дата погрузки/выгрузки')
    ->formatStateUsing(function ($state, $record) {

        $load = $record->date_load
            ? $record->date_load->format('d.m.Y')
            : '—';

        $unload = $record->date_unload
            ? $record->date_unload->format('d.m.Y')
            : '—';

        return "{$load} - {$unload}";
    })
    ->html()
    ->sortable(),
                Tables\Columns\TextColumn::make('distance')->label('Км')->sortable(),
                Tables\Columns\TextColumn::make('weight')->label('Вес')->formatStateUsing(fn ($state) => $state ? $state . ' т' : '—'),
                Tables\Columns\TextColumn::make('cargo_type')->label('Тип груза')->wrap(),
                Tables\Columns\TextColumn::make('platformType.name')->label('Тип платформы'),
                Tables\Columns\TextColumn::make('loadingType.name')->label('Тип погрузки'),

              Tables\Columns\TextColumn::make('price')
    ->label('Цена')
    ->formatStateUsing(function ($state, $record) {

        // 1️⃣ Цена + единица
        $price = $state && $record->priceUnit?->name
            ? $state . ' ' . $record->priceUnit->name
            : '—';

        // 2️⃣ Тип оплаты (коротко)
        $payment = match ($record->payment_type) {
            'cash' => 'Нал',
            'cashless' => 'Безнал',
            default => '',
        };

        return "{$price}<br>{$payment}";
    })
    ->html()
    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')->label('Дата')->dateTime('d.m.Y'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Статус')
                    ->boolean()
                    ->trueIcon('heroicon-s-check-circle')
                    ->falseIcon('heroicon-s-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->action(
                        Tables\Actions\Action::make('toggleStatus')
                            ->requiresConfirmation()
                            ->modalHeading(fn ($record) => $record->is_active ? 'Деактивировать?' : 'Активировать?')
                            ->action(fn ($record) => $record->update(['is_active' => ! $record->is_active]))
                    ),

         Tables\Columns\TextColumn::make('book_cargo')
    ->label('')
    ->view('filament.tables.columns.book-cargo')
    ->viewData([
        'record' => fn ($record) => $record,
    ]),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('is_active')->label('Статус')->options([1 => 'Активные', 0 => 'Деактивированные']),
                Tables\Filters\SelectFilter::make('payment_type')->label('Оплата')->options(['cash' => 'Наличный', 'bank' => 'Безналичный']),
            ])

            ->actions([
             Tables\Actions\Action::make('editRedirect')
    ->label('')
    ->icon('heroicon-o-pencil-square')
    ->color('primary')
    ->tooltip('Редактировать')
    ->action(null)                // выключаем modal-экшн
    ->modal(false)                // отключаем рендер модалки совсем
    ->modalHeading(false)
    ->modalSubmitAction(false)
    ->modalCancelAction(false)
    ->url(fn ($record) => route('filament.admin.resources.cargos.edit', $record))
    ->openUrlInNewTab(false),    // открывать в этом же окне,

                Tables\Actions\Action::make('toggleArchive')
                    ->label('')
                    ->icon(fn () => $this->isArchiveMode ? 'heroicon-o-arrow-uturn-left' : 'heroicon-o-archive-box')
                    ->color('warning')
                    ->tooltip(fn () => $this->isArchiveMode ? 'Вернуть из архива' : 'В архив')
                    ->requiresConfirmation()
                    ->modalHeading(fn () => $this->isArchiveMode ? 'Вернуть груз?' : 'Архивировать груз?')
                    ->action(fn ($record) => $record->update([
                        'is_archived' => ! $this->isArchiveMode,
                        'is_active'   => ! $this->isArchiveMode,
                    ]))
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),

                Tables\Actions\DeleteAction::make() ->label('')
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->label('Удалить выбранные')
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),

                Tables\Actions\BulkAction::make('toggleArchive')
                    ->label(fn () => $this->isArchiveMode ? 'Вернуть из архива' : 'Архивировать выбранные')
                    ->icon(fn () => $this->isArchiveMode ? 'heroicon-o-arrow-uturn-left' : 'heroicon-o-archive-box')
                    ->color(fn () => $this->isArchiveMode ? 'success' : 'warning')
                    ->requiresConfirmation()
                    ->action(fn ($records) => $records->each->update([
                        'is_archived' => ! $this->isArchiveMode,
                        'is_active'   => ! $this->isArchiveMode,
                    ]))
                    ->visible(fn () => ! auth()->user()->hasRole('admin')),
            ])

            ->actionsColumnLabel('Действия')
            ->recordClasses(fn ($record) => $record->is_active ? ($record->cargo_status === \App\Enums\CargoStatusEnum::BOOKED ? 'buketirovan' : '') : 'truck-inactive');
    }
}