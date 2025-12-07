@props([
    'breadcrumbs' => [],
])

@php
    $iconClasses = 'fi-breadcrumbs-item-separator flex h-5 w-5 text-gray-400 dark:text-gray-500';
    $itemLabelClasses = 'fi-breadcrumbs-item-label text-sm font-medium text-gray-500 dark:text-gray-400';
@endphp

<nav style="display:none" {{ $attributes->class(['fi-breadcrumbs']) }}>
    <ol class="fi-breadcrumbs-list flex flex-wrap items-center gap-x-2">
        @foreach ($breadcrumbs as $url => $label)
            <li class="fi-breadcrumbs-item flex items-center gap-x-2">
                @if (! $loop->first)
                    <x-filament::icon
                        alias="breadcrumbs.separator"
                        icon="heroicon-m-chevron-right"
                        @class([
                            $iconClasses,
                            'rtl:hidden',
                        ])
                    />

                    <x-filament::icon
                        {{-- @deprecated Use `breadcrubs.separator.rtl` instead of `breadcrumbs.separator` for RTL. --}}
                        :alias="['breadcrumbs.separator.rtl', 'breadcrumbs.separator']"
                        icon="heroicon-m-chevron-left"
                        @class([
                            $iconClasses,
                            'ltr:hidden',
                        ])
                    />
                @endif

                @if (is_int($url))
                    <span class="{{ $itemLabelClasses }}">
                        {{ $label }}
                    </span>
                @else
                    <a
                        {{ \Filament\Support\generate_href_html($url) }}
                        class="{{ $itemLabelClasses }} transition duration-75 hover:text-gray-700 dark:hover:text-gray-200"
                    >
                        {{ $label }}
                    </a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@php $user = auth()->user(); @endphp
@if (! $user->hasRole('admin'))
{{-- 🔴 Профиль не заполнен --}}
@if (! $user->isProfileComplete())
    <div class="mb-4 flex items-start gap-2 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400">
        <x-filament::icon icon="heroicon-o-exclamation-circle" class="h-5 w-5 shrink-0 text-red-500" />
        <div>
            <strong class="font-semibold">Профиль не заполнен!</strong>
            <p class="mt-1">Ваши грузы не публикуются, пока вы не заполните все данные профиля.</p>
        </div>
    </div>
@endif

{{-- 🟠 Аккаунт деактивирован --}}
@if ($user->isDeactivated())
    <div class="mb-4 flex items-start gap-2 rounded-lg border border-orange-300 bg-orange-50 p-4 text-sm text-orange-700 dark:border-orange-500/20 dark:bg-orange-500/10 dark:text-orange-400">
        <x-filament::icon icon="heroicon-o-exclamation-triangle" class="h-5 w-5 shrink-0 text-orange-500" />
        <div>
            <strong class="font-semibold">Профиль деактивирован!</strong>
            <p class="mt-1">Ваши грузы не публикуются. Обратитесь к&nbsp;администрации.</p>
        </div>
    </div>
@endif
@endif