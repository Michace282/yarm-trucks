<?php

namespace App\Filament\Resources\CargoResource\Pages;

use App\Filament\Resources\CargoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCargo extends CreateRecord
{
    protected static string $resource = CargoResource::class;


   // После обычного "Сохранить"
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    // После "Сохранить и создать ещё"
    protected function getRedirectUrlAfterCreateAnother(): ?string
    {
        return static::getResource()::getUrl('create');
    }
}
