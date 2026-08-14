<?php $__env->startSection('title','Cocina'); ?>
<?php $__env->startSection('header','Cocina · Pedidos activos'); ?>
<?php $__env->startSection('subheader','Esta vista se actualiza automaticamente cada 15 segundos'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    <?php $__empty_1 = true; $__currentLoopData = $comandas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card border-2 border-amber-300">
            <div class="px-4 py-3 bg-amber-50 border-b border-amber-200 flex items-center justify-between">
                <div>
                    <div class="font-bold text-lg"><?php echo e($c->mesa ? 'Mesa '.$c->mesa->numero : ucfirst($c->tipo)); ?></div>
                    <div class="text-xs text-slate-600"><?php echo e($c->numero); ?> · hace <?php echo e($c->apertura->diffForHumans(null, ['short'=>true])); ?></div>
                </div>
                <span class="text-3xl">⏱️</span>
            </div>
            <div class="divide-y divide-slate-100">
                <?php $__currentLoopData = $c->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="px-4 py-3 flex items-center gap-3">
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
                            <?php echo e(rtrim(rtrim(number_format($item->cantidad,2,',',''),'0'),',')); ?>

                        </div>
                        <div class="flex-1">
                            <div class="font-medium"><?php echo e($item->producto_nombre); ?></div>
                            <?php if($item->notas): ?><div class="text-xs text-amber-600 mt-0.5">📝 <?php echo e($item->notas); ?></div><?php endif; ?>
                        </div>
                        <form method="POST" action="<?php echo e(route('cocina.listo', $item)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn-success px-3 py-1.5 text-xs">✓ Listo</button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full card card-body text-center py-16">
            <div class="text-6xl mb-3">🍳</div>
            <h3 class="font-semibold text-slate-900">Sin pedidos en cocina</h3>
            <p class="text-sm text-slate-500">Todos los pedidos estan al dia</p>
        </div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>setTimeout(() => location.reload(), 15000);</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PROYECTOS WEB\tpv_hosteleria\resources\views/comandas/cocina.blade.php ENDPATH**/ ?>