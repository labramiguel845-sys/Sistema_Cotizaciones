<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On; 
use App\Models\Producto;

class CartDropdown extends Component
{
    public $carrito = [];
    public $productos = [];

    public function mount()
    {
        $this->cargarProductos();
    }

    #[On('carritoActualizado')] 
    public function cargarProductos()
    {
        $this->carrito = session()->get('carrito', []);
        
        if (count($this->carrito) > 0) {
            $this->productos = Producto::whereIn('id', array_keys($this->carrito))->get();
        } else {
            $this->productos = [];
        }
    }

    public function quitar($id)
    {
        $carrito = session()->get('carrito', []);
        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);

            $this->dispatch('carritoActualizado'); 
        }
    }

    public function render()
    {
        return view('livewire.cart-dropdown');
    }
}