<?php

namespace App\Filament\Resources\Productos;

use App\Filament\Resources\Productos\Pages\CreateProducto;
use App\Filament\Resources\Productos\Pages\EditProducto;
use App\Filament\Resources\Productos\Pages\ListProductos;
use App\Filament\Resources\Productos\Schemas\ProductoForm;
use App\Filament\Resources\Productos\Tables\ProductosTable;
use App\Models\Producto;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductoResource extends Resource
{
    protected static ?string $model = Producto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $recordTitleAttribute = 'nombre';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $form): Schema
    {
        return $form
        ->schema([
            Group::make()
                ->schema([
                    Section::make('Información del Producto')
                        ->schema([
                            TextInput::make('nombre')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                            TextInput::make('slug')
                                ->required()
                                ->disabled()
                                ->dehydrated()
                                ->unique(Producto::class, 'slug', ignoreRecord: true),

                            RichEditor::make('descripcion')
                                ->label('Descripción')
                                ->columnSpanFull(),
                        ])->columns(2),

                    Section::make('Galería de Imágenes')
                        ->schema([
                            FileUpload::make('imagenes')
                                ->label('Imágenes del Producto')
                                ->directory('productos')
                                ->reorderable()
                                ->image()
                                ->multiple()
                                ->maxFiles(5)
                                ->imageEditor()
                                ->columnSpanFull(),
                        ])->collapsible(),

                    Section::make('Configuración de Venta y Precios')
                        ->schema([
                            TextInput::make('precio_referencial')
                                ->label('Precio Referencial')
                                ->prefix('S/')
                                ->numeric()
                                ->required(),

                            TextInput::make('sku')
                                ->label('SKU (Código)')
                                ->disabled()
                                ->dehydrated()
                                ->default(fn () => 'SKU-' . random_int(10000, 99999)),

                            Select::make('unidad_medida_id') 
                                ->label('Unidad de Venta')
                                ->relationship('unidadMedida', 'nombre')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->createOptionForm([
                                    TextInput::make('nombre')->required(),
                                    TextInput::make('abreviatura'),
                                    TextInput::make('factor')->default(1)->numeric(),
                                ])
                                ->columnSpan(1), 

                            TextInput::make('venta_minima')
                                ->label('Venta Mínima')
                                ->numeric()
                                ->default(1)
                                ->step(0.01)
                                ->suffix('Unid.')
                                ->helperText('Mínimo para comprar (Ej: 0.5 millar)'),

                            TextInput::make('multiplo_venta')
                                ->label('Salto / Múltiplo')
                                ->numeric()
                                ->default(1)
                                ->step(0.01)
                                ->helperText('Incremento del botón + (Ej: 12)'),

                        ])->columns(2), 

                ])->columnSpan(['lg' => 2]),

            Group::make()
                ->schema([
                    Section::make('Estado')
                        ->schema([
                            Toggle::make('es_visible')
                                ->label('Estado de Visibilidad')
                                ->helperText('Ocultar producto de la tienda.')
                                ->default(true)
                                ->onColor('success')
                                ->offColor('danger'),

                            DatePicker::make('created_at')
                                ->label('Fecha de Publicación')
                                ->default(now())
                                ->disabled(),
                        ]),

                    Section::make('Categorización')
                        ->schema([
                            Select::make('categoria_id')
                                ->label('Categoría')
                                ->relationship('categoria', 'nombre')
                                ->searchable()
                                ->preload()
                                ->required(),
                            
                            
                            Hidden::make('user_id')
                                ->default(Auth::id()),
                        ]),
                ])->columnSpan(['lg' => 1]),

        ])->columns(3);

    }

    public static function table(Table $table): Table
    {
        return ProductosTable::configure($table);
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
            'index' => ListProductos::route('/'),
            'create' => CreateProducto::route('/create'),
            'edit' => EditProducto::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Catálogo';
    }

    public static function getNavigationSort(): ?int
    {
        return 1; 
    }
}
