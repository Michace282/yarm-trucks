<a 
    href="#"
    wire:click.prevent="$emit('sendResetLink', {{ $record->id }})"
    class="text-blue-600 hover:text-blue-800"
    title="Отправить ссылку для смены пароля"
>
    <x-heroicon-o-key class="w-5 h-5" />
</a>
