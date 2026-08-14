<?php $__env->startSection('title','Informes'); ?>
<?php $__env->startSection('header','Informes de ventas'); ?>

<?php $__env->startSection('content'); ?>
<form method="GET" class="card card-body mb-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
    <div><label class="label">Desde</label><input type="date" name="desde" value="<?php echo e($desde); ?>" class="input"></div>
    <div><label class="label">Hasta</label><input type="date" name="hasta" value="<?php echo e($hasta); ?>" class="input"></div>
    <div class="flex items-end"><button class="btn-primary w-full">Aplicar filtro</button></div>
</form>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="card card-body">
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Total ventas</div>
        <div class="text-3xl font-extrabold mt-2 text-emerald-600"><?php echo e($empresa->formatearImporte($totalVentas)); ?></div>
    </div>
    <div class="card card-body">
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Comandas</div>
        <div class="text-3xl font-extrabold mt-2 text-brand-600"><?php echo e($totalComandas); ?></div>
    </div>
    <div class="card card-body">
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Ticket medio</div>
        <div class="text-3xl font-extrabold mt-2 text-accent-600"><?php echo e($empresa->formatearImporte($ticketMedio)); ?></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="card lg:col-span-2">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Evolucion ventas</h3></div>
        <div class="p-5"><canvas id="chart" height="80"></canvas></div>
    </div>
    <div class="card">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Por metodo de pago</h3></div>
        <div class="divide-y divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $porMetodo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="px-5 py-3 flex items-center justify-between">
                    <div>
                        <div class="capitalize font-medium text-sm"><?php echo e($m->metodo_pago ?? '—'); ?></div>
                        <div class="text-xs text-slate-500"><?php echo e($m->num); ?> comandas</div>
                    </div>
                    <div class="font-semibold text-emerald-600"><?php echo e($empresa->formatearImporte($m->total)); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-8 text-center text-slate-400 text-sm">Sin datos</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card">
    <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Top 20 productos</h3></div>
    <table class="table-tpv">
        <thead><tr><th>#</th><th>Producto</th><th>Unidades</th><th class="text-right">Total</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="font-mono text-slate-500">#<?php echo e($i + 1); ?></td>
                    <td class="font-medium"><?php echo e($p->producto_nombre); ?></td>
                    <td><?php echo e(rtrim(rtrim(number_format($p->uds,2,',',''),'0'),',')); ?></td>
                    <td class="text-right font-semibold text-emerald-600"><?php echo e($empresa->formatearImporte($p->total)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($ventas->pluck('dia'), 15, 512) ?>,
        datasets: [{
            label: 'Ventas',
            data: <?php echo json_encode($ventas->pluck('total'), 15, 512) ?>,
            borderColor: '#10b981', backgroundColor:'rgba(16,185,129,.1)', fill:true, tension:.35
        }]
    },
    options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PROYECTOS WEB\tpv_hosteleria\resources\views/informes/index.blade.php ENDPATH**/ ?>