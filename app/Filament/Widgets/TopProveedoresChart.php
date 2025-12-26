<?php

namespace App\Filament\Widgets;

use App\Models\CotizacionOferta;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopProveedoresChart extends ChartWidget
{
    protected ?string $heading = 'Top Proveedores Chart';

    protected function getData(): array
    {
        $data = CotizacionOferta::query()
            ->join('proveedores', 'cotizacion_ofertas.proveedor_id', '=', 'proveedores.id')
            ->where('cotizacion_ofertas.estado', 'ganadora')
            ->select(
                'proveedores.razon_social', 
                DB::raw('SUM(cotizacion_ofertas.precio_ofertado) as total_vendido')
            )
            ->groupBy('proveedores.razon_social')
            ->orderByDesc('total_vendido')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Monto Total Ganado (S/)',
                    'data' => $data->pluck('total_vendido'),
                    'backgroundColor' => '#8b5cf6', 
                    'borderColor' => '#7c3aed',
                    'borderWidth' => 1,
                    'barThickness' => 30, 
                    'borderRadius' => 5,  
                ],
            ],
            'labels' => $data->pluck('razon_social'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'y' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }
}
