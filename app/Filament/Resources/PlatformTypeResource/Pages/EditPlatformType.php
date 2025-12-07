<?php

namespace App\Filament\Resources\PlatformTypeResource\Pages;

use App\Filament\Resources\PlatformTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlatformType extends EditRecord
{
    protected static string $resource = PlatformTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
