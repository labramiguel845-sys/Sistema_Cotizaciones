<?php

namespace App\Filament\Resources\Cotizacions;

use App\Filament\Resources\Cotizacions\Pages\CreateCotizacion;
use App\Filament\Resources\Cotizacions\Pages\EditCotizacion;
use App\Filament\Resources\Cotizacions\Pages\ListCotizaciones;
use App\Filament\Resources\Cotizacions\Schemas\CotizacionForm;
use App\Filament\Resources\Cotizacions\Tables\CotizacionsTable;
use App\Models\Cotizacion;
use App\Models\Producto;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CotizacionResource extends Resource
{
    protected static ?string $model = Cotizacion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'codigo_cotizacion';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Group::make()
                    ->schema([
                        Section::make('Detalles de la Cotización')
                            ->schema([
                                Select::make('user_id')
                                    ->label('Cliente')
                                    ->relationship('cliente', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                DatePicker::make('fecha_cotizacion')
                                    ->label('Fecha de la Cotización')
                                    ->default(now())
                                    ->required(),

                                Select::make('estado')
                                    ->label('Estado de la Cotización')
                                    ->searchable()
                                    ->options([
                                        'pendiente' => 'Pendiente',
                                        'cotizado' => 'Cotizado',
                                        'aprobada' => 'Aprobado',
                                        'pagado' => 'Pagado',
                                        'rechazada' => 'Rechazado',
                                    ])
                                    ->default('pendiente')
                                    ->required(),

                                TextInput::make('codigo')
                                    ->default('COT-' . strtoupper(uniqid()))
                                    ->label('Código de la Cotización')
                                    ->disabled()
                                    ->dehydrated()
                                    ->required(),
                            ])->columns(2),
                    ])->columnSpanFull(),

                    Section::make('Productos Solicitados')
                        ->description('Agrega los productos que el cliente desea cotizar.')
                        ->schema([
                            Repeater::make('detalles')
                                ->relationship()
                                ->schema([
                                    Select::make('producto_id')
                                        ->default(request()->query('producto_id'))
                                        ->label('Producto')
                                        ->relationship('producto', 'nombre')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->columnSpan(2)
                                        ->reactive()
                                        ->afterStateUpdated( function ($state, Set $set){
                                            $producto = Producto::find($state);
                                            if($producto){
                                                $set('precio_unitario', $producto->precio_referencial ?? 0);
                                            }
                                        }),

                                    TextInput::make('cantidad')
                                        ->label('Cantidad')
                                        ->numeric()
                                        ->default(1)
                                        ->minValue(1)
                                        ->reactive()
                                        ->columnSpan(1)
                                        ->required(),

                                    TextInput::make('precio_unitario')
                                        ->label('Precio Ref.')
                                        ->numeric()
                                        ->prefix('S/')
                                        ->disabled()
                                        ->dehydrated()
                                        ->minValue(0)
                                        ->columnSpan(1)
                                        ->required(),
                                ])->columns(4)
                                ->defaultItems(1)
                                ->addActionLabel('Agregar otro producto'),
                        ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('codigo')
                    ->label('Código')
                    ->sortable()
                    ->weight('bold')
                    ->copyable()
                    ->searchable(),

                TextColumn::make('cliente.name')
                    ->label('Cliente')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('fecha_solicitud')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('estado')
                    ->label('Estado')
                    ->sortable()
                    ->colors([
                        'warning' => 'pendiente',
                        'primary' => 'cotizado',
                        'success' => 'aprobada',
                        'info' => 'pagado',
                        'danger' => 'rechazada',
                    ]),

                    TextColumn::make('detalles_count')
                        ->label('N° Productos')
                        ->counts('detalles')
                        ->sortable(),
            ])
            ->filters([
                SelectFilter::make('estado')
                    ->label('Estado')
                    ->options([
                        'pendiente' => 'Pendientes',
                        'pagado' => 'Pagadas',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => ListCotizaciones::route('/'),
            'create' => CreateCotizacion::route('/create'),
            'edit' => EditCotizacion::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Gestión Comercial';
    }

    public static function getNavigationLabel(): string
    {
        return 'Cotizaciones';
    }

    public static function getPluralModelLabel(): string
    {
        return 'cotizaciones';
    }

    public static function getModelLabel(): string
    {
        return 'cotización';
    }
}
