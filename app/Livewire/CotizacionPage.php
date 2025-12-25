<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Cotizacion;
use App\Models\CotizacionDetalle;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class CotizacionPage extends Component
{
    public $carrito = [];
    public $productos = [];
    
    public $nota_adicional = '';

    public function mount()
    {
        $this->cargarCarrito();
    }

    public function cargarCarrito()
    {
        $this->carrito = session()->get('carrito', []);
        if (count($this->carrito) > 0) {
            $this->productos = Producto::whereIn('id', array_keys($this->carrito))
                                ->with('unidadMedida')
                                ->get();
        } else {
            $this->productos = [];
        }
    }

    public function actualizarCantidad($productoId, $cantidad)
    {
        $producto = Producto::find($productoId);
        
        if(!$producto) return;

        if ($cantidad < $producto->venta_minima) {
            $cantidad = $producto->venta_minima;
        }

        $this->carrito[$productoId] = $cantidad;
        session()->put('carrito', $this->carrito);
        $this->dispatch('carritoActualizado');
    }

    public function eliminarProducto($productoId)
    {
        unset($this->carrito[$productoId]);
        session()->put('carrito', $this->carrito);
        $this->cargarCarrito();
        $this->dispatch('carritoActualizado');
    }

    public function procesarSolicitud()
    {
        if (!Auth::check()) {
            Notification::make()
                ->title('Inicia sesión para guardar tu cotización')
                ->info()
                ->send();

            return redirect('/app/login'); 
        }

        if (empty($this->carrito)) {
             Notification::make()
                ->title('Tu carrito está vacío')
                ->warning()
                ->send();
            return;
        }

        DB::beginTransaction(); 

        try {
            $cotizacion = Cotizacion::create([
                'user_id' => Auth::id(),
                'codigo_cotizacion' => 'COT-' . strtoupper(uniqid()), 
                'nombre_cliente' => Auth::user()->name,
                'total_items' => count($this->carrito), 
                'total_unidades' => array_sum($this->carrito), 
                'estado' => 'pendiente',
                'nota_adicional' => $this->nota_adicional,
            ]);

            $productosDb = Producto::whereIn('id', array_keys($this->carrito))
                            ->with('unidadMedida')
                            ->get();

            foreach ($productosDb as $prod) {
                CotizacionDetalle::create([
                    'cotizacion_id' => $cotizacion->id,
                    'producto_id'   => $prod->id,
                    'nombre_producto' => $prod->nombre,
                    'cantidad'      => $this->carrito[$prod->id],
                    'unidad_nombre' => $prod->unidadMedida->nombre ?? 'Unidad', 
                    'precio_unitario' => $prod->precio_referencial ?? 0,
                ]);
            }

            DB::commit(); 

            session()->forget('carrito');
            $this->carrito = []; 
            $this->dispatch('carritoActualizado');

            Notification::make()
                ->title('¡Solicitud Enviada!')
                ->body('Tu código es: ' . $cotizacion->codigo_cotizacion)
                ->success()
                ->send();
            
            return redirect('/app/cotizacions'); 

        } catch (\Exception $e) {
            DB::rollBack();
            
            Notification::make()
                ->title('Error al procesar')
                ->body('Ocurrió un error inesperado. Inténtalo de nuevo.')
                ->danger()
                ->send();
        }
    }

    public function render()
    {
        $categoriasMenu = Categoria::query()
            ->whereNull('parent_id') 
            ->where('activo', true)
            ->with(['children' => function($q) {
                $q->where('activo', true); 
            }])
            ->get();

        return view('livewire.cotizacion-page', [
            'categorias' => $categoriasMenu
        ])->layout('components.layouts.tienda');
    }
}