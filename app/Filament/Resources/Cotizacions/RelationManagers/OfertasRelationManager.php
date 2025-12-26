<?php

namespace App\Filament\Resources\Cotizacions\RelationManagers;

use App\Models\Configuracion;
use App\Models\CotizacionOferta;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class OfertasRelationManager extends RelationManager
{
    protected static string $relationship = 'ofertas';

    protected static ?string $title = 'Ofertas Recibidas';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {  
        return FacadesAuth::id() !== $ownerRecord->user_id;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                TextInput::make('precio_ofertado')
                    ->required(),
            ]);
    }


    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('proveedore.razon_social')
                    ->label('Proveedor')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('precio_ofertado')
                    ->label('Precio (S/)')
                    ->money('PEN')
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('dias_entrega')
                    ->label('Entrega (Días)'),

                TextColumn::make('archivo_adjunto')
                    ->label('PDF')
                    ->formatStateUsing(fn ($state) => $state ? 'Ver PDF' : '-')
                    ->url(fn ($record) => $record->archivo_adjunto ? asset('storage/' . $record->archivo_adjunto) : null)
                    ->openUrlInNewTab()
                    ->color('info'),

                TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ganadora' => 'success',
                        'pendiente' => 'gray',
                        default => 'danger',
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // CreateAction::make(),
                // AssociateAction::make(),
            ])
            ->recordActions([
                Action::make('elegir_ganador')
                    ->label('Pre-seleccionar y Enviar al Cliente')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('¿Validar esta oferta?')
                    ->modalDescription('Al hacer esto, esta oferta le aparecerá al CLIENTE para que él decida si acepta la compra.')
                    
                    ->visible(fn ($record) => $record->cotizacion->estado === 'buscando_prov' || 
                                $record->cotizacion->estado === 'pendiente') 
                    
                    ->action(function (Model $record) {
                        $record->update(['estado' => 'ganadora']);
                        $record->cotizacion->ofertas()
                            ->where('id', '!=', $record->id)
                            ->update(['estado' => 'rechazada']);
                        $record->cotizacion->update(['estado' => 'cotizado']);

                        Notification::make()
                            ->title('¡Proveedor Seleccionado!')
                            ->body('La propuesta ha sido enviada al cliente.')
                            ->success()
                            ->send();
                })
                ->action(function (CotizacionOferta $record) {
                    $config = Configuracion::first(); 
                    $porcentajeMargen = $config->margen_global ?? 15; 
                    $costoProveedor = $record->precio_ofertado; 
                    $gananciaSistema = $costoProveedor * ($porcentajeMargen / 100);
                    $precioVentaCliente = $costoProveedor + $gananciaSistema;
                    $record->cotizacion->update([
                        'estado' => 'cotizado',
                        'subtotal_proveedor' => $costoProveedor,
                        'margen_ganancia'    => $gananciaSistema,
                        'total_cliente'      => $precioVentaCliente, 
                    ]);

                    $record->cotizacion->ofertas()
                        ->where('id', '!=', $record->id)
                        ->update(['estado' => 'rechazada']);
                    $record->update(['estado' => 'ganadora']);
                    Notification::make()
                        ->title('¡Ganador Seleccionado!')
                        ->body("Margen aplicado: {$porcentajeMargen}%. El cliente pagará: S/ " . number_format($precioVentaCliente, 2))
                        ->success()
                        ->send();
                })
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
