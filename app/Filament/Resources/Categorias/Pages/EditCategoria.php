<?php

namespace App\Filament\Resources\Categorias\Pages;

use App\Filament\Resources\Categorias\CategoriaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoria extends EditRecord
{
    protected static string $resource = CategoriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function getBreadcrumbs(): array
    {
        $esSubcategoria = $this->record->parent_id !== null;
        $tipo = $esSubcategoria ? 'Subcategoría' : 'Categoría Principal';

        return [
            $this->getResource()::getUrl('index') => $this->getResource()::getBreadcrumb(),
            'edit' => "Editar $tipo: " . $this->record->nombre,
        ];
    }
}
