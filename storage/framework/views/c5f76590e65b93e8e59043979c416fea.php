<?php $__env->startSection('title','Productos'); ?>
<?php $__env->startSection('header','Catalogo de productos'); ?>

<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('productos.create')); ?>" class="btn-primary">+ Nuevo producto</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<form class="card card-body mb-4 grid grid-cols-1 sm:grid-cols-4 gap-3" method="GET">
    <div class="sm:col-span-2">
        <input type="text" name="buscar" value="<?php echo e(request('buscar')); ?>" placeholder="Buscar por nombre, codigo o codigo barras..." class="input">
    </div>
    <div>
        <select name="categoria_id" class="input">
            <option value="">Todas las categorias</option>
            <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($c->id); ?>" <?php if(request('categoria_id')==$c->id): echo 'selected'; endif; ?>><?php echo e($c->nombre); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <button class="btn-secondary">Filtrar</button>
</form>

<div class="card">
    <table class="table-tpv">
        <thead>
            <tr>
                <th>Codigo</th><th>Producto</th><th>Categoria</th><th class="text-right">Precio</th>
                <th>IVA</th><th>Stock</th><th>Estado</th><th></th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-mono text-xs text-slate-500"><?php echo e($p->codigo); ?></td>
                    <td>
                        <div class="flex items-center gap-3">
                            <?php if($p->imagen): ?>
                                <img src="<?php echo e(asset('storage/'.$p->imagen)); ?>" class="w-9 h-9 rounded-lg object-cover">
                            <?php else: ?>
                                <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400">🍽️</div>
                            <?php endif; ?>
                            <div>
                                <div class="font-medium"><?php echo e($p->nombre); ?></div>
                                <?php if($p->destacado): ?><span class="badge-warning text-[10px]">Destacado</span><?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge-info" style="background-color: <?php echo e($p->categoria->color); ?>20; color: <?php echo e($p->categoria->color); ?>"><?php echo e($p->categoria->nombre); ?></span></td>
                    <td class="text-right font-semibold"><?php echo e($empresa->formatearImporte($p->precio)); ?></td>
                    <td><?php echo e(rtrim(rtrim(number_format($p->iva,2,',',''),'0'),',')); ?>%</td>
                    <td>
                        <?php if($p->controla_stock): ?>
                            <span class="<?php if($p->stockBajo()): ?> text-rose-600 font-semibold <?php endif; ?>">
                                <?php echo e(rtrim(rtrim(number_format($p->stock,2,',',''),'0'),',')); ?> <?php echo e($p->unidad_medida); ?>

                            </span>
                        <?php else: ?>
                            <span class="text-slate-400 text-xs">No controla</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($p->disponible): ?><span class="badge-success">Disponible</span>
                        <?php else: ?><span class="badge-gray">Inactivo</span><?php endif; ?>
                    </td>
                    <td class="text-right">
                        <a href="<?php echo e(route('productos.edit', $p)); ?>" class="text-brand-600 hover:underline text-sm">Editar</a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-slate-400 py-12">Sin productos. <a href="<?php echo e(route('productos.create')); ?>" class="text-brand-600 hover:underline">Crear el primero</a></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <?php if($productos->hasPages()): ?>
        <div class="p-4 border-t border-slate-100"><?php echo e($productos->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PROYECTOS WEB\tpv_hosteleria\resources\views/productos/index.blade.php ENDPATH**/ ?>