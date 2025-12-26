<?php

namespace App\Filament\Resources\Oportunidads\Pages;

use App\Filament\Resources\Oportunidads\OportunidadResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditOportunidad extends EditRecord
{
    protected static string $resource = OportunidadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
