<?php

namespace App\Filament\Resources\TruckOfferResource\Pages;

use App\Filament\Resources\TruckOfferResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTruckOffers extends ListRecords
{
    protected static string $resource = TruckOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
          //  Actions\CreateAction::make(),
        ];
    }
}
