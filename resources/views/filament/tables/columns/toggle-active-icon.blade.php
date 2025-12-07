@php
    $icon = $record->is_active
        ? 'heroicon-s-check-circle'
        : 'heroicon-s-x-circle';

    $color = $record->is_active ? 'text-green-600' : 'text-red-600';
@endphp

<div
    class="cursor-pointer"
    x-data
    @click="$dispatch('cargo-toggle', { id: {{ $record->id }} })"
>
    @if ($record->is_active)
        <x-heroicon-s-check-circle class="w-5 h-5 text-green-500" />
    @else
        <x-heroicon-s-x-circle class="w-5 h-5 text-red-500" />
    @endif
</div>