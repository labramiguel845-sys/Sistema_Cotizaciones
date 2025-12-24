<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Producto;
use App\Models\Categoria; // <--- Importante para el menú
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

class CotizacionPage extends Component
{
    public $carrito = [];
    public $productos = [];
    
    // Nota opcional por si quiere dejar un comentario en el pedido
    public $nota_adicional = '';

    public function mount()
    {
        $this->cargarCarrito();
    }

    public function cargarCarrito()
    {
        $this->carrito = session()->get('carrito', []);
        if (count($this->carrito) > 0) {
            $this->productos = Producto::whereIn('id', array_keys($this->carrito))->get();
        } else {
            $this->productos = [];
        }
    }

    public function actualizarCantidad($productoId, $cantidad)
    {
        if ($cantidad < 1) return;
        $this->carrito[$productoId] = $cantidad;
        session()->put('carrito', $this->carrito);
        // Actualizamos el mini-carrito del header también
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
        // 1. Si NO está logeado -> Mandar al Login de Filament
        if (!Auth::check()) {
            // Guardamos mensaje para mostrarlo luego (opcional)
            Notification::make()
                ->title('Inicia sesión para guardar tu cotización')
                ->info()
                ->send();

            // Redirección directa al Login de Filament
            return redirect('/app/login'); 
        }

        // 2. Si SÍ está logeado -> Guardar Cotización en BD
        /* Aquí iría tu lógica de:
           Cotizacion::create([...]);
        */

        // 3. Limpiar y avisar
        session()->forget('carrito');
        $this->dispatch('carritoActualizado');

        Notification::make()
            ->title('¡Solicitud Enviada!')
            ->body('Revisa el estado en tu panel.')
            ->success()
            ->send();

        // 4. Redirigir al Dashboard de Filament
        return redirect('/app/dashboard'); 
    }

    public function render()
    {
        // Cargamos las categorías para que el Menú Lateral funcione igual que en el catálogo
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