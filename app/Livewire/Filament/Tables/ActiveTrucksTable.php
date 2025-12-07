<?php

namespace App\Livewire\Filament\Tables;

use App\Models\Truck;
use Filament\Tables;
use Filament\Tables\Table;
use Livewire\Component;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Contracts\HasTable;


use Illuminate\Database\Eloquent\Builder;


class ActiveTrucksTable extends Component implements  HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithForms;

    // ✅ обязательный метод
    public function makeFilamentTranslatableContentDriver(): ?\Filament\Support\Contracts\TranslatableContentDriver
    {
        return null;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Truck::query()->where('is_active', true)->where('is_archived', false))
            ->columns([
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
    ->html(),
                Tables\Columns\TextColumn::make('brand')->label('Марка'),
                Tables\Columns\TextColumn::make('plate_number')->label('Номер')->visible(fn () => (!auth()->user()->hasRole('admin') || auth()->user()->org_type !== 'shipper')),
                Tables\Columns\TextColumn::make('platformType.name')->label('Тип платформы'),
                Tables\Columns\TextColumn::make('capacity')->label('Грузоподъёмность'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i'),
            ])
            ->emptyStateHeading('Машины не найдены')
->emptyStateDescription('Нет ни одного активной машины.')
            ->bulkActions([
    Tables\Actions\DeleteBulkAction::make()
        ->label('Удалить')->visible(fn () => auth()->user()->hasRole('admin')),

    Tables\Actions\BulkAction::make('archive')
        ->label('Архивировать')
        ->icon('heroicon-o-archive-box')
        ->color('warning')
        ->requiresConfirmation()
        ->modalHeading('Архивировать выбранные машины?')
        ->modalDescription('Выбранные машины будут скрыты из активного списка и перемещены в архив.')
        ->action(function (\Illuminate\Database\Eloquent\Collection $records) {
            foreach ($records as $record) {
                $record->update([
                    'is_archived' => true,
                    'is_active'   => false,
                ]);
            }
        })->visible(fn () => auth()->user()->hasRole('admin')),
])
            ->paginated(false)
            ->heading('Активные машины');
    }

    public function render()
    {
        return view('livewire.filament.tables.active-trucks-table');
    }
}
