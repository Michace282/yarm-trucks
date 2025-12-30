@php
    $record = $getRecord();
@endphp
@php
    /** @var \App\Models\Cargo|null $record */
    $cargo = $record;

    if (! $cargo) {
        return;
    }

    $isCarrier = auth()->user()?->org_type === 'carrier';
    $isActive  = $cargo->cargo_status === \App\Enums\CargoStatusEnum::ACTIVE;
    $isBooked  = $cargo->cargo_status === \App\Enums\CargoStatusEnum::BOOKED;
@endphp

<span
    class="
        inline-flex items-center justify-center
        cursor-pointer
        {{ $isBooked ? 'text-orange-500' : 'text-gray-400' }}
        {{ $isBooked && ! $isCarrier ? 'animate-pulse' : '' }}
        {{ ! $isCarrier || ! $isActive ? 'opacity-40 cursor-not-allowed' : '' }}
    "
    title="{{ $isBooked ? 'Предложение отправлено' : 'Забрать груз' }}"
    @if($isCarrier && $isActive)
        onclick="openBookCargoModal({{ $cargo->id }})"
    @endif
>
    <x-heroicon-o-hand-raised class="w-5 h-5"/>
</span>

