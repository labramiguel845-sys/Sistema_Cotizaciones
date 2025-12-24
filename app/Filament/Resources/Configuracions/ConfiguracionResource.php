<?php

namespace App\Filament\Resources\Configuracions;

use App\Filament\Resources\Configuracions\Pages\ManageConfiguracions;
use App\Models\Configuracion;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ConfiguracionResource extends Resource
{
    protected static ?string $model = Configuracion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $recordTitleAttribute = 'nombre_empresa';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Tabs::make('Configuracion del Sistema')
                    ->tabs([
                        Tab::make('Negocio & Ventas')
                            ->icon('heroicon-o-currency-dollar')
                            ->schema([
                                TextInput::make('margen_global')
                                    ->label('Margen Global (%)')
                                    ->numeric()
                                    ->suffix('%')
                                    ->required(),

                                TextInput::make('impuesto_igv')
                                    ->label('IGV /IVA (%)')
                                    ->numeric()
                                    ->suffix('%')
                                    ->default(18),

                                Toggle::make('mostrar_minimos_en_web')
                                    ->label('Mostrar Mínimos (MOQ) al cliente'),
                            ]),

                        Tab::make('Datos Empresa')
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                TextInput::make('nombre_empresa')
                                    ->label('Nombre de la Empresa')
                                    ->required(),

                                TextInput::make('ruc_empresa')
                                    ->label('RUC / Tax ID'),

                                Textarea::make('direccion_fiscal')
                                    ->rows(2),

                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('telefono_soporte'),
                                        TextInput::make('email_contacto')
                                            ->email(),
                                    ]),
                                ]),

                        Tab::make('Logística')
                            ->icon('heroicon-o-truck')
                            ->schema([
                                TextInput::make('monto_minimo_envio_gratis')
                                    ->label('Envío Gratis a partir de:')
                                    ->prefix('S/')
                                    ->numeric()
                                    ->helperText('Dejar vacío si no se ofrece el servicio de envío gratis')
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre_empresa')
                    ->label('Empresa')
                    ->weight('bold')
                    ->description(fn(Configuracion $record) => $record->ruc_empresa),
                
                TextColumn::make('margen_global')
                    ->label('Margen Actual')
                    ->suffix('%')
                    ->badge()
                    ->color('success'),

                TextColumn::make('impuesto_igv')
                    ->label('IGV')
                    ->suffix('%'),

                TextColumn::make('updated_at')
                    ->label('Última Actualización')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->paginated(false)
            ->recordActions([
                EditAction::make()
                    ->label('Modificar Reglas')
                    ->modalHeading('Editar Configuración del Sistema')
                    ->modalWidth('5xl'),
            ])
            ->toolbarActions([
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageConfiguracions::route('/'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Gestión Interna';
    }

    public static function getNavigationLabel(): string
    {
        return 'Configuraciones';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Configuraciones';
    }

    public static function getModelLabel(): string
    {
        return 'Configuraciones';
    }

    public static function canCreate(): bool
    {
        return Configuracion::count() === 0;
    }
}
