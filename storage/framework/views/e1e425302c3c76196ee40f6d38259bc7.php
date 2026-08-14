<?php $__env->startSection('title','Dashboard'); ?>
<?php $__env->startSection('header','Resumen del dia'); ?>
<?php $__env->startSection('subheader', now()->isoFormat('dddd, D [de] MMMM [de] YYYY')); ?>

<?php $__env->startSection('content'); ?>

<?php
    $deltaUp   = $deltaVentasPct >= 0;
    $deltaTUp  = $deltaTicketPct >= 0;
?>


<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">

    
    <div class="relative overflow-hidden rounded-2xl shadow-lg p-5 text-white"
         style="background: linear-gradient(135deg, #3582ff 0%, #1e62f5 50%, #1740b4 100%);">
        <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full" style="background: rgba(255,255,255,0.10);"></div>
        <div class="absolute -right-6 top-12 w-28 h-28 rounded-full" style="background: rgba(255,255,255,0.06);"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] uppercase tracking-wider font-bold" style="text-shadow:0 1px 2px rgba(0,0,0,0.15);">Ventas hoy</span>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: rgba(255,255,255,0.22); backdrop-filter: blur(4px);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold tracking-tight" style="text-shadow:0 1px 3px rgba(0,0,0,0.15);"><?php echo e($empresa->formatearImporte($totalVentasHoy)); ?></div>
            <div class="flex items-center justify-between mt-3 text-xs">
                <span class="font-semibold"><?php echo e($numComandasHoy); ?> comandas</span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-bold"
                      style="background: rgba(255,255,255,0.25);">
                    <?php echo $deltaUp ? '&#9650;' : '&#9660;'; ?> <?php echo e(abs($deltaVentasPct)); ?>%
                    <span class="opacity-90 ml-0.5">vs ayer</span>
                </span>
            </div>
        </div>
    </div>

    
    <div class="relative overflow-hidden rounded-2xl shadow-lg p-5 text-white"
         style="background: linear-gradient(135deg, #34d399 0%, #10b981 50%, #047857 100%);">
        <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full" style="background: rgba(255,255,255,0.10);"></div>
        <div class="absolute -right-6 top-12 w-28 h-28 rounded-full" style="background: rgba(255,255,255,0.06);"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] uppercase tracking-wider font-bold" style="text-shadow:0 1px 2px rgba(0,0,0,0.15);">Ticket medio</span>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: rgba(255,255,255,0.22); backdrop-filter: blur(4px);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold tracking-tight" style="text-shadow:0 1px 3px rgba(0,0,0,0.15);"><?php echo e($empresa->formatearImporte($ticketMedio)); ?></div>
            <div class="flex items-center justify-between mt-3 text-xs">
                <span class="font-semibold">Promedio diario</span>
                <?php if($ticketMedio > 0): ?>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-bold"
                          style="background: rgba(255,255,255,0.25);">
                        <?php echo $deltaTUp ? '&#9650;' : '&#9660;'; ?> <?php echo e(abs($deltaTicketPct)); ?>%
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="relative overflow-hidden rounded-2xl shadow-lg p-5 text-white"
         style="background: linear-gradient(135deg, #fb7185 0%, #f43f5e 50%, #be123c 100%);">
        <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full" style="background: rgba(255,255,255,0.10);"></div>
        <div class="absolute -right-6 top-12 w-28 h-28 rounded-full" style="background: rgba(255,255,255,0.06);"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] uppercase tracking-wider font-bold" style="text-shadow:0 1px 2px rgba(0,0,0,0.15);">Ocupacion</span>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: rgba(255,255,255,0.22); backdrop-filter: blur(4px);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2H7a2 2 0 00-2 2v2"/></svg>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <div class="text-3xl font-extrabold tracking-tight" style="text-shadow:0 1px 3px rgba(0,0,0,0.15);"><?php echo e($mesasOcupadas); ?></div>
                <div class="text-sm font-medium opacity-95">/ <?php echo e($mesasTotal); ?> mesas</div>
            </div>
            <div class="mt-3 h-2 rounded-full overflow-hidden" style="background: rgba(255,255,255,0.28);">
                <div class="h-full bg-white rounded-full transition-all" style="width: <?php echo e($ocupacionPct); ?>%"></div>
            </div>
            <div class="flex items-center justify-between mt-2 text-[11px]">
                <span class="font-bold"><?php echo e($ocupacionPct); ?>% ocupacion</span>
                <div class="flex items-center gap-2 font-semibold">
                    <span title="Libres"><span class="inline-block w-2 h-2 rounded-full" style="background:#86efac;"></span> <?php echo e($mesasLibres); ?></span>
                    <span title="Reservadas"><span class="inline-block w-2 h-2 rounded-full" style="background:#fcd34d;"></span> <?php echo e($mesasReservadas); ?></span>
                    <span title="Cuenta"><span class="inline-block w-2 h-2 rounded-full" style="background:#93c5fd;"></span> <?php echo e($mesasCuenta); ?></span>
                </div>
            </div>
        </div>
    </div>

    
    <div class="relative overflow-hidden rounded-2xl shadow-lg p-5 text-white"
         style="background: <?php echo e($cajaActiva
            ? 'linear-gradient(135deg, #fbbf24 0%, #f97316 50%, #c2410c 100%)'
            : 'linear-gradient(135deg, #94a3b8 0%, #64748b 50%, #334155 100%)'); ?>;">
        <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full" style="background: rgba(255,255,255,0.10);"></div>
        <div class="absolute -right-6 top-12 w-28 h-28 rounded-full" style="background: rgba(255,255,255,0.06);"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] uppercase tracking-wider font-bold" style="text-shadow:0 1px 2px rgba(0,0,0,0.15);">Caja</span>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: rgba(255,255,255,0.22); backdrop-filter: blur(4px);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 10h18M3 10v8a2 2 0 002 2h14a2 2 0 002-2v-8M3 10V6a2 2 0 012-2h14a2 2 0 012 2v4"/></svg>
                </div>
            </div>
            <?php if($cajaActiva): ?>
                <div class="flex items-center gap-2 mb-1">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" style="background:#86efac;"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5" style="background:#86efac;"></span>
                    </span>
                    <div class="text-base font-bold">Abierta</div>
                </div>
                <div class="text-2xl font-extrabold" style="text-shadow:0 1px 3px rgba(0,0,0,0.15);"><?php echo e($empresa->formatearImporte($totalCajaActiva)); ?></div>
                <div class="text-xs font-semibold opacity-95 mt-1">Desde <?php echo e($cajaActiva->apertura->format('H:i')); ?> · <?php echo e(\Illuminate\Support\Str::limit($cajaActiva->user->name, 16)); ?></div>
            <?php else: ?>
                <div class="text-xl font-bold">Cerrada</div>
                <a href="<?php echo e(route('caja.index')); ?>" class="inline-flex items-center gap-1 mt-2 px-3 py-1.5 rounded-lg text-xs font-bold hover:opacity-90"
                   style="background: rgba(255,255,255,0.28); backdrop-filter: blur(4px);">
                    Abrir caja
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">

    <div class="lg:col-span-2 grid grid-cols-1 xl:grid-cols-2 gap-4">
        
        <div class="card overflow-hidden flex flex-col">
            <div class="flex items-start justify-between p-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
                <div>
                    <h3 class="font-bold text-slate-900">Evolucion de ventas</h3>
                    <p class="text-xs text-slate-600 font-medium">Ultimos 7 dias</p>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-extrabold text-slate-900"><?php echo e($empresa->formatearImporte($totalSemana)); ?></div>
                    <div class="text-xs text-slate-600 font-semibold">Total semana</div>
                </div>
            </div>
            <div class="p-5 flex-1 flex items-center">
                <div class="w-full" style="height:240px"><canvas id="chartVentas7"></canvas></div>
            </div>
        </div>

        
        <div class="card overflow-hidden flex flex-col">
            <div class="flex items-start justify-between p-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
                <div>
                    <h3 class="font-bold text-slate-900">Ventas por categoria</h3>
                    <p class="text-xs text-slate-600 font-medium">Ultimos 7 dias</p>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-extrabold text-slate-900"><?php echo e($ventasCategoria->count()); ?></div>
                    <div class="text-xs text-slate-600 font-semibold">Categorias</div>
                </div>
            </div>
            <div class="p-5 flex-1 flex items-center">
                <?php if($ventasCategoria->count() > 0): ?>
                    <div class="w-full" style="height:240px"><canvas id="chartCategorias"></canvas></div>
                <?php else: ?>
                    <div class="w-full py-10 text-center text-sm text-slate-500 font-medium">Sin ventas en el periodo</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
            <div>
                <h3 class="font-bold text-slate-900">Comandas activas</h3>
                <p class="text-xs text-slate-600 font-medium">En tiempo real</p>
            </div>
            <span class="inline-flex items-center justify-center min-w-[28px] h-7 px-2 rounded-full bg-brand-600 text-white text-xs font-bold"><?php echo e($comandasActivasTotal); ?></span>
        </div>
        <div class="divide-y divide-slate-100 max-h-[320px] overflow-y-auto">
            <?php
                $colEstado = [
                    'abierta'   => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'label' => 'Abierta'],
                    'enviada'   => ['bg' => 'bg-blue-100',  'text' => 'text-blue-700',  'label' => 'En cocina'],
                    'preparando'=> ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'label' => 'Preparando'],
                    'lista'     => ['bg' => 'bg-emerald-100','text'=> 'text-emerald-700','label' => 'Lista'],
                    'servida'   => ['bg' => 'bg-violet-100','text' => 'text-violet-700','label' => 'Servida'],
                ];
            ?>
            <?php $__empty_1 = true; $__currentLoopData = $comandasActivas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $e = $colEstado[$c->estado] ?? $colEstado['abierta']; ?>
                <a href="<?php echo e(route('comandas.show', $c)); ?>" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition">
                    <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white font-bold text-sm">
                        <?php echo e($c->mesa ? $c->mesa->numero : '#'); ?>

                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-slate-900 truncate"><?php echo e($c->mesa ? $c->mesa->salon->nombre . ' · Mesa ' . $c->mesa->numero : ucfirst($c->tipo)); ?></div>
                        <div class="text-xs text-slate-600 font-medium"><?php echo e($c->apertura->diffForHumans(null, ['short' => true])); ?> · <?php echo e(\Illuminate\Support\Str::limit($c->user->name, 12)); ?></div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-slate-900"><?php echo e($empresa->formatearImporte($c->total)); ?></div>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full <?php echo e($e['bg']); ?> <?php echo e($e['text']); ?> font-semibold"><?php echo e($e['label']); ?></span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-12 text-center">
                    <div class="text-4xl mb-2">🎉</div>
                    <div class="text-sm text-slate-500">Sin comandas activas</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">

    
    <div class="card overflow-hidden">
        <div class="p-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
            <h3 class="font-bold text-slate-900">Top productos hoy</h3>
            <p class="text-xs text-slate-600 font-medium">Por ingresos</p>
        </div>
        <div class="p-5 space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $topProductos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $ancho = $maxTop > 0 ? round(($p->total_eur / $maxTop) * 100) : 0; ?>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="flex-shrink-0 inline-flex items-center justify-center w-6 h-6 rounded-lg
                                <?php echo e($i===0 ? 'bg-amber-100 text-amber-700' : ($i===1 ? 'bg-slate-200 text-slate-700' : ($i===2 ? 'bg-orange-100 text-orange-700' : 'bg-slate-100 text-slate-500'))); ?>

                                text-xs font-bold"><?php echo e($i+1); ?></span>
                            <span class="text-sm font-medium text-slate-800 truncate"><?php echo e($p->producto_nombre); ?></span>
                        </div>
                        <span class="text-sm font-bold text-emerald-600 ml-2"><?php echo e($empresa->formatearImporte($p->total_eur)); ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-600 rounded-full transition-all shadow-inner" style="width: <?php echo e($ancho); ?>%"></div>
                        </div>
                        <span class="text-[10px] text-slate-600 font-semibold whitespace-nowrap"><?php echo e((int) $p->total_uds); ?> uds</span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="py-10 text-center text-sm text-slate-500 font-medium">Sin ventas hoy</div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="card overflow-hidden">
        <div class="p-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
            <h3 class="font-bold text-slate-900">Metodos de pago</h3>
            <p class="text-xs text-slate-600 font-medium">Distribucion hoy</p>
        </div>
        <div class="p-5">
            <?php if($porMetodo->count() > 0): ?>
                <div class="flex items-center justify-center mb-3">
                    <canvas id="chartMetodos" width="180" height="180"></canvas>
                </div>
                <div class="space-y-2">
                    <?php
                        $coloresMetodo = [
                            'efectivo' => '#10b981',
                            'tarjeta' => '#3582ff',
                            'bizum' => '#8b5cf6',
                            'mixto' => '#f97e07',
                            'transferencia' => '#06b6d4',
                            'otro' => '#94a3b8',
                        ];
                        $totalMetodos = $porMetodo->sum('total');
                    ?>
                    <?php $__currentLoopData = $porMetodo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $pct = $totalMetodos > 0 ? round(($m->total / $totalMetodos) * 100) : 0; ?>
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full" style="background:<?php echo e($coloresMetodo[$m->metodo_pago] ?? '#94a3b8'); ?>"></span>
                                <span class="capitalize text-slate-700"><?php echo e($m->metodo_pago ?? 'otro'); ?></span>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-slate-900"><?php echo e($empresa->formatearImporte($m->total)); ?></div>
                                <div class="text-[10px] text-slate-500"><?php echo e($pct); ?>% · <?php echo e($m->num); ?> pagos</div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="py-10 text-center text-sm text-slate-500 font-medium">Sin pagos hoy</div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="card overflow-hidden">
        <div class="p-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
            <h3 class="font-bold text-slate-900">Top camareros</h3>
            <p class="text-xs text-slate-600 font-medium">Ventas hoy</p>
        </div>
        <div class="divide-y divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $topCamareros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center gap-3 px-5 py-3">
                    <div class="relative flex-shrink-0">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br
                            <?php echo e($i===0 ? 'from-amber-400 to-amber-600' : ($i===1 ? 'from-slate-400 to-slate-600' : ($i===2 ? 'from-orange-400 to-orange-600' : 'from-brand-400 to-brand-600'))); ?>

                            flex items-center justify-center text-white text-sm font-bold">
                            <?php echo e(strtoupper(substr($c->name, 0, 2))); ?>

                        </div>
                        <?php if($i < 3): ?>
                            <span class="absolute -top-1 -right-1 inline-flex items-center justify-center w-5 h-5 rounded-full bg-white border border-slate-200 text-xs">
                                <?php echo e(['🥇','🥈','🥉'][$i]); ?>

                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-slate-900 truncate"><?php echo e($c->name); ?></div>
                        <div class="text-xs text-slate-600 font-medium"><?php echo e($c->num); ?> comandas</div>
                    </div>
                    <div class="text-sm font-bold text-emerald-600"><?php echo e($empresa->formatearImporte($c->total)); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-10 text-center text-sm text-slate-500 font-medium">Sin datos hoy</div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

    <div class="card overflow-hidden lg:col-span-2">
        <div class="flex items-center justify-between p-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
            <div>
                <h3 class="font-bold text-slate-900">Ventas por hora</h3>
                <p class="text-xs text-slate-600 font-medium">Distribucion del dia actual</p>
            </div>
            <div class="hidden sm:flex items-center gap-4 text-[11px] text-slate-500">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-gradient-to-b from-accent-400 to-accent-600"></span>Importe</span>
            </div>
        </div>
        <div class="p-5">
            <canvas id="chartVentasHora" height="110"></canvas>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
            <div>
                <h3 class="font-bold text-slate-900">Stock bajo</h3>
                <p class="text-xs text-slate-600 font-medium"><?php echo e($totalStockBajo); ?> productos por reponer</p>
            </div>
            <a href="<?php echo e(route('productos.index')); ?>" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Ver todos →</a>
        </div>
        <div class="divide-y divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $productosStockBajo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $pct = $p->stock_minimo > 0 ? min(100, ($p->stock / $p->stock_minimo) * 100) : 0;
                    if ($pct < 30) { $colTxt = 'text-rose-600';    $colBar = 'bg-rose-500'; }
                    elseif ($pct < 70) { $colTxt = 'text-amber-600'; $colBar = 'bg-amber-500'; }
                    else { $colTxt = 'text-emerald-600'; $colBar = 'bg-emerald-500'; }
                ?>
                <div class="px-5 py-3">
                    <div class="flex items-center justify-between mb-1">
                        <div>
                            <div class="text-sm font-medium text-slate-900"><?php echo e($p->nombre); ?></div>
                            <div class="text-[10px] text-slate-400 font-mono"><?php echo e($p->codigo); ?></div>
                        </div>
                        <span class="text-xs font-bold <?php echo e($colTxt); ?>">
                            <?php echo e(rtrim(rtrim(number_format($p->stock,2,',',''),'0'),',')); ?> / <?php echo e(rtrim(rtrim(number_format($p->stock_minimo,2,',',''),'0'),',')); ?> <?php echo e($p->unidad_medida); ?>

                        </span>
                    </div>
                    <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full <?php echo e($colBar); ?> rounded-full transition-all" style="width: <?php echo e($pct); ?>%"></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-10 text-center">
                    <div class="text-3xl mb-1">✅</div>
                    <div class="text-sm text-slate-500 font-medium">Stock en orden</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<?php if($actividadReciente->count() > 0): ?>
