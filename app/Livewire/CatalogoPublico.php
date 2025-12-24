<?php

namespace App\Livewire;

use App\Models\Banner;
use App\Models\Categoria;
use App\Models\Producto;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class CatalogoPublico extends Component
{
    use WithPagination; 

    public $carrito = []; 
    public $busqueda = ''; 
    public $categoria_seleccionada = ''; 
    
    public $orden = 'mas_nuevos'; 

    public function mount()
    {
        $this->carrito = Session::get('carrito', []);
    }

    #[On('carritoActualizado')]
    public function actualizarEstadoCarrito()
    {
        $this->carrito = Session::get('carrito', []);
    }

    public function agregar($productoId)
    {
        if (isset($this->carrito[$productoId])) {
            $this->carrito[$productoId]++;
        } else {
            $this->carrito[$productoId] = 1;
        }
        Session::put('carrito', $this->carrito);
        $this->agregarAlCotizador($productoId);
    }

    public function quitar($productoId)
    {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$productoId])) {
            if ($carrito[$productoId] > 1) {
                $carrito[$productoId]--;
            } else {
                unset($carrito[$productoId]);
            }
            
            session()->put('carrito', $carrito);
            $this->carrito = $carrito;

            $this->dispatch('carritoActualizado');
        }
    }

    public function limpiarFiltros()
    {
        $this->reset(['busqueda', 'categoria_seleccionada', 'orden']);
        $this->resetPage();
    }

    public function updatedBusqueda() { $this->resetPage(); }
    public function updatedCategoriaSeleccionada() { $this->resetPage(); }

    public function render()
    {
        $query = Producto::query()
            ->where('es_visible', true)
            ->with('categoria');

        if ($this->busqueda) {
            $query->where(function($q) {
                $q->where('nombre', 'like', '%' . $this->busqueda . '%')
                ->orWhere('sku', 'like', '%' . $this->busqueda . '%');
            });
        }
        if ($this->categoria_seleccionada) {
            $cat = Categoria::find($this->categoria_seleccionada);
            
            if ($cat) {
                if ($cat->parent_id === null) {
                    $hijosIds = $cat->children()->pluck('id')->toArray();
                    $idsParaBuscar = array_merge([$cat->id], $hijosIds);
                    $query->whereIn('categoria_id', $idsParaBuscar);
                } else {
                    $query->where('categoria_id', $cat->id);
                }
            }
        }

        switch ($this->orden) {
            case 'nombre_asc': $query->orderBy('nombre', 'asc'); break;
            case 'nombre_desc': $query->orderBy('nombre', 'desc'); break;
            default: $query->latest(); break;
        }

        $categoriasMenu = Categoria::query()
            ->whereNull('parent_id') 
            ->where('activo', true)
            ->with(['children' => function($q) {
                $q->where('activo', true); 
            }])
            ->get();

        $banners = Banner::query()
            ->where('activo', true)
            ->where(function ($query) {
                $query->whereNull('fecha_inicio')
                    ->orWhere('fecha_inicio', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', now());
            })
            ->orderBy('orden', 'asc')
            ->get();

        return view('livewire.catalogo-publico', [
            'productos' => $query->paginate(12),
            'categorias' => $categoriasMenu,
            'banners' => $banners,
        ])->layout('components.layouts.tienda');
    }

    public function agregarAlCotizador($productoId)
    {
        $producto = Producto::find($productoId);

        if (!$producto) {
            return;
        }
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$productoId])) {
            $carrito[$productoId]++;
        } else {
            $carrito[$productoId] = 1;
        }

        session()->put('carrito', $carrito);
        $this->carrito = $carrito;

        $this->dispatch('carritoActualizado'); 
        Notification::make()
            ->title('Agregado al cotizador')
            ->success()
            ->send();
    }

    public function quitarDelTodo($productoId)
    {
        $carrito = session()->get('carrito', []);
        if (isset($carrito[$productoId])) {
            unset($carrito[$productoId]); 
            session()->put('carrito', $carrito);
            
            $this->carrito = $carrito;

            $this->dispatch('carritoActualizado');
            Notification::make()
                ->title('Eliminado de la cotización')
                ->warning()
                ->send();
        }
    }
    
    public function filtrarCategoria($id)
    {
        $this->categoria_seleccionada = $id;
    }
}
