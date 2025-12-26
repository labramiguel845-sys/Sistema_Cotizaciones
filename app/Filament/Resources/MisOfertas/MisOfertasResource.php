<?php

namespace App\Filament\Resources\MisOfertas;

use App\Filament\Resources\MisOfertas\Pages\CreateMisOfertas;
use App\Filament\Resources\MisOfertas\Pages\EditMisOfertas;
use App\Filament\Resources\MisOfertas\Pages\ListMisOfertas;
use App\Filament\Resources\MisOfertas\Schemas\MisOfertasForm;
use App\Filament\Resources\MisOfertas\Tables\MisOfertasTable;
use App\Models\CotizacionOferta;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class MisOfertasResource extends Resource
{
    protected static ?string $model = CotizacionOferta::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentCheck;
    protected static ?string $navigationLabel = 'Historial de Ofertas';
    // protected static ?string $navigationGroup = 'Gestión Comercial';

    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()->proveedor !== null;
    }

    public static function getEloquentQuery(): Builder
    {
        $proveedor = Auth::user()->proveedor;
        return parent::getEloquentQuery()->where('proveedor_id', $proveedor?->id)->latest();
    }

    public static function form(Schema $schema): Schema
    {
        return MisOfertasForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cotizacion.codigo_cotizacion')
                    ->label('Solicitud')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('cotizacion.nombre_cliente')
                    ->label('Cliente'),

                TextColumn::make('precio_ofertado')
                    ->label('Mi Oferta')
                    ->money('PEN')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Enviado el')
                    ->date('d/m/Y'),

                TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ganadora' => 'success', 
                        'pendiente' => 'gray',   
                        'rechazada' => 'danger', 
                        default => 'warning',
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Ver Detalles')
                    ->color('secondary'),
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
            'index' => ListMisOfertas::route('/'),
        ];
    }
}
