<?php

namespace App\Livewire\Filament\Tables;

use Livewire\Component;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Contracts\HasTable;

use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Contracts\TranslatableContentDriver;
use App\Models\Cargo;

class ActiveCargosTable extends Component  implements  HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithForms;

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                   $query = Cargo::query()
        ->where('is_active', true)->where('is_archived', false);
              /*  if (auth()->user()->org_type == 'carrier') {
                    $query
        ->whereDate('date_load', today()); // только сегодня
                }*/
    

    return $query;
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
                ->dateTime('d.m.Y H:i'),

            Tables\Columns\TextColumn::make('date_unload')
                ->label('Дата выгрузки')
                ->dateTime('d.m.Y H:i'),

            Tables\Columns\TextColumn::make('distance')->label('Км')->sortable(),

            Tables\Columns\TextColumn::make('weight')
                ->label('Вес')
                ->formatStateUsing(fn($state) => $state ? $state . ' т' : '—'),

            Tables\Columns\TextColumn::make('cargo_type')->label('Тип груза')->wrap(),
            Tables\Columns\TextColumn::make('size')->label('Размер')->wrap(),

            Tables\Columns\TextColumn::make('platformType.name')->label('Тип платформы'),
            Tables\Columns\TextColumn::make('loadingType.name')->label('Тип погрузки'),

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

            Tables\Columns\IconColumn::make('is_active')
                ->label('Статус')
                ->boolean()
                ->trueIcon('heroicon-s-check-circle')
                ->trueColor('success')
                ->falseIcon('heroicon-s-x-circle')
                ->falseColor('danger'),

            Tables\Columns\TextColumn::make('available_from')
                ->label('Дата')
                ->dateTime('d.m.Y'),
        
            ])
            ->emptyStateHeading('Грузы не найдены')
->emptyStateDescription('Нет ни одного активного груза.')
            ->actions([
    Tables\Actions\Action::make('archive')
        ->label('Архивировать')
        ->icon('heroicon-o-archive-box')
        ->color('warning')
        ->requiresConfirmation()
        ->modalHeading('Отправить в архив?')
        ->modalDescription('Груз будет скрыт из активных и попадёт в архив.')
        ->action(function ($record) {
            $record->update(['is_archived' => true]);
            $record->update(['is_active' => false]);
        })->visible(fn () => auth()->user()->hasRole('admin')),
])
            ->bulkActions([
    Tables\Actions\DeleteBulkAction::make()
        ->label('Удалить выбранные')->visible(fn () => auth()->user()->hasRole('admin')),

    Tables\Actions\BulkAction::make('archiveSelected')
        ->label('Архивировать выбранные')
        ->icon('heroicon-o-archive-box')
        ->requiresConfirmation()
        ->modalHeading('Архивировать выбранные?')->visible(fn () => auth()->user()->hasRole('admin'))
        ->modalDescription('Все выбранные грузы будут перемещены в архив.')
        ->action(function ($records) {
    foreach ($records as $record) {
        $record->update(['is_archived' => true]);
    }
})
])
            ->paginated(false)
            ->heading('Активные грузы');
    }

    public function render()
    {
        return view('livewire.filament.tables.active-cargos-table');
    }
}
