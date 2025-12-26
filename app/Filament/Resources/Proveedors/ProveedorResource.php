<?php

namespace App\Filament\Resources\Proveedors;

use App\Filament\Resources\Proveedors\Pages\CreateProveedor;
use App\Filament\Resources\Proveedors\Pages\EditProveedor;
use App\Filament\Resources\Proveedors\Pages\ListProveedors;
use App\Filament\Resources\Proveedors\Schemas\ProveedorForm;
use App\Filament\Resources\Proveedors\Tables\ProveedorsTable;
use App\Models\Proveedor;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class ProveedorResource extends Resource
{
    protected static ?string $model = Proveedor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingOffice;

    protected static ?string $recordTitleAttribute = 'razon_social';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Datos de la Empresa')
                    ->schema([
                        Select::make('rubro')
                            ->label('Rubro / Especialidad')
                            ->options([
                                'informatica' => 'Informática y Tecnología',
                                'textil'      => 'Textil y Confecciones',
                                'oficina'     => 'Útiles de Oficina',
                                'limpieza'    => 'Limpieza',
                                'servicios'   => 'Servicios Generales',
                            ])
                            ->required(),
                        TextInput::make('razon_social')->required(),
                        TextInput::make('ruc')->length(11)->numeric()->required(),
                        TextInput::make('telefono')->tel(),
                        TextInput::make('direccion'),

                        // NUEVO CAMPO: DESCRIPCIÓN
                        Textarea::make('descripcion')
                            ->label('Descripción del Rubro')
                            ->rows(3)
                            ->columnSpanFull(), // Ocupa todo el ancho
                    ])->columns(2),

                Section::make('Cuenta de Acceso')
                    ->schema([
                        TextInput::make('user_name')
                            ->label('Nombre del Representante')
                            ->required(),
                            
                        TextInput::make('user_email')
                            ->label('Correo Electrónico')
                            ->email()
                            ->required()
                            ->rule(function ($record) {
                                $rule = Rule::unique('users', 'email');
                                if ($record && $record->user_id) {
                                    $rule->ignore($record->user_id);
                                }
                                return $rule;
                            }),

                        // CAMPO CONTRASEÑA (Con validación de confirmación)
                        TextInput::make('user_password')
                            ->label('Contraseña')
                            ->password()
                            ->confirmed() // <--- ESTO ACTIVA LA VALIDACIÓN "SAME"
                            ->required(fn (string $context) => $context === 'create'),

                        TextInput::make('user_password_confirmation')
                            ->label('Confirmar Contraseña')
                            ->password()
                            ->required(fn (string $context) => $context === 'create')
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('razon_social')
                    ->label('Empresa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('ruc')
                    ->label('RUC')
                    ->searchable(),

                TextColumn::make('user.email') 
                    ->label('Correo de Acceso')
                    ->icon('heroicon-m-envelope')
                    ->searchable(),

                TextColumn::make('telefono')
                    ->label('Teléfono'),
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
            'index' => ListProveedors::route('/'),
            'create' => CreateProveedor::route('/create'),
            'edit' => EditProveedor::route('/{record}/edit'),
        ];
    }
}
