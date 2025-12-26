<?php

namespace App\Filament\Resources\Oportunidads\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OportunidadInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información de la Solicitud')
                    ->schema([
                        TextEntry::make('codigo_cotizacion')
                            ->label('Código')
                            ->weight('bold')
                            ->copyable(),
                        
                        TextEntry::make('created_at')
                            ->label('Fecha de Solicitud')
                            ->date(),

                        TextEntry::make('nombre_cliente')
                            ->label('Cliente')
                            ->icon('heroicon-m-user'),

                        TextEntry::make('nota_adicional')
                            ->label('Notas / Comentarios')
                            ->columnSpanFull(),
                    ])->columns(3),

                Section::make('Productos Requeridos')
                    ->description('Lista de ítems que el cliente necesita')
                    ->schema([
                        RepeatableEntry::make('detalles') 
                            ->hiddenLabel() 
                            ->schema([
                                TextEntry::make('nombre_producto')
                                    ->label('Producto')
                                    ->weight('bold'),
                                
                                TextEntry::make('cantidad')
                                    ->label('Cant.'),
                                
                                TextEntry::make('unidad_nombre')
                                    ->label('Unidad'),
                            ])
                            ->columns(3)
                            ->contained(false) 
                    ])
            ]);
    }
}
