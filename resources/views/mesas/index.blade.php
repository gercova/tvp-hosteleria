@extends('layouts.app')
@section('title','Mesas')
@section('header','Mapa de mesas')
@section('subheader','Estado en tiempo real de los salones')

@section('actions')
    <div x-data="{open:false}" class="relative">
        <button @click="open=!open" class="btn-secondary">+ Nueva mesa</button>
        <div x-show="open" @click.outside="open=false" x-transition
             class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-soft border border-slate-200 p-4 z-50" style="display:none">
            <form method="POST" action="{{ route('mesas.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="label text-xs">Salon</label>
                    <select name="salon_id" class="input">
                        @foreach($salones as $s)
                            <option value="{{ $s->id }}" @selected($salonActual && $s->id===$salonActual->id)>{{ $s->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div><label class="label text-xs">Numero</label><input type="text" name="numero" class="input" required></div>
                    <div><label class="label text-xs">Capacidad</label><input type="number" name="capacidad" value="4" class="input"></div>
                </div>
                <div>
                    <label class="label text-xs">Forma</label>
                    <select name="forma" class="input">
                        <option value="rectangulo">Rectangulo</option>
                        <option value="cuadrado">Cuadrado</option>
                        <option value="circulo">Circulo</option>
                    </select>
                </div>
                <button class="btn-primary w-full">Crear mesa</button>
            </form>
        </div>
    </div>
@endsection

@section('content')

<div class="flex items-center gap-2 mb-4 overflow-x-auto pb-2">
    @foreach($salones as $s)
        <a href="{{ route('mesas.index', ['salon'=>$s->id]) }}"
           class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition
                  {{ $salonActual && $s->id === $salonActual->id ? 'bg-brand-600 text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $s->color }}"></span>
            {{ $s->nombre }}
            <span class="text-xs opacity-75">({{ $s->mesas->count() }})</span>
        </a>
    @endforeach
</div>

@if($salonActual)
    <div class="card">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-slate-900">{{ $salonActual->nombre }}</h3>
                <p class="text-xs text-slate-500">{{ $salonActual->mesas->count() }} mesas</p>
            </div>
            <div class="flex items-center gap-3 text-xs">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Libre</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>Ocupada</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>Reservada</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>Cuenta</span>
            </div>
        </div>

        <div class="p-5 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @forelse($salonActual->mesas as $mesa)
                @php
                    $estados = [
                        'libre' => ['bg' => 'bg-emerald-50 border-emerald-300 text-emerald-700', 'icon' => '✓', 'label'=>'Libre'],
                        'ocupada' => ['bg' => 'bg-rose-50 border-rose-300 text-rose-700', 'icon' => '🍽️', 'label'=>'Ocupada'],
                        'reservada' => ['bg' => 'bg-amber-50 border-amber-300 text-amber-700', 'icon' => '🕒', 'label'=>'Reservada'],
                        'cuenta' => ['bg' => 'bg-blue-50 border-blue-300 text-blue-700', 'icon' => '🧾', 'label'=>'Cuenta'],
                        'fuera_servicio' => ['bg' => 'bg-slate-100 border-slate-300 text-slate-500', 'icon' => '⊘', 'label'=>'Fuera servicio'],
                    ];
                    $e = $estados[$mesa->estado] ?? $estados['libre'];
                @endphp
                <form method="POST" action="{{ route('comandas.abrir', $mesa) }}" class="block">
                    @csrf
                    <button type="submit" class="w-full aspect-square rounded-2xl border-2 {{ $e['bg'] }}
                            shadow-sm hover:shadow-md hover:scale-105 transition-all duration-200 p-3 flex flex-col items-center justify-center
                            {{ $mesa->forma === 'circulo' ? 'rounded-full' : '' }}">
                        <div class="text-3xl mb-1">{{ $e['icon'] }}</div>
                        <div class="text-xl font-extrabold">{{ $mesa->numero }}</div>
                        <div class="text-xs opacity-75">{{ $mesa->nombre ?? '' }}</div>
                        <div class="text-[10px] uppercase tracking-wider mt-1 font-semibold">{{ $e['label'] }}</div>
                        <div class="text-[10px] text-slate-500 mt-0.5">👥 {{ $mesa->capacidad }}</div>
                    </button>
                </form>
            @empty
                <div class="col-span-full py-16 text-center text-slate-400">
                    <div class="text-5xl mb-3">🍽️</div>
                    <div>No hay mesas en este salon</div>
                </div>
            @endforelse
        </div>
    </div>
@else
    <div class="card card-body text-center py-16">
        <div class="text-5xl mb-3">🏛️</div>
        <h3 class="font-semibold text-slate-900 mb-2">No hay salones configurados</h3>
        <a href="{{ route('salones.index') }}" class="btn-primary mx-auto">Crear salon</a>
    </div>
@endif
@endsection
