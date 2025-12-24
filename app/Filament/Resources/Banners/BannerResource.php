<?php

namespace App\Filament\Resources\Banners;

use App\Filament\Resources\Banners\Pages\CreateBanner;
use App\Filament\Resources\Banners\Pages\EditBanner;
use App\Filament\Resources\Banners\Pages\ListBanners;
use App\Filament\Resources\Banners\Schemas\BannerForm;
use App\Filament\Resources\Banners\Tables\BannersTable;
use App\Models\Banner;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'titulo';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Detalles del Banner')
                    ->schema([
                        FileUpload::make('imagen')
                            ->label('Imagen del Banner (Recomendado: 1920x500px)')
                            ->image()
                            ->disk('public')
                            ->directory('banners')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('titulo')
                            ->label('Título del Banner')
                            ->placeholder('Ej: Oferta de Verano')
                            ->maxLength(255),

                        TextInput::make('link')
                            ->label('Enlace del Banner')
                            ->placeholder('Ej: https://mi-sitio.com/oferta-verano')
                            ->maxLength(255),

                        DateTimePicker::make('fecha_inicio')
                            ->label('Fecha de Inicio')
                            ->placeholder('Selecciona la fecha y hora de inicio')
                            ->helperText('Si se deja vacío, el banner estará activo inmediatamente.')
                            ->native(false),

                        DateTimePicker::make('fecha_fin')
                            ->label('Fecha de Fin')
                            ->placeholder('Selecciona la fecha y hora de fin')
                            ->helperText('Si se deja vacío, el banner estará activo indefinidamente.')
                            ->after('fecha_inicio')
                            ->native(false),

                        TextInput::make('orden')
                            ->label('Orden de Aparición')
                            ->numeric()
                            ->default(0)
                            ->helperText('Los banners con menor orden aparecerán primero.'),

                        Toggle::make('activo')
                            ->label('¿Activo?')
                            ->default(true),
                    ])->columnSpan(['lg' => 3]),
            ])->columns( 3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->square()
                    ->disk('public')
                    ->height(60)
                    ->width(120),
                TextColumn::make('titulo')
                    ->label('Título')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('orden')
                    ->label('Orden')
                    ->sortable(),
                TextColumn::make('activo')
                    ->label('Activo')
                    ->sortable(),
            ])
            ->reorderable('orden')
            ->defaultSort('orden', 'asc');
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
            'index' => ListBanners::route('/'),
            'create' => CreateBanner::route('/create'),
            'edit' => EditBanner::route('/{record}/edit'),
        ];
    }
}
