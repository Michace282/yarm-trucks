<?php

namespace App\Livewire\Filament\Tables;

use App\Models\Truck;
use Filament\Tables;
use Filament\Tables\Table;
use Livewire\Component;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Contracts\HasTable;
use App\Services\ChatService;
use App\Models\User;
use Illuminate\Support\HtmlString;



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
            Tables\Columns\TextColumn::make('id')->label('ID'),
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
    ),
          Tables\Columns\TextColumn::make('platformType.name')->label('Тип платформы'),
          Tables\Columns\TextColumn::make('volume')
                ->label('Обьем')
                ->formatStateUsing(fn($state) => $state ? $state . ' т' : '—'),
          Tables\Columns\TextColumn::make('capacity')->label('Грузоподъёмность'),
          Tables\Columns\TextColumn::make('max_size')->label('Размер')->wrap(),
          Tables\Columns\TextColumn::make('comment')->label('Комментарий')->wrap(),
          Tables\Columns\TextColumn::make('available_from')
          ->label('Дата')
          ->dateTime('d.m.Y')->sortable(),

Tables\Columns\TextColumn::make('chat')
    ->label('Чат')
    ->visible(fn () => !auth()->user()->hasRole('admin'))
    ->state(fn ($record) =>  $record)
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
   data-truck-id="{$state->id}">
   Начать чат
</a>
HTML);
        }
                  $last = $chat->lastMessage;
                   $date = '';
            $unread = '';
            $text = 'Начать чат';
            $is_read = '';

        if ($last) {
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
        ->defaultSort('available_from', 'desc')->paginated(false)
        ->heading('')->poll('2s');
    }

    public function render()
    {
        return view('livewire.filament.tables.active-trucks-table');
    }
}