<div class="mt-4">
    <div class="card overflow-hidden">
        <div class="p-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900">Actividad reciente</h3>
                <p class="text-xs text-slate-600 font-medium">Ultimas comandas cobradas hoy</p>
            </div>
            <a href="<?php echo e(route('comandas.index')); ?>" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Ver historico →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="table-tpv">
                <thead>
                    <tr><th>Hora</th><th>N°</th><th>Mesa</th><th>Camarero</th><th>Metodo</th><th class="text-right">Total</th></tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $actividadReciente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="font-mono text-slate-500"><?php echo e($c->cierre?->format('H:i')); ?></td>
                            <td class="font-mono text-xs"><?php echo e($c->numero); ?></td>
                            <td><?php echo e($c->mesa ? 'Mesa '.$c->mesa->numero : ucfirst($c->tipo)); ?></td>
                            <td><?php echo e($c->user->name); ?></td>
                            <td><span class="capitalize"><?php echo e($c->metodo_pago); ?></span></td>
                            <td class="text-right font-bold text-emerald-600"><?php echo e($empresa->formatearImporte($c->total)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const sim = <?php echo json_encode($empresa->simbolo_moneda, 15, 512) ?>;
const pos = <?php echo json_encode($empresa->posicion_simbolo ?? 'despues', 15, 512) ?>;
const formatEur = (v) => {
    const n = Number(v).toFixed(<?php echo e($empresa->num_decimales ?? 2); ?>)
        .replace('.', '<?php echo e($empresa->separador_decimales ?? ","); ?>')
        .replace(/\B(?=(\d{3})+(?!\d))/g, '<?php echo e($empresa->separador_miles ?? "."); ?>');
    return pos === 'antes' ? sim + ' ' + n : n + ' ' + sim;
};

Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.color = '#64748b';

// === Grafico ventas 7 dias ===
const ventas7 = <?php echo json_encode($ventas7DiasFull, 15, 512) ?>;
const ctxV7 = document.getElementById('chartVentas7').getContext('2d');
const gradV7 = ctxV7.createLinearGradient(0, 0, 0, 300);
gradV7.addColorStop(0, 'rgba(30,98,245,0.30)');
gradV7.addColorStop(1, 'rgba(30,98,245,0.00)');

new Chart(ctxV7, {
    type: 'line',
    data: {
        labels: ventas7.map(v => v.dia_label),
        datasets: [{
            label: 'Ventas',
            data: ventas7.map(v => v.total),
            borderColor: '#1e62f5',
            backgroundColor: gradV7,
            fill: true,
            tension: 0.4,
            borderWidth: 3,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#1e62f5',
            pointBorderWidth: 2.5,
            pointRadius: 5,
            pointHoverRadius: 7,
            pointHoverBorderWidth: 3,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { intersect: false, mode: 'index' },
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(15,23,42,0.95)',
                padding: 12, cornerRadius: 8,
                titleFont: { weight: 'bold', size: 12 },
                bodyFont: { size: 13 },
                displayColors: false,
                callbacks: {
                    label: (c) => formatEur(c.parsed.y) + ' · ' + ventas7[c.dataIndex].num + ' comandas',
                }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 }, callback: (v) => formatEur(v) } }
        }
    }
});

