<?php

namespace App\Filament\Resources\MisOfertas\Pages;

use App\Filament\Resources\MisOfertas\MisOfertasResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMisOfertas extends EditRecord
{
    protected static string $resource = MisOfertasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
