<?php

namespace App\Filament\App\Resources\Cotizacions;

use App\Filament\App\Resources\Cotizacions\Pages\CreateCotizacion;
use App\Filament\App\Resources\Cotizacions\Pages\EditCotizacion;
use App\Filament\App\Resources\Cotizacions\Pages\ListCotizacions;
use App\Filament\App\Resources\Cotizacions\Schemas\CotizacionForm;
use App\Filament\App\Resources\Cotizacions\Tables\CotizacionsTable;
use App\Models\Cotizacion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CotizacionResource extends Resource
{
    protected static ?string $model = Cotizacion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'codigo';

    public static function form(Schema $schema): Schema
    {
        return CotizacionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CotizacionsTable::configure($table);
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
            'index' => ListCotizacions::route('/'),
            'create' => CreateCotizacion::route('/create'),
            'edit' => EditCotizacion::route('/{record}/edit'),
        ];
    }
}
