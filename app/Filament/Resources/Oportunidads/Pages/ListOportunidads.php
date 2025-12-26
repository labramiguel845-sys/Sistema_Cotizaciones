<?php

namespace App\Filament\Resources\Oportunidads\Pages;

use App\Filament\Resources\Oportunidads\OportunidadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOportunidads extends ListRecords
{
    protected static string $resource = OportunidadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
