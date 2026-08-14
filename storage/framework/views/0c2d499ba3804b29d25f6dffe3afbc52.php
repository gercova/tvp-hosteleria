<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Iniciar sesion · <?php echo e(config('app.name')); ?></title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>
</head>
<body class="h-full">

<div class="min-h-full flex">

    <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-brand-700 via-brand-800 to-brand-950 overflow-hidden">
        <div class="absolute inset-0 opacity-20" style="background-image:radial-gradient(circle at 20% 20%, white 1px, transparent 1px); background-size: 40px 40px;"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-accent-400/20 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 rounded-full bg-brand-400/30 blur-3xl"></div>

        <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur flex items-center justify-center text-3xl">
                    🍽️
                </div>
                <div>
                    <div class="text-xl font-bold">TPV Hosteleria</div>
                    <div class="text-xs text-brand-200">Software POS profesional</div>
                </div>
            </div>

            <div>
                <h2 class="text-5xl font-extrabold leading-tight mb-6">
                    Gestiona tu<br>
                    <span class="text-accent-300">restaurante</span><br>
                    en tiempo real.
                </h2>
                <p class="text-lg text-brand-100 max-w-md leading-relaxed">
                    Comandas, mesas, cocina, caja y stock desde una sola plataforma.
                    Preparado para VeriFactu y TicketBAI.
                </p>

                <div class="mt-8 grid grid-cols-2 gap-4 max-w-md">
                    <?php $__currentLoopData = [
                        ['🍽️', 'Mesas y comandas'],
                        ['👨‍🍳', 'Cocina conectada'],
                        ['🧾', 'Tickets y facturas'],
                        ['📊', 'Informes en vivo'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-2 text-sm text-brand-100">
                            <span class="text-xl"><?php echo e($f[0]); ?></span>
                            <span><?php echo e($f[1]); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="text-xs text-brand-200">
                © <?php echo e(date('Y')); ?> TPV Hosteleria. Todos los derechos reservados.
            </div>
        </div>
    </div>

    <div class="flex-1 flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md" x-data="{ tab: 'email' }">
            <div class="text-center mb-8 lg:hidden">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-600 flex items-center justify-center text-4xl mb-3">🍽️</div>
                <h1 class="text-2xl font-bold text-slate-900">TPV Hosteleria</h1>
            </div>

            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Bienvenido de nuevo</h2>
                <p class="text-slate-500">Accede a tu panel de control</p>
            </div>

            <div class="flex bg-slate-100 rounded-xl p-1 mb-6">
                <button @click="tab='email'" :class="tab==='email' ? 'bg-white text-brand-700 shadow' : 'text-slate-600'"
                        class="flex-1 py-2 text-sm font-medium rounded-lg transition-all">Email y contrasena</button>
                <button @click="tab='pin'" :class="tab==='pin' ? 'bg-white text-brand-700 shadow' : 'text-slate-600'"
                        class="flex-1 py-2 text-sm font-medium rounded-lg transition-all">Acceso por PIN</button>
            </div>

            <?php if($errors->any()): ?>
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form x-show="tab==='email'" method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="label">Correo electronico</label>
                    <input type="email" name="email" value="<?php echo e(old('email','admin@tpv.local')); ?>" required autofocus
                           class="input" placeholder="tu@email.com">
                </div>
                <div>
                    <label class="label">Contrasena</label>
                    <input type="password" name="password" required class="input" placeholder="••••••••">
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded text-brand-600 focus:ring-brand-500">
                        <span class="text-slate-600">Recordarme</span>
                    </label>
                </div>
                <button type="submit" class="btn-primary w-full py-3 text-base font-semibold shadow-lg">
                    Iniciar sesion
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
            </form>

            <form x-show="tab==='pin'" method="POST" action="<?php echo e(route('login.pin')); ?>" class="space-y-4" style="display:none"
                  x-data="{ pin: '' }">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="pin" :value="pin">
                <div>
                    <label class="label">Introduce tu PIN</label>
                    <div class="flex justify-center gap-2 my-4">
                        <template x-for="i in 4">
                            <div class="w-12 h-14 rounded-xl border-2 flex items-center justify-center text-2xl font-bold"
                                 :class="pin.length >= i ? 'border-brand-500 bg-brand-50 text-brand-700' : 'border-slate-300 bg-white text-slate-400'">
                                <span x-text="pin.length >= i ? '•' : ''"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <?php $__currentLoopData = [1,2,3,4,5,6,7,8,9]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" @click="if(pin.length<8) pin+='<?php echo e($n); ?>'"
                                class="py-4 text-xl font-semibold bg-white border border-slate-200 rounded-xl hover:bg-brand-50 hover:border-brand-300"><?php echo e($n); ?></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" @click="pin=''" class="py-4 text-sm font-semibold bg-white border border-slate-200 rounded-xl hover:bg-rose-50 hover:border-rose-300 text-rose-600">C</button>
                    <button type="button" @click="if(pin.length<8) pin+='0'" class="py-4 text-xl font-semibold bg-white border border-slate-200 rounded-xl hover:bg-brand-50">0</button>
                    <button type="button" @click="pin=pin.slice(0,-1)" class="py-4 text-sm font-semibold bg-white border border-slate-200 rounded-xl hover:bg-slate-50">←</button>
                </div>

                <button type="submit" :disabled="pin.length<4" class="btn-primary w-full py-3 text-base font-semibold mt-2 disabled:opacity-50">
                    Acceder con PIN
                </button>
            </form>

            <div class="mt-8 p-4 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900">
                <div class="font-semibold mb-1">🔑 Credenciales demo:</div>
                <div class="grid grid-cols-2 gap-1">
                    <div><strong>admin@tpv.local</strong> / admin123</div><div>PIN: 1234</div>
                    <div><strong>cajero@tpv.local</strong> / cajero123</div><div>PIN: 3333</div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php /**PATH D:\PROYECTOS WEB\tpv_hosteleria\resources\views/auth/login.blade.php ENDPATH**/ ?>