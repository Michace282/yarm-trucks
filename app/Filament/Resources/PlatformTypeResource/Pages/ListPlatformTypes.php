<?php

namespace App\Filament\Resources\PlatformTypeResource\Pages;

use App\Filament\Resources\PlatformTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlatformTypes extends ListRecords
{
    protected static string $resource = PlatformTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
