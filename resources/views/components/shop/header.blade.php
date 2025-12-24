@props(['carrito'])

<nav class="bg-gradient-to-r from-purple-700 via-purple-600 to-fuchsia-600 sticky top-0 z-40 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 md:h-20 items-center justify-between gap-4">
            
            <div class="flex items-center gap-3 md:gap-6">
                
                <button 
                    type="button" 
                    @click="$dispatch('abrir-menu')" 
                    class="flex items-center gap-2 text-white p-2 md:px-4 md:py-2.5 rounded-lg md:rounded-full hover:bg-black/20 transition font-bold border border-transparent md:border-white/10"
                >
                    <svg class="w-7 h-7 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    
                    <span class="hidden md:block">Menú</span>
                </button>

                <a href="/" class="flex-shrink-0 text-white font-extrabold text-xl md:text-2xl tracking-tight">
                    Xmayor
                </a>
            </div>

            <div class="flex-1 max-w-2xl mx-auto hidden md:block">
                <div class="relative group">
                    <input 
                        type="search" 
                        wire:model.live.debounce.300ms="busqueda"
                        class="block w-full p-3 pl-5 text-sm text-gray-900 border border-gray-300 rounded-full bg-gray-50 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 shadow-inner" 
                        placeholder="Buscar marcas, productos..." 
                    >
                    <button type="submit" class="absolute right-1 top-1 bottom-1 bg-yellow-400 text-purple-900 px-5 rounded-full font-bold hover:bg-yellow-500 transition shadow-sm flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-4 md:gap-6">
                <a href="/app" class="hidden lg:flex flex-col items-end text-white leading-tight hover:opacity-80">
                    <span class="text-[10px] opacity-70">Bienvenido</span>
                    <span class="font-bold text-sm">@auth Mi Cuenta @else Iniciar Sesión @endauth</span>
                </a>

                <div class="ml-4 flow-root lg:ml-6">
                    @livewire('cart-dropdown') 
                </div>
            </div>
        </div>

        <div class="md:hidden pb-4">
            <input type="search" wire:model.live.debounce.300ms="busqueda" placeholder="¿Qué buscas hoy?" class="w-full rounded-lg border-none shadow-inner bg-white/95 text-sm">
        </div>
    </div>
</nav>