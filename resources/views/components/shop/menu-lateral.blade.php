@props(['categorias'])

<div 
    x-data="{ 
        open: false,
        view: 'main',
        activeParent: null,
        tituloSub: '',
        expanded: false, // NUEVO: Controla el desplegable 'Ver más'
        
        openSub(id, nombre) {
            this.activeParent = id;
            this.tituloSub = nombre;
            this.view = 'sub';
        },

        goBack() {
            this.view = 'main';
            setTimeout(() => { this.activeParent = null }, 300);
        }
    }" 
    @abrir-menu.window="open = true"
    x-show="open" 
    style="display: none;" 
    class="relative z-[60]" 
    role="dialog" 
    aria-modal="true"
>
    <div 
        x-show="open"
        x-transition:enter="ease-in-out duration-500"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in-out duration-500"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false; setTimeout(() => view = 'main', 500)" 
        class="fixed inset-0 bg-gray-900/80 transition-opacity backdrop-blur-sm"
    ></div>

    <div class="fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="pointer-events-none fixed inset-y-0 left-0 flex max-w-full pr-10">
                
                <div 
                    x-show="open"
                    x-transition:enter="transform transition ease-in-out duration-500"
                    x-transition:enter-start="-translate-x-full"
                    x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-500"
                    x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="-translate-x-full"
                    class="pointer-events-auto w-screen max-w-xs sm:max-w-sm bg-white shadow-2xl relative overflow-hidden flex flex-col"
                >
                    
                    <div class="bg-[#8b098b] px-6 py-4 flex items-center gap-3 shrink-0 text-white">
                        <div class="bg-white/20 p-1 rounded-full">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <div>
                            @auth
                                <p class="text-xs font-bold opacity-80">Hola, {{ auth()->user()->name }}</p>
                            @else
                                <p class="text-xs font-bold opacity-80">Hola, identifícate</p>
                            @endauth
                            <h2 class="text-lg font-bold leading-none">Menú Principal</h2>
                        </div>
                        <button @click="open = false" class="ml-auto text-white/60 hover:text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="flex-1 relative overflow-hidden bg-white">
                        
                        <div 
                            class="absolute inset-0 overflow-y-auto transition-transform duration-300 ease-in-out bg-white pb-10"
                            :class="view === 'main' ? 'translate-x-0' : '-translate-x-full'"
                        >
                            <div class="py-2">
                                <h3 class="px-6 py-3 text-sm font-bold text-gray-900 uppercase tracking-wider">Departamentos</h3>
                                
                                <ul class="space-y-0">
                                    <li>
                                        <button wire:click="filtrarCategoria('')" @click="open = false" class="w-full text-left px-6 py-3 text-sm text-gray-700 hover:bg-gray-100 flex items-center font-medium">
                                            Ver Todo el Catálogo
                                        </button>
                                    </li>

                                    @foreach($categorias->take(9) as $padre)
                                        @include('components.shop.menu-item', ['categoria' => $padre])
                                    @endforeach

                                    <div x-show="expanded" x-collapse style="display: none;">
                                        @foreach($categorias->skip(9) as $padre)
                                            @include('components.shop.menu-item', ['categoria' => $padre])
                                        @endforeach
                                    </div>

                                    @if($categorias->count() > 9)
                                        <li class="border-t border-gray-100 mt-2 pt-2">
                                            <button 
                                                @click="expanded = !expanded" 
                                                class="w-full text-left px-6 py-3 text-sm font-bold text-gray-500 hover:text-gray-900 hover:bg-gray-50 flex items-center gap-2 transition-colors"
                                            >
                                                <span x-text="expanded ? 'Ver menos' : 'Ver más'"></span>
                                                <svg class="w-4 h-4 transition-transform duration-300" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </li>
                                    @endif

                                </ul>
                            </div>
                        </div>

                        <div 
                            class="absolute inset-0 overflow-y-auto transition-transform duration-300 ease-in-out bg-white pb-10"
                            :class="view === 'sub' ? 'translate-x-0' : 'translate-x-full'"
                        >
                            <div class="sticky top-0 bg-white border-b border-gray-200 shadow-sm z-10">
                                <button @click="goBack()" class="w-full px-6 py-3 text-left flex items-center text-sm font-bold text-gray-600 hover:bg-gray-50">
                                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                                    MENÚ PRINCIPAL
                                </button>
                                <div class="px-6 py-3 border-t border-gray-100 bg-gray-50">
                                    <h3 class="text-lg font-extrabold text-gray-900" x-text="tituloSub"></h3>
                                </div>
                            </div>

                            <ul class="py-2">
                                @foreach($categorias as $padre)
                                    <template x-if="activeParent === {{ $padre->id }}">
                                        <div>
                                            <li>
                                                <button wire:click="filtrarCategoria({{ $padre->id }})" @click="open = false" class="w-full text-left px-6 py-3 text-sm text-gray-900 hover:bg-gray-100 font-bold">
                                                    Ver todo <span x-text="tituloSub"></span>
                                                </button>
                                            </li>
                                            @foreach($padre->children as $hijo)
                                                <li>
                                                    <button wire:click="filtrarCategoria({{ $hijo->id }})" @click="open = false" class="w-full text-left px-6 py-3 text-sm text-gray-600 hover:text-purple-600 hover:bg-gray-50">
                                                        {{ $hijo->nombre }}
                                                    </button>
                                                </li>
                                            @endforeach
                                        </div>
                                    </template>
                                @endforeach
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>