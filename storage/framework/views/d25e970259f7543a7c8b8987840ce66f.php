<div class="min-h-screen bg-gray-50 font-sans text-gray-900 pb-20">
    <?php if (isset($component)) { $__componentOriginalbbc8c72e5efdc313b6cca8fcba9f54af = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbbc8c72e5efdc313b6cca8fcba9f54af = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.header','data' => ['carrito' => $carrito]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['carrito' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($carrito)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbbc8c72e5efdc313b6cca8fcba9f54af)): ?>
<?php $attributes = $__attributesOriginalbbc8c72e5efdc313b6cca8fcba9f54af; ?>
<?php unset($__attributesOriginalbbc8c72e5efdc313b6cca8fcba9f54af); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbbc8c72e5efdc313b6cca8fcba9f54af)): ?>
<?php $component = $__componentOriginalbbc8c72e5efdc313b6cca8fcba9f54af; ?>
<?php unset($__componentOriginalbbc8c72e5efdc313b6cca8fcba9f54af); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal11611501ec95d1bf95831eaf95fffd49 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal11611501ec95d1bf95831eaf95fffd49 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.menu-lateral','data' => ['categorias' => $categorias]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.menu-lateral'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['categorias' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($categorias)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal11611501ec95d1bf95831eaf95fffd49)): ?>
<?php $attributes = $__attributesOriginal11611501ec95d1bf95831eaf95fffd49; ?>
<?php unset($__attributesOriginal11611501ec95d1bf95831eaf95fffd49); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal11611501ec95d1bf95831eaf95fffd49)): ?>
<?php $component = $__componentOriginal11611501ec95d1bf95831eaf95fffd49; ?>
<?php unset($__componentOriginal11611501ec95d1bf95831eaf95fffd49); ?>
<?php endif; ?>
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banners->count() > 0): ?>
        <div class="w-full relative z-0">
            <?php if (isset($component)) { $__componentOriginal562fd1feeea3634f8f9f14d8fd39b584 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal562fd1feeea3634f8f9f14d8fd39b584 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.carousel','data' => ['banners' => $banners]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.carousel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['banners' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($banners)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal562fd1feeea3634f8f9f14d8fd39b584)): ?>
<?php $attributes = $__attributesOriginal562fd1feeea3634f8f9f14d8fd39b584; ?>
<?php unset($__attributesOriginal562fd1feeea3634f8f9f14d8fd39b584); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal562fd1feeea3634f8f9f14d8fd39b584)): ?>
<?php $component = $__componentOriginal562fd1feeea3634f8f9f14d8fd39b584; ?>
<?php unset($__componentOriginal562fd1feeea3634f8f9f14d8fd39b584); ?>
<?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-white border-b border-gray-100 mb-8 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="flex flex-col items-center group">
                    <div class="w-16 h-16 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition duration-300">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">1. Arma tu Pedido</h3>
                    <p class="text-sm text-gray-500 px-4">Selecciona los productos y cantidades. Sin pagos por adelantado.</p>
                </div>
                <div class="flex flex-col items-center group">
                    <div class="w-16 h-16 bg-yellow-50 text-yellow-500 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition duration-300">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">2. Cotizamos al Mejor Precio</h3>
                    <p class="text-sm text-gray-500 px-4">Contactamos a fabricantes directos para conseguirte el mejor margen.</p>
                </div>
                <div class="flex flex-col items-center group">
                    <div class="w-16 h-16 bg-green-50 text-green-600 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition duration-300">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">3. Confirmas y Recibes</h3>
                    <p class="text-sm text-gray-500 px-4">Apruebas el presupuesto y coordinamos el envío a tu local.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-br from-gray-900 to-purple-900 text-white py-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-10">
                <div class="lg:w-1/2 text-center lg:text-left">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4 leading-tight">
                        ¿Tu lista de compras es muy larga o específica?
                    </h2>
                    <p class="text-purple-200 text-lg mb-6">
                        No pierdas tiempo buscando producto por producto. Somos brokers mayoristas con acceso a cientos de fábricas.
                    </p>
                    <div class="flex flex-wrap justify-center lg:justify-start gap-4">
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg px-4 py-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="text-sm font-medium">Búsqueda Internacional</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg px-4 py-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            <span class="text-sm font-medium">Mejor Precio x Volumen</span>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/3 w-full bg-white text-gray-900 rounded-2xl shadow-2xl p-6 transform hover:-translate-y-1 transition duration-300">
                    <div class="text-center mb-6">
                        <h3 class="font-bold text-xl text-gray-900">Solicitud Rápida</h3>
                        <p class="text-sm text-gray-500">¿Qué necesitas cotizar hoy?</p>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Producto / Requerimiento</label>
                            <input type="text" placeholder="Ej: 500 Sillas de Oficina Ergonómicas" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent transition outline-none text-sm">
                        </div>
                        
                        <button class="w-full bg-yellow-400 hover:bg-yellow-500 text-yellow-900 font-bold py-3 px-4 rounded-lg shadow-lg shadow-yellow-400/30 transition transform active:scale-95 flex items-center justify-center gap-2">
                            <span>Contactar un Asesor</span>
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                        <p class="text-[10px] text-center text-gray-400">
                            Respuesta promedio: 2 horas hábiles.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <span class="w-1.5 h-8 bg-purple-600 rounded-full"></span>
                Explora por Industrias
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categorias->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button wire:click="filtrarCategoria(<?php echo e($cat->id); ?>)" class="group relative h-40 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                        <div class="absolute inset-0 bg-gray-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cat->imagen): ?>
                                <img src="<?php echo e(asset('storage/..'.$cat->imagen)); ?>" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition duration-700">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 opacity-50"></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-4">
                            <h3 class="text-white font-bold text-lg group-hover:text-yellow-300 transition"><?php echo e($cat->nombre); ?></h3>
                        </div>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <style>
            .scrollbar-hide::-webkit-scrollbar {
                display: none;
            }

            .scrollbar-hide {
                -ms-overflow-style: none;  
                scrollbar-width: none;  
            }
        </style>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$busqueda): ?>
            <div class="mb-16 border-b border-gray-200 pb-12"> 
                <div class="flex items-center justify-between mb-6 px-1">
                    <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                        <span>🔥</span> Recién llegados
                    </h2>
                    <div class="hidden md:flex items-center gap-2">
                        <button @click="document.getElementById('slider-novedades').scrollBy({left: -300, behavior: 'smooth'})" 
                                class="p-2 rounded-full bg-white border border-gray-200 text-gray-600 hover:bg-purple-50 hover:text-purple-600 hover:border-purple-200 shadow-sm transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button @click="document.getElementById('slider-novedades').scrollBy({left: 300, behavior: 'smooth'})" 
                                class="p-2 rounded-full bg-white border border-gray-200 text-gray-600 hover:bg-purple-50 hover:text-purple-600 hover:border-purple-200 shadow-sm transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </button>
                    </div>
                </div>
                <div class="relative group">
                    <div id="slider-novedades" class="flex overflow-x-auto snap-x snap-mandatory gap-6 pb-2 -mx-4 px-4 scrollbar-hide scroll-smooth">
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $productos->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="snap-start flex-shrink-0 w-64 md:w-72">
                                <div class="h-full border border-gray-200 rounded-lg bg-white shadow-sm hover:shadow-md transition-shadow p-4 relative flex flex-col">
                                    <span class="absolute top-2 left-2 bg-red-100 text-red-600 text-[10px] font-bold px-2 py-0.5 rounded">NUEVO</span>
                                    
                                    <div class="h-40 flex items-center justify-center bg-gray-50 rounded-lg mb-4">
                                        <?php
                                            $foto = $prod->imagenes; 
                                            if(is_array($foto)) { $foto = $foto[0]; } 
                                        ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prod->imagenes || $prod->imagen_ruta): ?>
                                            <img src="<?php echo e(asset('storage/'. ($foto ?? $prod->imagen_ruta))); ?>" class="h-full object-contain p-2">
                                        <?php else: ?>
                                            <span class="text-4xl">📦</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    
                                    <h4 class="font-bold text-gray-900 text-sm line-clamp-2 mb-2 h-10"><?php echo e($prod->name ?? $prod->nombre); ?></h4>
                                    
                                    <div class="mt-auto pt-2">
                                         <button wire:click="agregarAlCotizador(<?php echo e($prod->id); ?>)" class="w-full text-xs bg-purple-50 text-purple-700 font-bold py-2 rounded hover:bg-purple-100 transition flex items-center justify-center gap-1">
                                            <span>Cotizar</span>
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                         </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="snap-start flex-shrink-0 w-48 flex items-center justify-center">
                            <button wire:click="limpiarFiltros" class="group flex flex-col items-center gap-2 text-gray-500 hover:text-purple-600 transition">
                                <div class="w-12 h-12 rounded-full bg-gray-100 group-hover:bg-purple-100 flex items-center justify-center transition">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </div>
                                <span class="font-bold text-sm">Ver todo el catálogo</span>
                            </button>
                        </div>

                    </div>
                    <div class="absolute inset-y-0 right-0 w-12 bg-gradient-to-l from-gray-50 to-transparent pointer-events-none md:hidden"></div>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($busqueda): ?>
                        Resultados para: "<?php echo e($busqueda); ?>"
                    <?php elseif($categoria_seleccionada): ?>
                        <?php echo e($categorias->find($categoria_seleccionada)->nombre); ?>

                    <?php else: ?>
                        Catálogo General
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Mostrando <?php echo e($productos->count()); ?> productos disponibles
                </p>
            </div>

            <div class="flex items-center gap-3">
                <button class="lg:hidden flex items-center gap-2 bg-white border border-gray-300 px-4 py-2 rounded-lg text-sm font-bold text-gray-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Filtros
                </button>
                <select wire:model.live="orden" class="bg-white border-gray-300 text-gray-700 text-sm rounded-lg focus:ring-purple-500 focus:border-purple-500 cursor-pointer">
                    <option value="mas_nuevos">✨ Lo más nuevo</option>
                    <option value="nombre_asc">A-Z Alfabético</option>
                    <option value="nombre_desc">Z-A Alfabético</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 items-start">
            <aside class="hidden lg:block w-64 flex-shrink-0 space-y-8 sticky top-24">
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        Categorías
                    </h3>
                    <ul class="space-y-2 max-h-96 overflow-y-auto pr-2 custom-scrollbar">
                        <li>
                            <button wire:click="filtrarCategoria('')" class="w-full text-left text-sm hover:text-purple-600 transition flex justify-between items-center group <?php echo e(!$categoria_seleccionada ? 'font-bold text-purple-700' : 'text-gray-600'); ?>">
                                <span>Todas</span>
                            </button>
                        </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <button wire:click="filtrarCategoria(<?php echo e($cat->id); ?>)" class="w-full text-left text-sm hover:text-purple-600 transition flex justify-between items-center group <?php echo e($categoria_seleccionada == $cat->id ? 'font-bold text-purple-700' : 'text-gray-600'); ?>">
                                    <span><?php echo e($cat->nombre); ?></span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categoria_seleccionada == $cat->id): ?>
                                        <span class="bg-purple-100 text-purple-600 text-xs px-2 py-0.5 rounded-full">●</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </button>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </div>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categoria_seleccionada || $busqueda): ?>
                    <button wire:click="limpiarFiltros" class="w-full bg-gray-100 text-gray-600 hover:bg-gray-200 font-bold py-2 px-4 rounded-lg text-sm transition flex items-center justify-center gap-2">
                        Limpiar Filtros
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </aside>

            <div class="flex-1 w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php if (isset($component)) { $__componentOriginal82cd8216e006268dd823d3eda363f628 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal82cd8216e006268dd823d3eda363f628 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.card','data' => ['producto' => $prod,'enCarrito' => $carrito[$prod->id] ?? 0]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['producto' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($prod),'enCarrito' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($carrito[$prod->id] ?? 0)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal82cd8216e006268dd823d3eda363f628)): ?>
