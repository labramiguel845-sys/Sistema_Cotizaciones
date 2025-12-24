<?php

namespace App\Filament\Resources\Categorias\Pages;

use App\Filament\Resources\Categorias\CategoriaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCategoria extends CreateRecord
{
    protected static string $resource = CategoriaResource::class;
    public $tipo = '';
    protected $queryString = [
        'tipo' => ['except' => ''],
    ];
    public function mount(): void
    {
        parent::mount(); 
        $this->tipo = request()->get('tipo');
    }
    public function getTitle(): string 
    {
        return $this->tipo === 'sub' ? 'Nueva Subcategoría' : 'Nueva Categoría Principal';
    }

    public function getBreadcrumbs(): array
    {
        $label = $this->tipo === 'sub' ? 'Crear Subcategoría' : 'Crear Categoría Principal';

        return [
            $this->getResource()::getUrl('index') => $this->getResource()::getBreadcrumb(),
            'create' => $label, 
        ];
    }
}
