<?php

namespace App\Filament\Widgets;

use App\Models\Cotizacion;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $gananciaNeta = Cotizacion::where('estado', 'pagado')->sum('margen_ganancia');
        $ventasTotales = Cotizacion::where('estado', 'pagado')->sum('total_cliente');
        $pendientes = Cotizacion::where('estado', 'pendiente')->count();

        return [
            Stat::make('Ganancia Neta (Comisiones)', 'S/ ' . number_format($gananciaNeta, 2))
                ->description('Dinero real para la empresa')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]), 

            Stat::make('Volumen de Ventas', 'S/ ' . number_format($ventasTotales, 2))
                ->description('Total transaccionado')
                ->color('info'),

            Stat::make('Solicitudes Pendientes', $pendientes)
                ->description('Clientes esperando aprobación')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendientes > 0 ? 'danger' : 'success'),
        ];
    }
}