<?php $attributes = $__attributesOriginal82cd8216e006268dd823d3eda363f628; ?>
<?php unset($__attributesOriginal82cd8216e006268dd823d3eda363f628); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal82cd8216e006268dd823d3eda363f628)): ?>
<?php $component = $__componentOriginal82cd8216e006268dd823d3eda363f628; ?>
<?php unset($__componentOriginal82cd8216e006268dd823d3eda363f628); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-span-full py-20 text-center bg-white rounded-2xl shadow-sm border border-dashed border-gray-300">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Sin resultados</h3>
                            <button wire:click="limpiarFiltros" class="mt-4 text-purple-600 font-bold hover:underline">Ver todos los productos</button>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mt-10">
                    <?php echo e($productos->links()); ?>

                </div>
            </div>

        </div> 
    </main>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($carrito) > 0): ?>
        <div 
            x-data
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-y-full"
            x-transition:enter-end="translate-y-0"
            class="fixed bottom-0 left-0 right-0 bg-white border-t-4 border-purple-600 shadow-[0_-5px_20px_rgba(0,0,0,0.1)] z-50 p-4 md:px-8"
        >
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                
                <div class="flex items-center gap-4">
                    <div class="bg-purple-100 text-purple-700 font-bold p-3 rounded-full relative">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full animate-bounce">
                            <?php echo e(count($carrito)); ?>

                        </span>
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm text-gray-500">Solicitud en proceso</p>
                        <p class="font-bold text-gray-900 text-lg"><?php echo e(count($carrito)); ?> Productos seleccionados</p>
                    </div>
                </div>

                <a href="/cotizacion/finalizar" class="bg-purple-600 text-white font-bold py-3 px-8 rounded-full hover:bg-purple-700 transition shadow-lg hover:shadow-purple-500/30 flex items-center gap-2 text-sm md:text-base">
                    <span>Finalizar Solicitud</span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
        <div class="h-24"></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH C:\laragon\www\laravel\Sistema_Cotizaciones\resources\views/livewire/catalogo-publico.blade.php ENDPATH**/ ?>