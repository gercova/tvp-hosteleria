<?php $__env->startSection('title', isset($producto) ? 'Editar producto' : 'Nuevo producto'); ?>
<?php $__env->startSection('header', isset($producto) ? 'Editar producto' : 'Nuevo producto'); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(isset($producto) ? route('productos.update',$producto) : route('productos.store')); ?>"
      enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <?php echo csrf_field(); ?>
    <?php if(isset($producto)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="card lg:col-span-2">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Datos del producto</h3></div>
        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="label">Categoria *</label>
                <select name="categoria_id" class="input" required>
                    <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if(old('categoria_id', $producto->categoria_id ?? null)==$c->id): echo 'selected'; endif; ?>><?php echo e($c->nombre); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="label">Proveedor</label>
                <select name="proveedor_id" class="input">
                    <option value="">— Ninguno —</option>
                    <?php $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($p->id); ?>" <?php if(old('proveedor_id', $producto->proveedor_id ?? null)==$p->id): echo 'selected'; endif; ?>><?php echo e($p->nombre); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="label">Codigo *</label>
                <input type="text" name="codigo" value="<?php echo e(old('codigo', $producto->codigo ?? 'P'.rand(1000,9999))); ?>" required class="input">
            </div>
            <div>
                <label class="label">Codigo de barras</label>
                <input type="text" name="codigo_barras" value="<?php echo e(old('codigo_barras', $producto->codigo_barras ?? '')); ?>" class="input">
            </div>
            <div class="sm:col-span-2">
                <label class="label">Nombre *</label>
                <input type="text" name="nombre" value="<?php echo e(old('nombre', $producto->nombre ?? '')); ?>" required class="input">
            </div>
            <div class="sm:col-span-2">
                <label class="label">Descripcion</label>
                <textarea name="descripcion" rows="2" class="input"><?php echo e(old('descripcion', $producto->descripcion ?? '')); ?></textarea>
            </div>
            <div>
                <label class="label">Precio venta (sin IVA) *</label>
                <input type="number" step="0.01" name="precio" value="<?php echo e(old('precio', $producto->precio ?? 0)); ?>" required class="input">
            </div>
            <div>
                <label class="label">Precio compra</label>
                <input type="number" step="0.01" name="precio_compra" value="<?php echo e(old('precio_compra', $producto->precio_compra ?? 0)); ?>" class="input">
            </div>
            <div>
                <label class="label">IVA (%) *</label>
                <select name="iva" class="input">
                    <?php $__currentLoopData = [21, 10, 4, 0]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $iva): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($iva); ?>" <?php if(old('iva', $producto->iva ?? 10) == $iva): echo 'selected'; endif; ?>><?php echo e($iva); ?>%</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="label">Unidad medida</label>
                <input type="text" name="unidad_medida" value="<?php echo e(old('unidad_medida', $producto->unidad_medida ?? 'ud')); ?>" class="input">
            </div>
        </div>
    </div>

    <div class="space-y-6">

        <div class="card">
            <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Imagen</h3></div>
            <div class="p-5 text-center">
                <?php if(isset($producto) && $producto->imagen): ?>
                    <img src="<?php echo e(asset('storage/'.$producto->imagen)); ?>" class="mx-auto h-32 rounded-xl object-cover mb-3">
                <?php else: ?>
                    <div class="mx-auto h-32 w-32 rounded-xl bg-slate-100 flex items-center justify-center text-4xl mb-3">🍽️</div>
                <?php endif; ?>
                <input type="file" name="imagen" accept="image/*" class="text-sm w-full">
            </div>
        </div>

        <div class="card">
            <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Stock</h3></div>
            <div class="p-5 space-y-3">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="controla_stock" value="1" <?php if(old('controla_stock', $producto->controla_stock ?? false)): echo 'checked'; endif; ?> class="rounded text-brand-600">
                    <span class="text-sm">Controlar stock</span>
                </label>
                <div>
                    <label class="label text-xs">Stock actual</label>
                    <input type="number" step="0.01" name="stock" value="<?php echo e(old('stock', $producto->stock ?? 0)); ?>" class="input">
                </div>
                <div>
                    <label class="label text-xs">Stock minimo</label>
                    <input type="number" step="0.01" name="stock_minimo" value="<?php echo e(old('stock_minimo', $producto->stock_minimo ?? 0)); ?>" class="input">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Opciones</h3></div>
            <div class="p-5 space-y-3">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="enviar_cocina" value="1" <?php if(old('enviar_cocina', $producto->enviar_cocina ?? true)): echo 'checked'; endif; ?> class="rounded text-brand-600">
                    <span class="text-sm">Enviar a cocina</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="disponible" value="1" <?php if(old('disponible', $producto->disponible ?? true)): echo 'checked'; endif; ?> class="rounded text-brand-600">
                    <span class="text-sm">Disponible para venta</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="destacado" value="1" <?php if(old('destacado', $producto->destacado ?? false)): echo 'checked'; endif; ?> class="rounded text-brand-600">
                    <span class="text-sm">Producto destacado</span>
                </label>
            </div>
        </div>
    </div>

    <div class="lg:col-span-3 flex justify-end gap-2">
        <a href="<?php echo e(route('productos.index')); ?>" class="btn-secondary">Cancelar</a>
        <button class="btn-primary"><?php echo e(isset($producto) ? 'Guardar cambios' : 'Crear producto'); ?></button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PROYECTOS WEB\tpv_hosteleria\resources\views/productos/form.blade.php ENDPATH**/ ?>