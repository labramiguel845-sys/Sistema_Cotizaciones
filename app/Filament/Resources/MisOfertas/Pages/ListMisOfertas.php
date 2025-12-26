<?php

namespace App\Filament\Resources\MisOfertas\Pages;

use App\Filament\Resources\MisOfertas\MisOfertasResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMisOfertas extends ListRecords
{
    protected static string $resource = MisOfertasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
