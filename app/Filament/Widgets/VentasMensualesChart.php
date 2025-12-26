<?php

namespace App\Filament\Widgets;

use App\Models\Cotizacion;

use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class VentasMensualesChart extends ChartWidget
{
    protected ?string $heading = 'Ventas Realizadas (Último Año)';
    protected static ?int $sort = 2; 

    protected function getData(): array
    {
        $data = Trend::model(Cotizacion::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->sum('total_cliente');

        return [
            'datasets' => [
                [
                    'label' => 'Ventas (S/)',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#3b82f6', 
                    'fill' => true,
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
