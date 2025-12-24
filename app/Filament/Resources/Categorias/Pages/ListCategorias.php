<?php

namespace App\Filament\Resources\Categorias\Pages;

use App\Filament\Resources\Categorias\CategoriaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListCategorias extends ListRecords
{
    protected static string $resource = CategoriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make('crear_principal')
                ->label('Nueva Categoría Principal')
                ->icon('heroicon-m-folder')
                ->url(fn () => CategoriaResource::getUrl('create', ['tipo' => 'principal'])),

            CreateAction::make('crear_subcategoria')
                ->label('Nueva Subcategoría')
                ->icon('heroicon-m-arrow-turn-down-right')
                ->color('gray')
                ->url(fn () => CategoriaResource::getUrl('create', ['tipo' => 'sub'])),
        ];
    }

    public function getTabs(): array
    {
        return [
            'todos' => Tab::make('Todas'),
            
            'familias' => Tab::make('Categorías')
                ->icon('heroicon-m-folder-open')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('parent_id')),
            
            'subcategorias' => Tab::make('Subcategorías')
                ->icon('heroicon-m-rectangle-stack')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('parent_id')),
        ];
    }

}
