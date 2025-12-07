{{-- resources/views/filament/custom-auth-layout.blade.php --}}
<x-filament-panels::layout.simple>
    @vite([
        'node_modules/bootstrap/dist/css/bootstrap.min.css',
        'resources/css/all.css',
        'node_modules/magnific-popup/dist/magnific-popup.css',
        'node_modules/slick-slider/slick/slick.css',
        'node_modules/slick-slider/slick/slick-theme.css',
        'resources/css/nice-select.css',
        'resources/css/typography.css',
        'node_modules/aos/dist/aos.css',
        'resources/css/style.css',
        'resources/css/responsive.css',
    ])

    @filamentStyles
    @vite(['resources/js/main.js'])
@filamentScripts
@livewireScripts
    @livewireStyles
    <style>.header-area-3 {
    position: absolute;
    width: 100%;
    top: 0;
    left: 0;
}</style>
    {{-- 🔥 Твой navbar — ДО Filament формы --}}
    @include('layouts.partials.header.navbar')
    @include('layouts.partials.header.mobile-nav')

    {{-- 🔥 Filament контейнер логина (НЕ ОБОРАЧИВАЕМ!) --}}
    {{ $slot }}

</x-filament-panels::layout.simple>
