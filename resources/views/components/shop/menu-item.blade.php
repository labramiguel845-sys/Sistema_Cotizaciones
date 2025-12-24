@props(['categoria'])

<li>
    @if($categoria->children->count() > 0)
        <button 
            @click="openSub({{ $categoria->id }}, '{{ $categoria->nombre }}')"
            class="w-full text-left px-6 py-3 text-sm text-gray-700 hover:bg-gray-100 flex items-center justify-between group"
        >
            <span class="font-medium">{{ $categoria->nombre }}</span>
            <svg class="h-4 w-4 text-gray-400 group-hover:text-gray-900" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>
    @else
        <button 
            wire:click="filtrarCategoria({{ $categoria->id }})" 
            @click="open = false"
            class="w-full text-left px-6 py-3 text-sm text-gray-700 hover:bg-gray-100"
        >
            {{ $categoria->nombre }}
        </button>
    @endif
</li>