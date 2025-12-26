<div class="relative" x-data="{ open: false }">
    <button 
        @click="open = !open" 
        x-on:carrito-actualizado.window="$el.classList.add('animate-bounce'); setTimeout(() => $el.classList.remove('animate-bounce'), 1000)"
        class="relative p-2 text-white hover:text-yellow-300 transition group"
    >
        <x-heroicon-o-shopping-cart class="w-7 h-7 md:w-8 md:h-8 stroke-2" />

        @if(count($carrito) > 0)
            <span class="absolute top-0 right-0 bg-yellow-400 text-purple-900 text-[10px] font-bold rounded-full w-4 h-4 md:w-5 md:h-5 flex items-center justify-center border border-purple-600 animate-bounce">
                {{ count($carrito) }}
            </span>
        @endif
    </button>

    <div 
        x-show="open"
        @click.outside="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
        style="display: none;"
        class="absolute right-0 z-50 mt-2 w-80 origin-top-right rounded-lg bg-white shadow-xl ring-1 ring-purple-700 ring-opacity-5 focus:outline-none overflow-hidden"
    >
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800 text-sm">Tu Cotización</h3>
            <span class="text-[10px] font-bold bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">{{ count($productos) }} items</span>
        </div>

        <div class="max-h-72 overflow-y-auto custom-scrollbar bg-white">
            @if(count($productos) > 0)
                @foreach($productos as $prod)
                    <div class="flex items-center px-4 py-3 hover:bg-gray-50 transition border-b border-gray-50 last:border-0 relative group/item">

                        <div class="h-12 w-12 flex-shrink-0 rounded border border-gray-100 bg-white p-0.5">
                            @php
                                $foto = $prod->imagenes; 
                                if(is_array($foto)) { $foto = $foto[0]; } 
                            @endphp
                            @if($prod->imagenes || $prod->imagen_ruta)
                                <img src="{{ asset('storage/'. ($foto ?? $prod->imagen_ruta)) }}" class="h-full w-full object-contain">
                            @else
                                <div class="flex items-center justify-center h-full text-xs">📦</div>
                            @endif
                        </div>

                        <div class="ml-3 flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate pr-4">{{ $prod->nombre }}</p>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-xs text-gray-500">Cant: <strong class="text-gray-900">{{ $carrito[$prod->id] }}</strong></span>
                                <button 
                                    wire:click="quitar({{ $prod->id }})" 
                                    class="text-red-500 hover:text-red-700 hover:bg-red-50 p-1.5 rounded-full transition group/trash"
                                    title="Quitar producto"
                                >
                                    <x-heroicon-o-trash class="w-5 h-5 stroke-2" />
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="px-4 py-8 text-center">
                    <p class="text-sm text-gray-400">Lista vacía.</p>
                </div>
            @endif
        </div>

        <div class="p-4 bg-gray-50 border-t border-gray-100">
            <a href="{{ route('cotizacion.detalle') }}" class="flex items-center justify-center w-full bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold py-2.5 px-4 rounded shadow-sm transition">
                Finalizar Solicitud
            </a>
        </div>
    </div>
</div>