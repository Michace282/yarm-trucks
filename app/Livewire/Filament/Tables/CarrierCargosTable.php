<?php

namespace App\Livewire\Filament\Tables;

use Livewire\Component;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Cargo;
use App\Enums\CargoStatusEnum;
use Filament\Tables\Columns\TextColumn;
use App\Services\ChatService;
use Illuminate\Support\HtmlString;
use App\Models\User;

class CarrierCargosTable extends Component implements HasForms, HasTable
{
    use InteractsWithTable;
    use InteractsWithForms;

    public function makeFilamentTranslatableContentDriver(): ?\Filament\Support\Contracts\TranslatableContentDriver
    {
        return null;
    }

      protected $listeners = [
    'declineBooking',
     'acceptBooking',
];

      /**
 * ❌ Отказаться
 */
      public function declineBooking(int $cargoId): void
      {
        $cargo = Cargo::findOrFail($cargoId);

        if ($cargo->cargo_status !== CargoStatusEnum::BOOKED) {
            return;
        }

        $cargo->update([
            'cargo_status'      => CargoStatusEnum::ACTIVE,
            'booked_by_user_id' => null,
            'booked_truck_id'   => null,
            'booked_at'         => null,
        ]);

    }

/**
 * ✅ Принять
 */
public function acceptBooking(int $cargoId): void
{
    $cargo = Cargo::findOrFail($cargoId);

    if ($cargo->cargo_status !== CargoStatusEnum::BOOKED) {
        return;
    }

    $cargo->update([
        'cargo_status' => CargoStatusEnum::WAITING_LOAD,
    ]);

}


public function table(Table $table): Table
{
    return $table
    ->query(fn (): Builder =>
        Cargo::query()
        ->where('user_id', auth()->id())
        ->whereNot('cargo_status', 'active')
    )

    ->columns([
        Tables\Columns\TextColumn::make('id')->label('ID'),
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
       ->label('Статус')
       ->badge()
       ->formatStateUsing(fn ($state) => $state->label())
       ->color(fn ($state) => $state->color()),

       Tables\Columns\TextColumn::make('price')
       ->label('Цена')
       ->formatStateUsing(fn ($state, $record) =>
        $state && $record->priceUnit
        ? $state . ' ' . $record->priceUnit->name
        : '—'
    ),

       TextColumn::make('booked_notice')
       ->label('')
    ->state(fn ($record) => $record) // передаём весь record
    ->view('filament.tables.columns.booked-notice')
    ->viewData([
        'record' => fn ($record) => $record,
    ]),

    Tables\Columns\TextColumn::make('chat')
    ->label('Чат')
    ->state(fn ($record) => $record)
    ->formatStateUsing(function ($state) {

        if (!$state->user_id || !auth()->id()) {
            return '—';
        }

         $chat = ChatService::getTruckChat(

                $state->user_id,
                  auth()->id(),
                $state->id
            );

        // =========================
        // НЕТ СООБЩЕНИЙ
        // =========================
        if (!$chat) {
           
            return new HtmlString(<<<HTML
                    <a class="lastMessage text-dark"
                    href="javascript:void(0)"
                    data-user-id="{$state->user_id}"
                    data-cargo-id="{$state->id}">
                    Начать чат
            </a>
            HTML);
        }
         $last = $chat->lastMessage;
          $date = '';
            $unread = '';
            $text = 'Начать чат';
            $is_read = '';
        if ( $last) {
             $date = $last->created_at->format('m/d/Y h:i A');
        $text = e($last->message);

        $unread = (
            $last->to_user_id === auth()->id()
            && !$last->is_read
        )
        ? "<i class='fas fa-comment blink text-danger'></i>"
        : "";

        $is_read = $last->is_read ? '<i title="Message is read" style="font-size:10px;" class="fas fa-check-double"></i>' : '  <i style="font-size:10px;; " title="Message is no read" class="fas fa-check"></i>';

        }
       
        // =========================
        // ЕСТЬ СООБЩЕНИЕ
        // =========================
        return new HtmlString(<<<HTML
            <a class="lastMessage text-dark w-100 d-flex position-relative"
            href="javascript:void(0)"
            data-user-id="{$state->user_id}"
            data-cargo-id="{$chat->cargo_id}"
            data-truck-id="{$chat->truck_id}"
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

->heading('Перевозимые грузы')
->emptyStateHeading('Нет перевозимых грузов')
->emptyStateDescription('Вам ещё не одобрили ни один груз.')
->paginated(false)
->poll('5s');
}

public function render()
{
    return view('livewire.filament.tables.carrier-cargos-table');
}
}