<div
    <?php echo e($attributes
            ->merge([
                'id' => $getId(),
            ], escape: false)
            ->merge($getExtraAttributes(), escape: false)); ?>

>
    <?php echo e($getChildSchema()); ?>

</div>
<?php /**PATH C:\laragon\www\laravel\Sistema_Cotizaciones\vendor\filament\schemas\resources\views/components/grid.blade.php ENDPATH**/ ?>