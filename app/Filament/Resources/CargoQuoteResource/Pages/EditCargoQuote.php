<?php

namespace App\Filament\Resources\CargoQuoteResource\Pages;

use App\Filament\Resources\CargoQuoteResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCargoQuote extends EditRecord
{
    protected static string $resource = CargoQuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
