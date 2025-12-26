<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['categoria']));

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

foreach (array_filter((['categoria']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<li>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categoria->children->count() > 0): ?>
        <button 
            @click="openSub(<?php echo e($categoria->id); ?>, '<?php echo e($categoria->nombre); ?>')"
            class="w-full text-left px-6 py-3 text-sm text-gray-700 hover:bg-gray-100 flex items-center justify-between group"
        >
            <span class="font-medium"><?php echo e($categoria->nombre); ?></span>
            <svg class="h-4 w-4 text-gray-400 group-hover:text-gray-900" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>
    <?php else: ?>
        <button 
            wire:click="filtrarCategoria(<?php echo e($categoria->id); ?>)" 
            @click="open = false"
            class="w-full text-left px-6 py-3 text-sm text-gray-700 hover:bg-gray-100"
        >
            <?php echo e($categoria->nombre); ?>

        </button>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</li><?php /**PATH C:\laragon\www\laravel\Sistema_Cotizaciones\resources\views/components/shop/menu-item.blade.php ENDPATH**/ ?>