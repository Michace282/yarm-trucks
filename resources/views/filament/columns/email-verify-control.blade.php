@php
    $record = $getRecord();

    if (! $record) {
        return; // защита от null
    }
@endphp

<div class="flex items-center gap-2">

    {{-- Иконка статуса --}}
    @if ($record->email_verified_at)
        <x-heroicon-s-check-circle class="w-5 h-5 text-green-600" />
    @else
        <x-heroicon-s-x-circle class="w-5 h-5 text-red-600" />
    @endif

    {{-- Кнопка активации Email через Filament Action --}}
    @if (! $record->email_verified_at)
        <x-filament::button
            color="info"
            size="xs"
            wire:click="$dispatch('open-modal', { 
                id: 'table-action', 
                action: { name: 'forceVerify', record: {{ $record->id }} } 
            })"
        >
            Активировать
        </x-filament::button>
    @endif

</div>