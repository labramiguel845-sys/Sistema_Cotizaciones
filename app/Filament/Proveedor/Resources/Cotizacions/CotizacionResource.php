<?php

namespace App\Filament\Proveedor\Resources\Cotizacions;

use App\Filament\Proveedor\Resources\Cotizacions\Pages\CreateCotizacion;
use App\Filament\Proveedor\Resources\Cotizacions\Pages\EditCotizacion;
use App\Filament\Proveedor\Resources\Cotizacions\Pages\ListCotizacions;
use App\Filament\Proveedor\Resources\Cotizacions\Schemas\CotizacionForm;
use App\Filament\Proveedor\Resources\Cotizacions\Tables\CotizacionsTable;
use App\Models\Cotizacion;
use App\Models\CotizacionOferta;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CotizacionResource extends Resource
{
    protected static ?string $model = Cotizacion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CurrencyDollar;
    protected static ?string $navigationLabel = 'Oportunidades de Venta';

    public static function form(Schema $schema): Schema
    {
        return CotizacionForm::configure($schema);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('estado', 'buscando_prov'); 
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('codigo_cotizacion')
                    ->label('Código')
                    ->weight('bold'),
                
                TextColumn::make('created_at')
                    ->label('Fecha Solicitud')
                    ->date(),

                TextColumn::make('total_unidades')
                    ->label('Cantidad Total')
                    ->badge()
                    ->color('info'),
                
                IconColumn::make('ya_oferte')
                    ->label('Mi Estado')
                    ->boolean()
                    ->getStateUsing(fn (Cotizacion $record) => 
                        $record->ofertas()->where('proveedor_id', Auth::id())->exists()
                    )
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->trueColor('success')
                    ->falseColor('gray'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Ver Productos')
                    ->form([
                        Repeater::make('detalles')
                            ->relationship()
                            ->schema([
                                TextInput::make('nombre_producto')->disabled(),
                                TextInput::make('cantidad')->disabled(),
                                TextInput::make('unidad_nombre')->disabled(),
                            ])
                            ->addable(false)
                            ->deletable(false)
                    ]),

                Action::make('ofertar')
                    ->label('Lanzar Oferta')
                    ->icon('heroicon-m-banknotes')
                    ->color('success')
                    ->visible(fn (Cotizacion $record) => 
                        !$record->ofertas()->where('proveedor_id', Auth::id())->exists()
                    )
                    ->form([
                        TextInput::make('precio_ofertado')
                            ->label('Tu Mejor Precio (S/)')
                            ->numeric()
                            ->prefix('S/')
                            ->required(),
                        
                        TextInput::make('dias_entrega')
                            ->label('Días para entrega')
                            ->numeric()
                            ->default(1)
                            ->required(),

                        Textarea::make('comentarios_proveedor')
                            ->label('Comentarios (Incluye envío, marca, etc.)')
                            ->rows(3),
                    ])
                    ->action(function (Cotizacion $record, array $data) {
                        CotizacionOferta::create([
                            'cotizacion_id' => $record->id,
                            'proveedor_id'  => Auth::id(), 
                            'precio_ofertado' => $data['precio_ofertado'],
                            'dias_entrega'    => $data['dias_entrega'],
                            'comentarios_proveedor' => $data['comentarios_proveedor'] ?? null,
                            'es_ganadora' => false,
                        ]);

                        Notification::make()
                            ->title('¡Oferta enviada!')
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCotizacions::route('/'),
            'create' => CreateCotizacion::route('/create'),
            'edit' => EditCotizacion::route('/{record}/edit'),
        ];
    }
}
