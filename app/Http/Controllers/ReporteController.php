<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\CotizacionOferta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function descargar()
    {
        $gananciaNeta = Cotizacion::where('estado', 'pagado')->sum('margen_ganancia');
        $ventasTotales = Cotizacion::where('estado', 'pagado')->sum('total_cliente');
        $totalPedidos = Cotizacion::count();

        $ventasMensuales = Cotizacion::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mes"), 
                DB::raw('sum(total_cliente) as total')
            )
            ->where('estado', 'pagado')
            ->groupBy('mes')
            ->orderBy('mes', 'desc')
            ->limit(12)
            ->get();

        $topProveedores = CotizacionOferta::join('proveedores', 'cotizacion_ofertas.proveedor_id', '=', 'proveedores.id')
            ->where('cotizacion_ofertas.estado', 'ganadora')
            ->select('proveedores.razon_social', DB::raw('SUM(cotizacion_ofertas.precio_ofertado) as total_vendido'))
            ->groupBy('proveedores.razon_social')
            ->orderByDesc('total_vendido')
            ->limit(5)
            ->get();

        $categorias = Cotizacion::select('categoria_requerida', DB::raw('count(*) as total'))
            ->groupBy('categoria_requerida')
            ->orderByDesc('total')
            ->get();

        $pdf = Pdf::loadView('report.gerencial', compact(
            'gananciaNeta', 
            'ventasTotales', 
            'totalPedidos', 
            'ventasMensuales', 
            'topProveedores', 
            'categorias'
        ));

        return $pdf->download('Reporte_Gerencial_' . date('Y-m-d') . '.pdf');
    }
}