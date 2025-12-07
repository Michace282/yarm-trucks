<?php

namespace App\Filament\Resources\LoadingTypeResource\Pages;

use App\Filament\Resources\LoadingTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLoadingType extends EditRecord
{
    protected static string $resource = LoadingTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
