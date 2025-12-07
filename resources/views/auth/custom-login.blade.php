{{-- resources/views/filament/pages/auth/login.blade.php --}}
<x-filament-panels::page.simple>
    {{-- Твой navbar из лендинга --}}
    @include('layouts.partials.header.navbar')

    {{-- Форма логина (уже доступна в компоненте) --}}
    {{ $this->form }}

    {{-- Кнопка «Войти» и другие действия» --}}
    <x-filament-panels::form.actions
        :actions="$this->getCachedFormActions()"
        :full-width="$this->hasFullWidthFormActions()"
    />

    {{-- Ссылка «Забыли пароль?» --}}
    <div class="text-center mt-6">
        <a href="{{ filament()->getRequestPasswordResetUrl() }}"
           class="text-sm font-medium text-primary-600 hover:text-primary-500 underline">
            Забыли пароль?
        </a>
    </div>
</x-filament-panels::page.simple>