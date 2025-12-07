<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function deleteUserDocument($id)
    {
        $doc = \App\Models\UserDocument::find($id);

        if (!$doc) {
            return;
        }

        \Storage::disk('public')->delete($doc->file_path);
        $doc->delete();

    $this->dispatch('refresh'); // обновляем форму
}
}
