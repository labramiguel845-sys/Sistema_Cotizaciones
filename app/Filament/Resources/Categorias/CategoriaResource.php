<?php

namespace App\Filament\Resources\Categorias;

use App\Filament\Resources\Categorias\Pages\CreateCategoria;
use App\Filament\Resources\Categorias\Pages\EditCategoria;
use App\Filament\Resources\Categorias\Pages\ListCategorias;
use App\Filament\Resources\Categorias\Schemas\CategoriaForm;
use App\Filament\Resources\Categorias\Tables\CategoriasTable;
use App\Models\Categoria;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set as UtilitiesSet;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str as SupportStr;

class CategoriaResource extends Resource
{
    protected static ?string $model = Categoria::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make(function ($livewire, ?Model $record) {
                        if ($livewire instanceof CreateCategoria) {
                            return request()->get('tipo') === 'sub' 
                                ? 'Detalles de la Subcategoría' 
                                : 'Detalles de la Categoría';
                        }
                        if ($record && $record->parent_id) {
                            return 'Detalles de la Subcategoría';
                        }
                        return 'Detalles de la Categoría';})
                    ->schema([
                        Hidden::make('es_subcategoria')
                            ->default(fn () => request()->get('tipo') === 'sub' ? true : false)
                            ->dehydrated(false),

                        FileUpload::make('imagen')
                            ->label('Imagen de Portada')
                            ->image()
                            ->directory('categorias') 
                            ->disk('public') 
                            ->columnSpanFull(), 
                        
                        TextInput::make('nombre')
                            ->label(fn (Get $get) => $get('es_subcategoria') ? 'Nombre de la Subcategoría' : 'Nombre de la Categoría Principal')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, UtilitiesSet $set) => $operation === 'create' ? $set('slug', SupportStr::slug($state)) : null),

                            Select::make('parent_id')
                            ->label('¿Dentro de qué Categoría Principal va?')
                            ->relationship('parent', 'nombre')
                            ->searchable()
                            ->preload()
                            ->hidden(fn (Get $get) => ! $get('es_subcategoria'))
                            ->required(fn (Get $get) => $get('es_subcategoria')),

                            TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                            Toggle::make('activo')
                            ->label('¿Está Activa?')
                            ->required()
                            ->default(true)
                            ->columnSpanFull(),
                    ])->columnSpan(['lg' => 3]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->disk('public') 
                    ->visibility('public')
                    ->circular() 
                    ->stacked(), 

                TextColumn::make('nombre')
                    ->label('Nombre de la Categoría')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('slug')
                    ->label('Slug')
                    ->color('gray')
                    ->searchable()
                    ->sortable(),

                IconColumn::make('activo')
                    ->label('Visible')
                    ->sortable()
                    ->boolean() 
                    ->trueColor('success') 
                    ->falseColor('danger') 
                    // ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
        // return CategoriasTable::configure($table);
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
            'index' => ListCategorias::route('/'),
            'create' => CreateCategoria::route('/create'),
            'edit' => EditCategoria::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Catálogo';
    }

    public static function getNavigationSort(): ?int
    {
        return 2; 
    }
}