// === Grafico ventas por categoria (barra horizontal) ===
<?php if($ventasCategoria->count() > 0): ?>
const cats = <?php echo json_encode($ventasCategoria, 15, 512) ?>;
new Chart(document.getElementById('chartCategorias'), {
    type: 'bar',
    data: {
        labels: cats.map(c => c.categoria),
        datasets: [{
            label: 'Ventas',
            data: cats.map(c => c.total),
            backgroundColor: cats.map(c => c.color || '#1e62f5'),
            borderRadius: 6,
            borderSkipped: false,
            maxBarThickness: 22,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(15,23,42,0.95)',
                padding: 10, cornerRadius: 8,
                displayColors: false,
                callbacks: { label: (c) => formatEur(c.parsed.x) + ' · ' + cats[c.dataIndex].uds + ' uds' }
            }
        },
        scales: {
            x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 }, callback: (v) => formatEur(v) } },
            y: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
<?php endif; ?>

// === Grafico ventas por hora (gradiente) ===
const ventasHora = <?php echo json_encode($ventasHoraFull, 15, 512) ?>;
const ctxVH = document.getElementById('chartVentasHora').getContext('2d');
const gradVH = ctxVH.createLinearGradient(0, 0, 0, 250);
gradVH.addColorStop(0, '#ff9d20');
gradVH.addColorStop(1, '#dd5d02');

new Chart(ctxVH, {
    type: 'bar',
    data: {
        labels: ventasHora.map(v => v.hora + 'h'),
        datasets: [{
            label: 'Ventas',
            data: ventasHora.map(v => v.total),
            backgroundColor: gradVH,
            borderRadius: 6,
            borderSkipped: false,
            maxBarThickness: 22,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(15,23,42,0.95)',
                padding: 10, cornerRadius: 8,
                displayColors: false,
                callbacks: { label: (c) => formatEur(c.parsed.y) + ' · ' + ventasHora[c.dataIndex].num + ' comandas' }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 9 }, maxRotation: 0 } },
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 }, callback: (v) => formatEur(v) } }
        }
    }
});

