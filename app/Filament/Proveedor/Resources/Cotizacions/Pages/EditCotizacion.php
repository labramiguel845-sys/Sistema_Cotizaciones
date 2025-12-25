<?php

namespace App\Filament\Proveedor\Resources\Cotizacions\Pages;

use App\Filament\Proveedor\Resources\Cotizacions\CotizacionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCotizacion extends EditRecord
{
    protected static string $resource = CotizacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
