<?php

namespace App\Filament\Widgets;

use App\Models\Cotizacion;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class RentabilidadChart extends ChartWidget
{
    protected ?string $heading = 'Rentabilidad: Facturación vs. Ganancia Real';

    protected static ?int $sort = 5;
    // protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $ventas = Trend::model(Cotizacion::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->sum('total_cliente');

        $ganancias = Trend::model(Cotizacion::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->sum('margen_ganancia');

        return [
            'datasets' => [
                [
                    'label' => 'Facturación Total (S/)',
                    'data' => $ventas->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#3b82f6', 
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)', 
                    'fill' => false,
                ],
                [
                    'label' => 'Mi Ganancia Neta (S/)',
                    'data' => $ganancias->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.2)', 
                    'fill' => true,
                ],
            ],
            'labels' => $ventas->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
