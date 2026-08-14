<aside x-show="sidebarOpen" x-transition.opacity
       class="w-64 bg-gradient-to-b from-brand-950 via-brand-900 to-brand-800 text-white flex flex-col flex-shrink-0">

    <div class="px-5 py-5 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-white/15 backdrop-blur flex items-center justify-center text-2xl">
                🍽️
            </div>
            <div>
                <div class="font-bold leading-tight text-white">TPV Hosteleria</div>
                <div class="text-[11px] text-brand-200"><?php echo e($empresa->nombre ?? 'Sistema POS'); ?></div>
            </div>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">

        <div class="px-3 pt-2 pb-1 text-[10px] uppercase tracking-wider text-brand-200/80 font-semibold">Operativa</div>

        <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/></svg>
            <span>Dashboard</span>
        </a>

        <a href="<?php echo e(route('mesas.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('mesas.*') || request()->routeIs('comandas.*') ? 'active' : ''); ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            <span>Mesas y Sala</span>
        </a>

        <a href="<?php echo e(route('cocina')); ?>" class="sidebar-link <?php echo e(request()->routeIs('cocina') ? 'active' : ''); ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l8 4v6c0 5-3.5 8-8 8s-8-3-8-8V7l8-4z"/></svg>
            <span>Cocina</span>
        </a>

        <a href="<?php echo e(route('caja.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('caja.*') ? 'active' : ''); ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 10v8a2 2 0 002 2h14a2 2 0 002-2v-8M3 10V6a2 2 0 012-2h14a2 2 0 012 2v4"/></svg>
            <span>Caja</span>
        </a>

        <div class="px-3 pt-4 pb-1 text-[10px] uppercase tracking-wider text-brand-200/80 font-semibold">Catalogo</div>

        <a href="<?php echo e(route('productos.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('productos.*') ? 'active' : ''); ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <span>Productos</span>
        </a>

        <a href="<?php echo e(route('categorias.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('categorias.*') ? 'active' : ''); ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5l9 9-9 9-9-9V3a4 4 0 014-4z"/></svg>
            <span>Categorias</span>
        </a>

        <div class="px-3 pt-4 pb-1 text-[10px] uppercase tracking-wider text-brand-200/80 font-semibold">Analitica</div>

        <a href="<?php echo e(route('informes.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('informes.*') ? 'active' : ''); ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 15l4-4 4 4 5-5"/></svg>
            <span>Informes</span>
        </a>

        <?php if(in_array(auth()->user()->rol ?? '', ['admin','gerente'])): ?>
            <div class="px-3 pt-4 pb-1 text-[10px] uppercase tracking-wider text-brand-200/80 font-semibold">Administracion</div>

            <a href="<?php echo e(route('salones.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('salones.*') ? 'active' : ''); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h12a1 1 0 001-1V10"/></svg>
                <span>Salones</span>
            </a>

            <a href="<?php echo e(route('usuarios.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('usuarios.*') ? 'active' : ''); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-3a4 4 0 100-8 4 4 0 000 8z"/></svg>
                <span>Usuarios</span>
            </a>

            <a href="<?php echo e(route('configuracion.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('configuracion.*') ? 'active' : ''); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317a1 1 0 011.35 0l.66.66a1 1 0 00.926.27l.91-.16a1 1 0 011.12.624l.27.84a1 1 0 00.674.674l.84.27a1 1 0 01.624 1.12l-.16.91a1 1 0 00.27.926l.66.66a1 1 0 010 1.35l-.66.66a1 1 0 00-.27.926l.16.91a1 1 0 01-.624 1.12l-.84.27a1 1 0 00-.674.674l-.27.84a1 1 0 01-1.12.624l-.91-.16a1 1 0 00-.926.27l-.66.66a1 1 0 01-1.35 0l-.66-.66a1 1 0 00-.926-.27l-.91.16a1 1 0 01-1.12-.624l-.27-.84a1 1 0 00-.674-.674l-.84-.27a1 1 0 01-.624-1.12l.16-.91a1 1 0 00-.27-.926l-.66-.66a1 1 0 010-1.35l.66-.66a1 1 0 00.27-.926l-.16-.91a1 1 0 01.624-1.12l.84-.27a1 1 0 00.674-.674l.27-.84a1 1 0 011.12-.624l.91.16a1 1 0 00.926-.27l.66-.66z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Configuracion</span>
            </a>

            <a href="<?php echo e(route('backup.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('backup.*') ? 'active' : ''); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7c0-2-1-3-3-3H7C5 4 4 5 4 7z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12v5m0 0l-2-2m2 2l2-2M4 9h16"/></svg>
                <span>Backup &amp; Reset</span>
            </a>
        <?php endif; ?>
    </nav>

    <div class="px-4 py-3 border-t border-white/10 text-[11px] text-brand-200/70">
        <div class="flex items-center justify-between">
            <span>v1.0 · <?php echo e(now()->format('d/m/Y')); ?></span>
            <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300">en linea</span>
        </div>
    </div>
</aside>
<?php /**PATH D:\PROYECTOS WEB\tpv_hosteleria\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>