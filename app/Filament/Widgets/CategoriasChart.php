<?php

namespace App\Filament\Widgets;

use App\Models\Cotizacion;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class CategoriasChart extends ChartWidget
{
    protected ?string $heading = 'Categorías Más Solicitadas';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = Cotizacion::select('categoria_requerida', DB::raw('count(*) as total'))
            ->groupBy('categoria_requerida')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Solicitudes',
                    'data' => $data->pluck('total'), 
                    'backgroundColor' => [
                        '#f59e0b',
                        '#3b82f6', 
                        '#10b981', 
                        '#ef4444', 
                        '#8b5cf6',
                    ],
                ],
            ],
            'labels' => $data->pluck('categoria_requerida'), 
        ];
    }

    protected function getType(): string
    {
        return 'doughnut'; 
    }
}
