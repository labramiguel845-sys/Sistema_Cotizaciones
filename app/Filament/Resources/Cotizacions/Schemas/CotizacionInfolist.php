<?php

namespace App\Filament\Resources\Cotizacions\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Illuminate\Support\Facades\Auth;

class CotizacionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Propuesta Seleccionada')
                    ->icon('heroicon-o-currency-dollar')
                    ->description('Esta es la mejor oferta seleccionada para ti.')
                    ->columns(3)
                    ->visible(fn ($record) => in_array($record->estado, ['cotizado', 'aceptado', 'verificando_pago', 'pagado']))
                    ->schema([
                        TextEntry::make('ofertaGanadora.proveedore.razon_social')
                            ->label('Proveedor Seleccionado')
                            ->icon('heroicon-o-building-storefront'),

                        TextEntry::make('ofertaGanadora.dias_entrega')
                            ->label('Tiempo de Entrega')
                            ->suffix(' días'),

                        TextEntry::make('total_cliente')
                            ->label('PRECIO TOTAL')
                            ->money('PEN')
                            ->size(TextSize::Large)
                            ->weight(FontWeight::Bold)
                            ->color('success'),
                        
                        TextEntry::make('ofertaGanadora.comentarios_proveedor')
                            ->label('Notas del Proveedor')
                            ->columnSpanFull(),
                    ])
                    ->headerActions([
                        Action::make('aceptar_oferta')
                            ->label('ACEPTAR Y COMPRAR')
                            ->icon('heroicon-o-check-circle')
                            ->color('success')
                            ->requiresConfirmation()
                            ->modalHeading('¿Aceptar esta cotización?')
                            ->modalDescription('Al aceptar, confirmas el pedido y podrás proceder al pago.')
                            ->visible(fn ($record) => 
                                $record->estado === 'cotizado' && 
                                Auth::id() === $record->user_id 
                            )
                            ->action(function ($record) {
                                $record->update(['estado' => 'aceptado']);
                                Notification::make()
                                    ->title('¡Oferta Aceptada!')
                                    ->body('Ahora por favor sube tu comprobante de pago.')
                                    ->success()
                                    ->send();
                            }),
                    ]),

                Section::make('Realizar Pago')
                    ->icon('heroicon-o-credit-card')
                    ->description('Realiza el pago y adjunta tu comprobante.')
                    ->visible(fn ($record) => $record->estado === 'aceptado')
                    ->schema([
                        TextEntry::make('instrucciones')
                            ->label('Cuentas Bancarias')
                            ->default(new \Illuminate\Support\HtmlString('
                                <strong>BCP:</strong> 191-12345678-0-99<br>
                                <strong>YAPE:</strong> 987 654 321
                            '))
                            ->columnSpanFull(),
                    ])
                    ->headerActions([
                        Action::make('subir_pago')
                            ->label('Subir Voucher')
                            ->icon('heroicon-o-arrow-up-tray')
                            ->color('primary')
                            ->modalHeading('Registrar Pago')
                            ->form([
                                FileUpload::make('comprobante_pago_ruta')
                                    ->label('Foto del Recibo')
                                    ->image()
                                    ->directory('pagos')
                                    ->required(),
                                
                                Textarea::make('nota_adicional')
                                    ->label('Nota (Opcional)'),
                            ])
                            ->action(function ($record, array $data) {
                                $record->update([
                                    'comprobante_pago_ruta' => $data['comprobante_pago_ruta'],
                                    'nota_adicional' => $data['nota_adicional'] ?? $record->nota_adicional,
                                    'estado' => 'verificando_pago' 
                                ]);

                                Notification::make()->title('¡Pago Enviado!')->success()->send();
                            }),
                    ]),

                Section::make('Verificación de Pago')
                    ->icon('heroicon-o-banknotes')
                    ->visible(fn ($record) => in_array($record->estado, ['verificando_pago', 'pagado']))
                    ->schema([
                        ImageEntry::make('comprobante_pago_ruta')
                            ->label('Comprobante Adjunto')
                            ->alignCenter() 
                            ->extraImgAttributes([
                                'style' => '
                                    max-width: 100%;      /* No permitir que sea más ancha que su caja */
                                    height: auto;         /* Altura automática para no deformarse */
                                    max-height: 400px;    /* Altura máxima tope */
                                    object-fit: contain;  /* Ajuste perfecto sin recortes */
                                    border-radius: 8px;   /* Borde redondeado estético */
                                    border: 1px solid #e5e7eb; /* Borde gris suave opcional */
                                ', 
                                'alt' => 'Comprobante de Pago',
                            ])
                            ->columnSpanFull(),
                    ])
                    ->headerActions([
                        Action::make('aprobar_pago')
                            ->label('Validar Pago')
                            ->icon('heroicon-o-check-badge')
                            ->color('success')
                            ->requiresConfirmation()
                            ->visible(fn ($record) => 
                                $record->estado === 'verificando_pago' && 
                                Auth::id() !== $record->user_id 
                            )
                            ->action(function ($record) {
                                $record->update(['estado' => 'pagado', 'fecha_pago' => now()]);
                                Notification::make()->title('Pago Aprobado')->success()->send();
                            }),
                    ]),

            ]);
    }
}