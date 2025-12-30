@php
    $record = $getRecord();
@endphp

@php
    /** @var \App\Models\Cargo|null $record */
    $cargo = $record;

    if (! $cargo) {
        return;
    }

    $isOwner  = auth()->id() === $cargo->user_id;
    $isBooked = $cargo->cargo_status === \App\Enums\CargoStatusEnum::BOOKED;

    if (! $isOwner || ! $isBooked) {
        return;
    }
@endphp

<span
    class="inline-flex items-center justify-center cursor-pointer text-orange-500 animate-pulse"
    title="Перевозчик предлагает машину"
     onclick="openBookedCargoModal({{ $cargo->id }})"
>
    <x-heroicon-o-hand-raised class="w-5 h-5"/>
</span>
