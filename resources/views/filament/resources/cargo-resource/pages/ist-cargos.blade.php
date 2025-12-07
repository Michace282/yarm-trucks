<x-filament::page>
    @php $user = auth()->user(); @endphp

    {{-- 🔴 Профиль не заполнен --}}
    @if (! $user->isProfileComplete())
        <div class="mb-4 p-4 rounded-xl bg-red-600">
            Профиль не заполнен! Ваши грузы не публикуются.
        </div>
    @elseif ($user->isDeactivated())
        <div class="mb-4 p-4 rounded-xl bg-orange-500">
            Профиль деактивирован — ваши грузы не публикуются. Обратитесь в администрацию.
        </div>
    @endif

    {{-- Таблица грузов --}}
    {{ $this->table }}
</x-filament::page>