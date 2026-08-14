<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="h-full bg-slate-50">

<div x-data="{ sidebarOpen: true }" class="flex h-screen overflow-hidden">

    @include('partials.sidebar')

    <div class="flex-1 flex flex-col overflow-hidden">

        <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-slate-100 lg:hidden">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h1 class="text-lg font-semibold text-slate-900">@yield('header', 'Dashboard')</h1>
                    @hasSection('subheader')
                        <p class="text-xs text-slate-500">@yield('subheader')</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3">
                @yield('actions')

                <div x-data="{open:false}" class="relative">
                    <button @click="open=!open" class="flex items-center gap-2 px-3 py-1.5 rounded-xl hover:bg-slate-100">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white text-sm font-semibold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="text-left hidden sm:block">
                            <div class="text-sm font-medium text-slate-700">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-slate-500 capitalize">{{ auth()->user()->rol }}</div>
                        </div>
                    </button>
                    <div x-show="open" @click.outside="open=false" x-transition
                         class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-soft border border-slate-200 py-1 z-50" style="display:none">
                        <div class="px-4 py-3 border-b border-slate-100">
                            <div class="text-sm font-semibold">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">Cerrar sesion</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto px-6 py-6 animate-fadein">
            @if(session('ok'))
                <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false, 4000)"
                     class="mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <svg class="w-5 h-5 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                    <div class="flex-1">{{ session('ok') }}</div>
                    <button @click="show=false" class="text-emerald-700">×</button>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <div class="font-semibold mb-1">Por favor, corrige los siguientes errores:</div>
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
