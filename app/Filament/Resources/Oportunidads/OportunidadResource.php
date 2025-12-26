<?php

namespace App\Filament\Resources\Oportunidads;
use App\Filament\Resources\Oportunidads\Pages\ListOportunidads;
use App\Filament\Resources\Oportunidads\Pages\ViewOportunidad;
use App\Filament\Resources\Oportunidads\Schemas\OportunidadForm;
use App\Filament\Resources\Oportunidads\Schemas\OportunidadInfolist;
use App\Models\Cotizacion;
use App\Models\CotizacionOferta;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class OportunidadResource extends Resource
{
    protected static ?string $model = Cotizacion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Megaphone;

    protected static ?string $recordTitleAttribute = 'Cotizacion';
    protected static ?string $navigationLabel = 'Oportunidades';
    protected static ?string $modelLabel = 'Oportunidad de Negocio';
    protected static ?string $slug = 'oportunidades';

    public static function form(Schema $schema): Schema
    {
        return OportunidadForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OportunidadInfolist::configure($schema);
    }

    public static function getEloquentQuery(): Builder
    {
        $user = FacadesAuth::user();
        $proveedor = $user->proveedor;

        $query = parent::getEloquentQuery();

        if ($proveedor) {
            return $query
                ->where('estado', 'buscando_prov')
                ->where('categoria_requerida', $proveedor->rubro)
                ->latest();
        }
        return $query->latest();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('codigo_cotizacion')
                    ->label('Código')
                    ->searchable()
                    ->weight('bold')
                    ->copyable(),
                
                TextColumn::make('total_items')
                    ->label('Cant. Productos')
                    ->badge()
                    ->color('info'),

                TextColumn::make('created_at')
                    ->label('Publicado hace')
                    ->since(),

                TextColumn::make('mi_estado')
                    ->label('Estado')
                    ->getStateUsing(function (Cotizacion $record) {
                        $proveedor = FacadesAuth::user()->proveedor;
                        if (!$proveedor) return 'No eres proveedor';
                        
                        $yaOferto = $record->ofertas()->where('proveedor_id', $proveedor->id)->exists();
                        return $yaOferto ? 'Ya enviaste oferta' : 'Disponible';
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Ya enviaste oferta' => 'success',
                        'Disponible' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                Action::make('ofertar')
                    ->label('Cotizar Ahora')
                    ->icon('heroicon-o-currency-dollar')
                    ->color('primary')
                    ->modalHeading('Enviar Propuesta Económica')
                    ->modalWidth('md')
                    ->hidden(function (Cotizacion $record) {
                        $proveedor = FacadesAuth::user()->proveedor;
                        return !$proveedor || $record->ofertas()->where('proveedor_id', $proveedor->id)->exists();
                    })
                    ->form([
                        TextInput::make('precio_ofertado')
                            ->label('Precio Total por todo el pedido (S/)')
                            ->numeric()
                            ->prefix('S/')
                            ->required(),

                        TextInput::make('dias_entrega')
                            ->label('Días estimados de entrega')
                            ->numeric()
                            ->suffix('días')
                            ->default(1)
                            ->required(),

                        FileUpload::make('archivo_adjunto')
                            ->label('Adjuntar PDF Formal (Opcional)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('ofertas'),

                        Textarea::make('comentarios_proveedor')
                            ->label('Comentarios / Condiciones')
                            ->placeholder('Ej: El precio incluye IGV y transporte...')
                            ->rows(3),
                    ])
                    ->action(function (array $data, Cotizacion $record) {
                        $proveedor = FacadesAuth::user()->proveedor;

                        CotizacionOferta::create([
                            'cotizacion_id' => $record->id,
                            'proveedor_id'  => $proveedor->id,
                            'precio_ofertado' => $data['precio_ofertado'],
                            'dias_entrega'    => $data['dias_entrega'],
                            'comentarios_proveedor' => $data['comentarios_proveedor'],
                            'archivo_adjunto' => $data['archivo_adjunto'] ?? null,
                            'estado' => 'pendiente'
                        ]);

                        Notification::make()
                            ->title('¡Oferta enviada con éxito!')
                            ->success()
                            ->send();
                    }),

                ViewAction::make()
                    ->label('Ver Productos'),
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
        return 'Gestión Comercial';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOportunidads::route('/'),
            'view' => ViewOportunidad::route('/{record}'),
        ];
    }
}
