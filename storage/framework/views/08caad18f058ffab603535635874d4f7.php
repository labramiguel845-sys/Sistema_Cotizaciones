<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['producto', 'enCarrito' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['producto', 'enCarrito' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="w-full bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full group relative">
    <div class="h-56 overflow-hidden relative bg-gray-50 p-4 rounded-t-lg flex items-center justify-center">
        <?php
            $foto = $producto->imagenes; 
            if(is_array($foto)) { $foto = $foto[0]; } 
        ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($producto->imagenes || $producto->imagen_ruta): ?>
             <img 
                class="object-contain h-full w-full group-hover:scale-110 transition duration-500" 
                src="<?php echo e(asset('storage/'. ($foto ?? $producto->imagen_ruta))); ?>" 
                alt="<?php echo e($producto->name ?? $producto->nombre); ?>" 
            />
        <?php else: ?>
            <span class="text-6xl grayscale opacity-50">📦</span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($producto->categoria): ?>
            <span class="absolute top-2 left-2 bg-purple-100 text-purple-800 text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider border border-purple-200">
                <?php echo e($producto->categoria->nombre); ?>

            </span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <span class="absolute bottom-2 right-2 bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded-md border border-yellow-300 shadow-sm">
            Venta x <?php echo e($producto->unidad ?? 'Unidad'); ?>

        </span>
    </div>


    <div class="px-4 pb-4 pt-3 flex-1 flex flex-col">
        <a href="#">
            <h5 class="text-base font-bold text-gray-800 leading-tight line-clamp-2 mb-2 group-hover:text-purple-600 transition h-10">
                <?php echo e($producto->name ?? $producto->nombre); ?>

            </h5>
        </a>

        <p class="text-xs text-gray-500 mb-3 line-clamp-2">
            <?php echo e($producto->descripcion_corta ?? 'Producto de alta rotación ideal para negocio...'); ?>

        </p>
        
        <div class="flex items-center mb-3">
            <div class="flex text-yellow-400 text-xs gap-0.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i=0; $i<5; $i++): ?> <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <span class="text-gray-400 text-xs ml-1">(Stock Disponible)</span>
        </div>

        <div class="mt-auto border-t border-gray-100 pt-3">
            
            <div class="flex items-center justify-between mb-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($producto->price) && $producto->price > 0): ?>
                    <div class="flex flex-col">
                        <span class="text-xs text-gray-400 font-medium">Ref.</span>
                        <span class="text-xl font-extrabold text-gray-900">S/ <?php echo e(number_format($producto->price, 2)); ?></span>
                    </div>
                <?php else: ?>
                    <span class="text-sm font-bold text-gray-400">
                        Precio Variable
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($enCarrito): ?>
                <button 
                    wire:click="quitarDelTodo(<?php echo e($producto->id); ?>)" 
                    class="w-full bg-green-100 text-green-700 border border-green-300 font-bold py-2 px-4 rounded-lg hover:bg-red-100 hover:text-red-600 hover:border-red-300 transition-all flex items-center justify-center gap-2 group/btn"
                >
                    <svg class="w-5 h-5 group-hover/btn:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <svg class="w-5 h-5 hidden group-hover/btn:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    
                    <span class="group-hover/btn:hidden">¡Cotizado!</span>
                    <span class="hidden group-hover/btn:inline">Quitar</span>
                </button>
            <?php else: ?>
                <button 
                    wire:click="agregarAlCotizador(<?php echo e($producto->id); ?>)" 
                    wire:loading.attr="disabled"
                    wire:target="agregarAlCotizador(<?php echo e($producto->id); ?>)"
                    class="w-full group bg-white border-2 border-purple-600 text-purple-700 font-bold py-2 px-4 rounded-lg hover:bg-purple-600 hover:text-white transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-wait"
                >
                    <span 
                        wire:loading.remove 
                        wire:target="agregarAlCotizador(<?php echo e($producto->id); ?>)" 
                        class="flex items-center gap-2"
                    >
                        <span>Cotizar</span>
                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </span>

                    <span 
                        wire:loading 
                        wire:target="agregarAlCotizador(<?php echo e($producto->id); ?>)" 
                        class="flex items-center gap-2"
                    >
                        <svg class="animate-spin h-5 w-5 text-purple-600 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-sm"></span>
                    </span>
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>
    </div>
</div><?php /**PATH C:\laragon\www\laravel\Sistema_Cotizaciones\resources\views/components/shop/card.blade.php ENDPATH**/ ?>