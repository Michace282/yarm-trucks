<div class="flex items-center justify-center">

    @if($record->email_verified_at)
        {{-- Подтверждено --}}
        <x-heroicon-o-check-circle class="w-5 h-5 text-green-600" />
    @else
        {{-- Кнопка подтверждения --}}
        <button
            x-on:click="$wire.mountTableAction('verifyEmail', {{ $record->id }})"
            class="text-info-600 hover:text-info-500 info"
            style="padding:0; background:none; border:none;"
            title="Подтвердить e-mail"
        >
            <x-heroicon-o-envelope-open class="w-5 h-5 text-info-600" />
        </button>
    @endif

</div>