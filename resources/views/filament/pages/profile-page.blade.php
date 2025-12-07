<x-filament-panels::page>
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

    {{ $this->form }}

    @if(auth()->user()->avatar)
    <div class="flex justify-center mb-4">
        <img 
            src="{{ auth()->user()->getFilamentAvatarUrl() }}"
            class="w-24 h-24 rounded-full object-cover border"
            alt="Avatar"
        >
    </div>
@endif

    @if($documents = \App\Models\UserDocument::where('user_id', auth()->id())->get())
    <x-filament::section heading="Загруженные документы" class="mt-6">

        <div class="space-y-3">
            @foreach($documents as $doc)
                <div class="flex items-center justify-between border p-2 rounded">
                    <div class="flex items-center gap-2">
                        <x-filament::icon icon="heroicon-o-document" class="w-5 h-5" />
                        <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="text-primary-600 hover:underline">
                            {{ $doc->original_name }}
                        </a>
                    </div>

                    <x-filament::button
                        color="danger"
                        size="xs"
                        icon="heroicon-o-trash"
                        wire:click="deleteDocument({{ $doc->id }})"
                    >
                        Удалить
                    </x-filament::button>
                </div>
            @endforeach
        </div>

    </x-filament::section>
@endif
        <div class="flex items-center justify-end gap-3 col-4">
     <x-filament::button
            color="warning"
            wire:click="changePasswordConfirm"
            icon="heroicon-o-key"
        >
            Сменить пароль
        </x-filament::button>

    @if (! $user->isDeactivated())
        <x-filament::button wire:click="save" color="primary" class="mt-4">
            Сохранить
        </x-filament::button>
    @endif

<x-filament::modal
    id="confirm-change-password"
    width="md"
    display-classes="block"
>

    {{-- Заголовок --}}
    <x-slot name="heading">
        <div class="flex items-center gap-2">
            <x-filament::icon icon="heroicon-o-key" class="w-5 h-5 text-warning-600" />
            <span>Вы точно хотите сменить пароль?</span>
        </div>
    </x-slot>

    {{-- Тело модалки --}}
    <div class="space-y-4">
        <p class="text-sm text-gray-600 dark:text-gray-300">
            На вашу почту будет отправлена ссылка для смены пароля.
        </p>
    </div>

    {{-- Кнопки --}}
    <x-slot name="footer">
        <div class="flex items-center justify-end gap-3 col-4">

            {{-- Отмена --}}
            <x-filament::button
                color="gray"
                wire:click="$dispatch('close-modal', { id: 'confirm-change-password' })"
            >
                Отмена
            </x-filament::button>

            {{-- Подтверждение --}}
            <x-filament::button
                color="warning"
                icon="heroicon-o-key"
                wire:click="sendPasswordReset"
                wire:loading.attr="disabled"
            >
                Отправить ссылку
            </x-filament::button>

        </div>
    </x-slot>

</x-filament::modal>
</x-filament-panels::page>

<script>
    document.addEventListener('reload-page', () => {
        setTimeout(() => window.location.reload(), 800);
    });
</script>