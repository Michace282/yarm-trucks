@php
    $user = $getRecord(); 
    $documents = \App\Models\UserDocument::where('user_id', $user->id)->get();
@endphp

@if ($documents->isEmpty())
    <p class="text-gray-500 text-sm">Документы отсутствуют</p>
@else
    <div class="space-y-3">
        <p class="text-gray-500 text-sm">Документы</p>

        @foreach ($documents as $doc)
            <div class="flex items-center justify-between p-3 border rounded">

                <div class="flex items-center gap-2">
                    <x-filament::icon icon="heroicon-o-document-text" class="h-5 w-5 text-primary-600" />
                    <a 
                        href="{{ asset('storage/'.$doc->file_path) }}" 
                        target="_blank"
                        class="text-primary-600 hover:underline"
                    >
                        {{ $doc->original_name }}
                    </a>
                </div>

                <x-filament::button 
                    color="danger" 
                    size="xs" 
                    icon="heroicon-o-trash"
                    wire:click="deleteUserDocument({{ $doc->id }})"
                >
                    Удалить
                </x-filament::button>

            </div>
        @endforeach

    </div>
@endif
