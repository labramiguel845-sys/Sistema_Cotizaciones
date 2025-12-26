<?php

namespace App\Filament\Resources\Cotizacions;

use App\Filament\Resources\Cotizacions\Pages\CreateCotizacion;
use App\Filament\Resources\Cotizacions\Pages\EditCotizacion;
use App\Filament\Resources\Cotizacions\Pages\ListCotizaciones;
use App\Filament\Resources\Cotizacions\Pages\ViewCotizacion;
use App\Filament\Resources\Cotizacions\Schemas\CotizacionInfolist as SchemasCotizacionInfolist;

use App\Models\Cotizacion;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CotizacionResource extends Resource
{
    protected static ?string $model = Cotizacion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'codigo_cotizacion';

    public static function infolist(Schema $schema): Schema
    {
        return SchemasCotizacionInfolist::configure($schema);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Group::make()
                    ->schema([
                        Select::make('categoria_requerida')
                            ->label('Categoría del Pedido')
                            ->options([
                                'informatica' => 'Informática y Tecnología',
                                'textil'      => 'Textil y Confecciones',
                                'oficina'     => 'Útiles de Oficina',
                                'limpieza'    => 'Limpieza',
                                'servicios'   => 'Servicios Generales',
                            ])
                            ->required()
                            ->searchable(),
                        Section::make('Información de la Solicitud')
                            ->schema([
                                TextInput::make('codigo_cotizacion')
                                    ->label('Código')
                                    ->disabled(),

                                TextInput::make('created_at')
                                    ->label('Fecha de Solicitud')
                                    ->disabled(),

                                TextInput::make('nombre_cliente')
                                    ->label('Cliente')
                                    ->visible(fn () => Auth::user()->hasRole('super_admin')) 
                                    ->disabled(),

                                ToggleButtons::make('estado')
                                    ->label('Estado del Pedido')
                                    ->inline() 
                                    ->options([
                                        'pendiente'     => 'Pendiente',
                                        'buscando_prov' => 'Buscando Proveedor',
                                        'cotizado'      => 'Cotizado',
                                        'aceptado'      => 'Aceptado',
                                        'pagado'        => 'Pagado',
                                        'cancelado'     => 'Cancelado',
                                    ])
                                    ->icons([
                                        'pendiente'     => 'heroicon-m-clock',
                                        'buscando_prov' => 'heroicon-m-magnifying-glass',
                                        'cotizado'      => 'heroicon-m-document-text',
                                        'aceptado'      => 'heroicon-m-check-circle',
                                        'pagado'        => 'heroicon-m-currency-dollar',
                                        'cancelado'     => 'heroicon-m-x-circle',
                                    ])
                                    ->colors([
                                        'pendiente'     => 'gray',
                                        'buscando_prov' => 'info',
                                        'cotizado'      => 'warning',
                                        'aceptado'      => 'success',
                                        'pagado'        => 'success',
                                        'cancelado'     => 'danger',
                                    ])
                            ])
                            ->columns(2)
                            ->disabled(fn () => !Auth::user()->hasRole('super_admin')),

                        Section::make('Notas')
                            ->schema([
                                Textarea::make('nota_adicional')
                                    ->label('Comentarios del Cliente')
                                    ->disabled() 
                                    ->columnSpanFull(),
                            ]),
                        Section::make('Detalle de Productos')
                            ->schema([
                                Repeater::make('detalles')
                                    ->relationship()
                                    ->schema([
                                        TextInput::make('nombre_producto')
                                            ->label('Producto')
                                            ->disabled()
                                            ->columnSpan(2),

                                        TextInput::make('cantidad')
                                            ->label('Cant.')
                                            ->numeric()
                                            ->disabled(),

                                        TextInput::make('unidad_nombre')
                                            ->label('Unidad')
                                            ->disabled(),

                                        TextInput::make('precio_unitario')
                                            ->label('Precio Unit.')
                                            ->prefix('S/')
                                            ->numeric()
                                            ->disabled(fn () => !Auth::user()->hasRole('super_admin')),
                                    ])
                                    ->columns(5)
                                    ->addable(false)
                                    ->deletable(false)
                                    ->reorderable(false)
                            ]),
                    ])->columnSpan(['lg' => 3]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('codigo_cotizacion')
                    ->label('Cód.')
                    ->searchable()
                    ->weight('bold')
                    ->copyable(),

                TextColumn::make('nombre_cliente')
                    ->label('Cliente')
                    ->searchable()
                    ->visible(fn () => Auth::user()->hasRole('super_admin')), 

                TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->label('Fecha')
                    ->sortable(),

                TextColumn::make('total_unidades')
                    ->label('Total Items')
                    ->numeric(2) 
                    ->alignCenter(),

                TextColumn::make('estado')
                    ->badge()
                    ->label('Estado')
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pendiente'     => 'Pendiente',
                        'buscando_prov' => 'Buscando Proveedor',
                        'cotizado'      => 'Cotizado / Respondido',
                        'aceptado'      => 'Aceptado',
                        'pagado'        => 'Pagado',
                        'cancelado'     => 'Cancelado',
                        default         => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pendiente'     => 'gray',
                        'buscando_prov' => 'info',   
                        'cotizado'      => 'warning', 
                        'aceptado'      => 'success', 
                        'pagado'        => 'success', 
                        'cancelado'     => 'danger', 
                        default         => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'pendiente'     => 'heroicon-m-clock',
                        'buscando_prov' => 'heroicon-m-magnifying-glass',
                        'cotizado'      => 'heroicon-m-document-text',
                        'aceptado'      => 'heroicon-m-check-circle',
                        'pagado'        => 'heroicon-m-currency-dollar',
                        'cancelado'     => 'heroicon-m-x-circle',
                        default         => 'heroicon-m-question-mark-circle',
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make()
                    ->label('Ver')
                    ->color('secondary'),   

                EditAction::make()
                    ->label('Gestionar')
                    ->visible(fn () => Auth::user()->hasRole('super_admin')),

                Action::make('cancelar')
                    ->label('Cancelar')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Cotizacion $record) => 
                        !Auth::user()->hasRole('super_admin') && 
                        $record->user_id === Auth::id() &&      
                        $record->estado === 'pendiente'    
                    )
                    ->action(function (Cotizacion $record) {
                        $record->update(['estado' => 'cancelado']);
                        Notification::make()->title('Solicitud Cancelada')->success()->send();
                    }),
                Action::make('publicar')
                    ->label('Publicar Solicitud')
                    ->icon('heroicon-o-megaphone')
                    ->color('success') 
                    ->requiresConfirmation()
                    ->modalHeading('¿Aprobar y Publicar?')
                    ->modalDescription('Al hacer esto, el estado cambiará a "Buscando Proveedor" y las empresas podrán ver el pedido.')

                    ->visible(fn ($record) => 
                        Auth::user()->hasRole('super_admin') && 
                        $record->estado === 'pendiente'
                    )
                    
                    ->action(function ($record) {
                        $record->update(['estado' => 'buscando_prov']);

                        Notification::make()
                            ->title('¡Cotización Publicada!')
                            ->body('Ahora es visible para los proveedores.')
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\OfertasRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCotizaciones::route('/'),
            'create' => CreateCotizacion::route('/create'),
            'edit' => EditCotizacion::route('/{record}/edit'),

            'view' => ViewCotizacion::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Gestión Comercial';
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (!Auth::user()->hasRole('super_admin')) {
            $query->where('user_id', Auth::id());
        }

        return $query;
    }

    public static function getNavigationLabel(): string
    {
        return Auth::user()->hasRole('super_admin') 
            ? 'Gestión de Cotizaciones' 
            : 'Mis Cotizaciones';
    }

    public static function getPluralModelLabel(): string
    {
        return 'cotizaciones';
    }

    public static function getBreadcrumb(): string
    {
        return 'Cotizaciones';
    }

    public static function getModelLabel(): string
    {
        return 'cotización';
    }
}
