<?php

namespace App\Filament\Resources\LoadingTypeResource\Pages;

use App\Filament\Resources\LoadingTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLoadingTypes extends ListRecords
{
    protected static string $resource = LoadingTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
