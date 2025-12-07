@props([
    'circular' => true,
    'size' => 'md',
    'src' => null,
])

@php
    // ВАЖНО: если Filament не передал src → ставим аватар пользователя
    if (auth()->check()) {
        $src = auth()->user()->getFilamentAvatarUrl()
            ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->email);
    }
@endphp

<img
    src="{{ $src }}"
    alt="User avatar"
    {{
        $attributes
            ->class([
                'fi-avatar object-cover object-center',
                'rounded-md' => ! $circular,
                'fi-circular rounded-full' => $circular,
                match ($size) {
                    'sm' => 'h-6 w-6',
                    'md' => 'h-8 w-8',
                    'lg' => 'h-10 w-10',
                    default => $size,
                },
            ])
    }}
/>