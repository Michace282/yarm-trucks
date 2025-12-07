<?php

namespace App\Filament\Resources\TruckOfferResource\Pages;

use App\Filament\Resources\TruckOfferResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTruckOffer extends EditRecord
{
    protected static string $resource = TruckOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
