<?php

namespace App\Filament\Proveedor\Resources\Cotizacions\Pages;

use App\Filament\Proveedor\Resources\Cotizacions\CotizacionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCotizacions extends ListRecords
{
    protected static string $resource = CotizacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
