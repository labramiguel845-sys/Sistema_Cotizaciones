<?php

namespace App\Filament\Resources\Productos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('categoria_id')
                    ->required()
                    ->numeric(),
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('sku')
                    ->label('SKU')
                    ->default(null),
                TextInput::make('unidad_medida')
                    ->required()
                    ->default('unidad'),
                Textarea::make('descripcion')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('imagenes')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('precio_referencial')
                    ->numeric()
                    ->default(null),
                Toggle::make('es_visible')
                    ->required(),
            ]);
    }
}
