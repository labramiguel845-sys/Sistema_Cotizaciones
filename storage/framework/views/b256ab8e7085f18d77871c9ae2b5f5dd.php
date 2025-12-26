<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo e($title ?? 'Xmayor - Catálogo'); ?></title>
        
        <?php echo \Filament\Support\Facades\FilamentAsset::renderStyles() ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="antialiased bg-gray-50 text-gray-900">
        <?php echo e($slot); ?>


        <?php echo \Filament\Support\Facades\FilamentAsset::renderScripts() ?>
    </body>
</html><?php /**PATH C:\laragon\www\laravel\Sistema_Cotizaciones\resources\views/components/layouts/tienda.blade.php ENDPATH**/ ?>