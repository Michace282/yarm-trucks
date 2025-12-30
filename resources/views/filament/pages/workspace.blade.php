<x-filament-panels::page>
    <div class="space-y-10">
        @php $user = auth()->user(); @endphp

        {{-- Для администратора --}}
        @if($user->hasRole('admin'))
            <div>
                <h2 class="text-xl font-bold mb-3">Активные грузы</h2>
                @livewire('filament.tables.active-cargos-table')
            </div>

            <div class="mt-10">
                <h2 class="text-xl font-bold mb-3">Активные машины</h2>
                @livewire('filament.tables.active-trucks-table')
            </div>

        {{-- Для перевозчика --}}
        @elseif($user->org_type === 'carrier')
            <h2 class="text-xl font-bold mb-3">Активные грузы</h2>
            @livewire('filament.tables.active-cargos-table')

        {{-- Для отправителя --}}
        @elseif($user->org_type === 'shipper')
            <h2 class="text-xl font-bold mb-3">Активные машины</h2>
            @livewire('filament.tables.active-trucks-table')
             <h2 class="text-xl font-bold mb-3">Предлагаемые грузы</h2>
            @livewire('filament.tables.carrier-cargos-table')

        @else
            <div class="text-gray-500 italic text-sm">Нет данных для отображения.</div>
        @endif
    </div>
</x-filament-panels::page>
