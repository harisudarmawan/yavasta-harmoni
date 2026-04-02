<?php

namespace App\Filament\Resources\CargoQuoteResource\Pages;

use App\Filament\Resources\CargoQuoteResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCargoQuotes extends ListRecords
{
    protected static string $resource = CargoQuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
