<div class="min-h-screen bg-gray-50 font-sans text-gray-900 pb-20">

    <x-shop.header :carrito="$carrito" />
    <x-shop.menu-lateral :categorias="$categorias" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-4">
        
        <h1 class="text-3xl font-extrabold text-gray-900 mb-8 flex items-center gap-3">
            <span class="bg-purple-100 text-purple-600 p-2 rounded-lg">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </span>
            Revisión de Solicitud
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-900">Productos seleccionados</h2>
                    <span class="text-sm text-gray-500">{{ count($productos) }} items</span>
                </div>

                @if(count($productos) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-white border-b border-gray-100 uppercase font-bold text-gray-400 text-xs">
                                <tr>
                                    <th class="px-6 py-4">Producto</th>
                                    <th class="px-6 py-4 text-center">Cant.</th>
                                    <th class="px-6 py-4 text-right"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($productos as $prod)
                                    <tr class="hover:bg-purple-50/30 transition group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-4">
                                                <div class="w-14 h-14 bg-white rounded-lg border border-gray-200 p-1 flex-shrink-0">
                                                    @php
                                                        $foto = $prod->imagenes; 
                                                        if(is_array($foto)) { $foto = $foto[0]; } 
                                                    @endphp
                                                    @if($prod->imagenes || $prod->imagen_ruta)
                                                        <img src="{{ asset('storage/'. ($foto ?? $prod->imagen_ruta)) }}" class="w-full h-full object-contain">
                                                    @else
                                                        <div class="flex items-center justify-center h-full text-lg">📦</div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="font-semibold text-gray-800 block">{{ $prod->nombre }}</span>
                                                    <span class="text-xs text-gray-400">{{ $prod->categoria->nombre ?? 'General' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="w-40">
                                                <div class="flex items-center w-full border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 transition-all shadow-sm">
                                                    <input 
                                                        type="number" 
                                                        min="{{ $prod->venta_minima }}" 
                                                        step="{{ $prod->multiplo_venta }}"
                                                        wire:change="actualizarCantidad({{ $prod->id }}, $event.target.value)"
                                                        value="{{ $carrito[$prod->id] }}"
                                                        class="w-full border-none focus:ring-0 focus:border-none outline-none focus:outline-none text-center font-bold text-gray-900 p-2 text-sm appearance-none bg-transparent"
                                                        placeholder="0"
                                                    >
                                                    <div class="bg-gray-100 text-gray-500 text-xs font-bold uppercase px-3 py-2.5 border-l border-gray-200 select-none flex items-center justify-center min-w-[3.5rem]">
                                                        {{ $prod->unidadMedida->abreviatura ?? substr($prod->unidadMedida->nombre ?? 'UND', 0, 3) }}
                                                    </div>

                                                </div>
                                                <div class="flex justify-between items-center mt-1 px-1">
                                                    @if(($carrito[$prod->id] ?? 0) <= $prod->venta_minima)
                                                        <span class="text-[10px] text-orange-600 font-medium">
                                                            Mín: {{ $prod->venta_minima + 0 }} 
                                                        </span>
                                                    @else
                                                        <span></span> 
                                                    @endif
                                                    @if($prod->unidadMedida && $prod->unidadMedida->permite_decimales)
                                                        <span class="text-[9px] text-gray-400" title="Permite decimales">0.00</span>
                                                    @endif
                                                </div>

                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button wire:click="eliminarProducto({{ $prod->id }})" class="text-gray-400 hover:text-red-500 transition p-2 hover:bg-red-50 rounded-full">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <div class="inline-block p-4 rounded-full bg-gray-100 mb-3">
                            <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <p class="text-gray-500 mb-4 font-medium">Tu lista de cotización está vacía.</p>
                        <a href="/" class="text-purple-600 font-bold hover:underline">Volver al catálogo</a>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 sticky top-28">

                    <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        Resumen
                    </h2>

                    <div class="space-y-3 mb-6 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Total Productos:</span>
                            <span class="font-bold text-gray-900">{{ count($productos) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Unidades Totales:</span>
                            <span class="font-bold text-gray-900">{{ array_sum($carrito) }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-100 mt-3">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nota para el vendedor (Opcional)</label>
                            <textarea wire:model="nota_adicional" rows="2" class="w-full bg-gray-50 border-gray-200 rounded-lg text-sm focus:ring-purple-500 focus:border-purple-500" placeholder="Ej: Urgente, incluir envío..."></textarea>
                        </div>
                    </div>

                    @if(auth()->check())
                        <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4 flex items-start gap-3">
                            <div class="bg-green-100 p-1 rounded-full text-green-600 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-green-800">Conectado como:</p>
                                <p class="text-sm text-green-700 font-medium truncate w-40">{{ auth()->user()->name }}</p>
                            </div>
                        </div>

                        <button 
                            wire:click="procesarSolicitud"
                            wire:loading.attr="disabled"
                            class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-purple-500/30 transition transform active:scale-95 flex items-center justify-center gap-2"
                        >
                            <span wire:loading.remove>Confirmar Solicitud</span>
                            <span wire:loading>Enviando...</span>
                            <svg wire:loading.remove class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </button>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
                            <p class="text-xs text-yellow-800">
                                <strong>Nota:</strong> Necesitas ingresar a tu cuenta para guardar esta cotización.
                            </p>
                        </div>

                        <button 
                            wire:click="procesarSolicitud"
                            class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 px-6 rounded-xl shadow-lg transition transform active:scale-95 flex items-center justify-center gap-2 group"
                        >
                            <span>Iniciar Sesión para Cotizar</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" /></svg>
                        </button>
                    @endif

                    <p class="text-[10px] text-gray-400 text-center mt-4">
                        Al confirmar, nuestros asesores revisarán tu pedido.
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>