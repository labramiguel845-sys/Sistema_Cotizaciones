<?php

namespace App\Filament\Resources\UnidadMedidas;

use App\Filament\Resources\UnidadMedidas\Pages\CreateUnidadMedida;
use App\Filament\Resources\UnidadMedidas\Pages\EditUnidadMedida;
use App\Filament\Resources\UnidadMedidas\Pages\ListUnidadMedidas;
use App\Filament\Resources\UnidadMedidas\Schemas\UnidadMedidaForm;
use App\Filament\Resources\UnidadMedidas\Tables\UnidadMedidasTable;
use App\Models\UnidadMedida;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UnidadMedidaResource extends Resource
{
    protected static ?string $model = UnidadMedida::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Información de la Unidad de Medida')
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre')
                            ->placeholder('Ingrese el nombre de la unidad de medida: Millar, Caja, Docena, etc.')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('abreviatura')
                            ->label('Abreviatura')
                            ->placeholder('Ingrese la abreviatura de la unidad de medida: ML, CAJ, DOC, etc.')
                            ->required()
                            ->maxLength(10),

                        TextInput::make('factor')
                            ->label('Factor de Conversión')
                            ->placeholder('Ingrese el factor de conversión respecto a la unidad base (por defecto 1)')
                            ->numeric()
                            ->default(1)
                            ->required()
                            ->minValue(1)
                            ->helperText('El factor de conversión indica cuántas unidades de esta medida equivalen a la unidad base.'),

                        Toggle::make('permite_decimales')
                            ->label('¿Permite Decimales?')
                            ->default(false)
                            ->helperText('Indica si esta unidad de medida permite valores decimales.'),

                        Toggle::make('activo')
                            ->label('¿Activo?')
                            ->default(true),
                    ])->columnSpan(['lg' => 3]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->label('Nombre')
                    ->searchable()
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('abreviatura')
                    ->label('Abreviatura')
                    ->badge()
                    ->color('gray'),
                    // ->searchable()
                    // ->sortable(),

                TextColumn::make('factor')
                    ->label('Factor de Conversión')
                    ->sortable(),

                IconColumn::make('permite_decimales')
                    ->label('Decimales')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('activo')
                    ->label('Activo')
                    ->boolean()
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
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
            //
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Gestión Interna';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUnidadMedidas::route('/'),
            'create' => CreateUnidadMedida::route('/create'),
            'edit' => EditUnidadMedida::route('/{record}/edit'),
        ];
    }
}
