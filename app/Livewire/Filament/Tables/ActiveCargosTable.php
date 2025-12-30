<?php

namespace App\Livewire\Filament\Tables;

use Livewire\Component;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Contracts\HasTable;
use App\Enums\CargoStatusEnum;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Contracts\TranslatableContentDriver;
use App\Models\Cargo;
use App\Services\ChatService;
use App\Models\User;
use Illuminate\Support\HtmlString;
use Filament\Tables\Columns\TextColumn;



class ActiveCargosTable extends Component  implements  HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithForms;

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }

  
    protected $listeners = [
    'openBookedCargoModal',
     'openBookCargoModal',
       'confirmBookCargo',
];

public int $bookedCargoId;

public function openBookedCargoModal(int $cargoId): void
{
    $this->bookedCargoId = $cargoId;

     $this->dispatch('openBookedCargoModal', cargoId: $cargoId);
}


    public int $bookingCargoId;
    public ?int $selectedTruckId = null;

    public function openBookCargoModal(int $cargoId): void
    {
        $this->bookingCargoId = $cargoId;
        $this->selectedTruckId = null;

        $this->dispatch('openBookCargoModal', cargoId: $cargoId);

    }

    public function confirmBookCargo(int $cargoId, int $truckId): void
{
    $cargo = Cargo::findOrFail($cargoId);



    if ($cargo->cargo_status !== CargoStatusEnum::ACTIVE) {
        return;
    }

    $cargo->update([
        'cargo_status'      => CargoStatusEnum::BOOKED,
        'booked_by_user_id' => auth()->id(),
        'booked_truck_id'   => $truckId,
        'booked_at'         => now(),
    ]);

}

    public function confirmBooking(): void
    {
        $this->validate([
            'selectedTruckId' => 'required|exists:trucks,id',
        ]);

        $cargo = Cargo::findOrFail($this->bookingCargoId);

    // защита
        if ($cargo->cargo_status !== CargoStatusEnum::ACTIVE) {
            return;
        }

        $cargo->update([
            'cargo_status'      => CargoStatusEnum::BOOKED,
            'booked_by_user_id' => auth()->id(),
            'booked_truck_id'   => $this->selectedTruckId,
            'booked_at'         => now(),
        ]);

    // закрываем popup
        $this->dispatch('close-book-cargo-modal');

    // обновляем таблицу
        $this->reset(['bookingCargoId', 'selectedTruckId']);
    }

    public function table(Table $table): Table
    {
        return $table
        ->query(function (): Builder {
           $query = Cargo::query()
           //->availableForCarriers()
           ->where('is_active', true)->where('is_archived', false);
              /*  if (auth()->user()->org_type == 'carrier') {
                    $query
        ->whereDate('date_load', today()); // только сегодня
    }*/
    

    return $query;
})
        ->recordClasses(function ($record) {
            if ($record->date_load && $record->date_load < now()) {
        return 'cargo-overdue';   // Светло-серая подсветка
    }
    return '';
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
          ->html()->sortable(),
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
          ->html()->sortable(),
          Tables\Columns\TextColumn::make('date_load')
          ->label('Дата погрузки')
          ->dateTime('d.m.Y H:i')->sortable(query: function ($query, $direction) {
    // NULL всегда в конец
            return $query
        ->orderByRaw("date_load IS NULL") // false(0) -> true(1)
        ->orderBy('date_load', $direction);
}), // ← по умолчанию DESC,

          Tables\Columns\TextColumn::make('date_unload')
          ->label('Дата выгрузки')
          ->dateTime('d.m.Y H:i')->sortable(),

          Tables\Columns\TextColumn::make('distance')->label('Км')->sortable(),

          Tables\Columns\TextColumn::make('weight')
          ->label('Вес')
          ->formatStateUsing(fn($state) => $state ? $state . ' т' : '—')->sortable(),

          Tables\Columns\TextColumn::make('cargo_type')->label('Тип груза')->wrap()->sortable(),
          Tables\Columns\TextColumn::make('size')->label('Размер')->wrap()->sortable(),

          Tables\Columns\TextColumn::make('platformType.name')->label('Тип платформы')->sortable(),
          Tables\Columns\TextColumn::make('loadingType.name')->label('Тип погрузки')->sortable(),

          Tables\Columns\TextColumn::make('price')
          ->label('Цена')
          ->formatStateUsing(function ($state, $record) {
            if (!$state || !$record->priceUnit?->name) return '—';
            return $state . ' ' . $record->priceUnit->name;
        })->sortable(),

          Tables\Columns\TextColumn::make('payment_type')
          ->label('Оплата')
          ->badge()
          ->formatStateUsing(fn($state) => $state === 'cash' ? 'Наличный' : 'Безналичный')
          ->color(fn($state) => $state === 'cash' ? 'success' : 'warning')->sortable(),
          Tables\Columns\IconColumn::make('is_active')
          ->label('Статус')

    // 1️⃣ Переопределяем состояние колонки 
          ->state(function ($record) {
            if ($record->date_load && $record->date_load < now()) {
            return 'overdue'; // просроченный
        }

        return $record->is_active ? 'active' : 'inactive';
    })

    // 2️⃣ Выбираем иконку по состоянию
          ->icon(fn ($state) => match ($state) {
            'overdue'  => 'heroicon-s-exclamation-triangle',
            'active'   => 'heroicon-s-check-circle',
            'inactive' => 'heroicon-s-x-circle',
            default    => 'heroicon-s-question-mark-circle',
        })

    // 3️⃣ Цвет по состоянию
          ->color(fn ($state) => match ($state) {
        'overdue'  => 'warning', // Оранжевый
        'active'   => 'success', // Зелёный
        'inactive' => 'danger',  // Красный
        default    => 'secondary',
    })

    // 4️⃣ Tooltip (по желанию)
          ->tooltip(fn ($state) => match ($state) {
            'overdue'  => 'Просрочен',
            'active'   => 'Активный',
            'inactive' => 'Неактивный',
            default    => '',
        }),

          Tables\Columns\TextColumn::make('cargo_status')
          ->badge()
          ->formatStateUsing(fn ($state) => $state->label())
          ->color(fn ($state) => $state->color()),

         TextColumn::make('book_cargo')
    ->label('')
    ->view('filament.tables.columns.book-cargo')
    ->viewData([
        'record' => fn ($record) => $record,
    ]),

          Tables\Columns\TextColumn::make('created_at')
          ->label('Дата')
          ->dateTime('d.m.Y'),
          Tables\Columns\TextColumn::make('chat')
          ->label('Чат')
          ->state(fn ($record) => $record)
          ->formatStateUsing(function ($state) {

            if (!$state || !auth()->id()) {
                return '—';
            }

            $chat = ChatService::getOrCreateChat(
                auth()->id(),
                $state->user_id
            );

            $last = $chat->lastMessage;

        // =========================
        // НЕТ СООБЩЕНИЙ
        // =========================
            if (!$last) {
                return new HtmlString(<<<HTML
                    <a class="lastMessage text-dark"
                    href="javascript:void(0)"
                    data-user-id="{$state->user_id}"
                    data-cargo-id="{$state->id}"
                    data-bs-toggle="modal"
                    data-bs-target="#dialog-modal">
                    Начать чат
                </a>
                HTML);
            }

            $date = $last->created_at->format('m/d/Y h:i A');
            $text = e($last->message);

            $unread = (
                $last->to_user_id === auth()->id()
                && !$last->is_read
            )
            ? "<i class='fas fa-comment blink text-danger'></i>"
            : "";

            $is_read = $last->is_read ? '<i title="Message is read" style="font-size:10px;" class="fas fa-check-double"></i>' : '  <i style="font-size:10px;; " title="Message is no read" class="fas fa-check"></i>';

        // =========================
        // ЕСТЬ СООБЩЕНИЕ
        // =========================
            return new HtmlString(<<<HTML
                <a class="lastMessage text-dark w-100 d-flex position-relative"
                href="javascript:void(0)"
                data-user-id="{$state->user_id}"
                   data-cargo-id="{$state->id}"
                data-bs-toggle="modal"
                data-bs-target="#dialog-modal">

                <div class="w-100 bg-light rounded px-2 py-1 message-card">
                    <div class="d-flex align-items-center">
                        <small>{$date}</small>
                        <div class="ms-auto"></div>
                        {$unread}
                    </div>
                    <div class="message-text">{$text}</div>
                    {$is_read}    
                </div>
            </a>
            HTML);
        }),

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
->filters([
    Tables\Filters\Filter::make('overdue')
    ->label('Просроченные грузы')
    ->query(fn(Builder $query) =>
        $query->where('date_load', '<', now())
    ),
])->defaultSort('date_load', 'desc')->paginated(false)
->heading('')->poll('2s');
}

public function render()
{
    return view('livewire.filament.tables.active-cargos-table');
}
}
