<!DOCTYPE html>
<html>
<head>
    <title>Reporte Gerencial</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #8b098b; }
        .header p { margin: 5px 0; font-size: 14px; color: #666; }

        .section-title { font-size: 18px; font-weight: bold; margin-top: 25px; margin-bottom: 10px; color: #1e293b; border-left: 5px solid #8b098b; padding-left: 10px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; }
        th { background-color: #f8fafc; color: #334155; font-weight: bold; }
        tr:nth-child(even) { background-color: #f1f5f9; }
        
        .kpi-container { display: table; width: 100%; margin-bottom: 20px; }
        .kpi-box { display: table-cell; width: 33%; text-align: center; padding: 15px; background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px; }
        .kpi-value { font-size: 24px; font-weight: bold; color: #8b098b; }
        .kpi-label { font-size: 12px; color: #334155; text-transform: uppercase; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Reporte Gerencial de Operaciones</h1>
        <p>Sistema de Cotizaciones - Fecha de Emisión: <?php echo e(date('d/m/Y H:i')); ?></p>
    </div>

    <div class="kpi-container">
        <div class="kpi-box">
            <div class="kpi-value">S/ <?php echo e(number_format($ventasTotales, 2)); ?></div>
            <div class="kpi-label">Ventas Totales</div>
        </div>
        <div class="kpi-box" style="width: 2%;"></div> <div class="kpi-box">
            <div class="kpi-value">S/ <?php echo e(number_format($gananciaNeta, 2)); ?></div>
            <div class="kpi-label">Ganancia Neta</div>
        </div>
        <div class="kpi-box" style="width: 2%;"></div> <div class="kpi-box">
            <div class="kpi-value"><?php echo e($totalPedidos); ?></div>
            <div class="kpi-label">Pedidos Totales</div>
        </div>
    </div>

    <div class="section-title">🏆 Top Proveedores</div>
    <table>
        <thead>
            <tr>
                <th>Proveedor</th>
                <th style="text-align: right;">Total Vendido</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $topProveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($prov->razon_social); ?></td>
                <td style="text-align: right;">S/ <?php echo e(number_format($prov->total_vendido, 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <div class="section-title">📈 Historial de Ventas (Últimos Meses)</div>
    <table>
        <thead>
            <tr>
                <th>Mes</th>
                <th style="text-align: right;">Facturación</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $ventasMensuales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $venta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($venta->mes); ?></td>
                <td style="text-align: right;">S/ <?php echo e(number_format($venta->total, 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <div class="section-title">📦 Distribución por Categorías</div>
    <table>
        <thead>
            <tr>
                <th>Categoría</th>
                <th>Cantidad de Pedidos</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e(ucfirst($cat->categoria_requerida)); ?></td>
                <td><?php echo e($cat->total); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

</body>
</html><?php /**PATH C:\laragon\www\laravel\Sistema_Cotizaciones\resources\views/report/gerencial.blade.php ENDPATH**/ ?>