// === Donut metodos de pago ===
<?php if($porMetodo->count() > 0): ?>
const metodos = <?php echo json_encode($porMetodo, 15, 512) ?>;
const coloresMetodos = <?php echo e(\Illuminate\Support\Js::from([
    'efectivo' => '#10b981',
    'tarjeta' => '#3582ff',
    'bizum' => '#8b5cf6',
    'mixto' => '#f97e07',
    'transferencia' => '#06b6d4',
    'otro' => '#94a3b8',
])); ?>;
new Chart(document.getElementById('chartMetodos'), {
    type: 'doughnut',
    data: {
        labels: metodos.map(m => m.metodo_pago || 'otro'),
        datasets: [{
            data: metodos.map(m => m.total),
            backgroundColor: metodos.map(m => coloresMetodos[m.metodo_pago] || '#94a3b8'),
            borderColor: '#fff',
            borderWidth: 3,
            hoverOffset: 8,
        }]
    },
    options: {
        responsive: false,
        cutout: '68%',
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(15,23,42,0.95)',
                padding: 10, cornerRadius: 8,
                displayColors: true,
                callbacks: { label: (c) => ' ' + c.label + ': ' + formatEur(c.parsed) }
            }
        }
    }
});
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PROYECTOS WEB\tpv_hosteleria\resources\views/dashboard.blade.php ENDPATH**/ ?>