@extends('layouts.app')
@section('title','Detalle caja')
@section('header','Detalle de caja')
@section('subheader','Apertura: '.$caja->apertura->format('d/m/Y H:i'))

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="card">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Resumen</h3></div>
        <div class="p-5 grid grid-cols-2 gap-4 text-sm">
            <div><div class="text-slate-500">Usuario</div><div class="font-semibold">{{ $caja->user->name }}</div></div>
            <div><div class="text-slate-500">Apertura</div><div class="font-semibold">{{ $caja->apertura->format('d/m/Y H:i') }}</div></div>
            <div><div class="text-slate-500">Cierre</div><div class="font-semibold">{{ $caja->cierre?->format('d/m/Y H:i') ?? '—' }}</div></div>
            <div><div class="text-slate-500">Estado</div><div>@if($caja->estado==='abierta')<span class="badge-success">Abierta</span>@else<span class="badge-gray">Cerrada</span>@endif</div></div>
            <div><div class="text-slate-500">Saldo inicial</div><div class="font-semibold">{{ $empresa->formatearImporte($caja->saldo_inicial) }}</div></div>
            <div><div class="text-slate-500">Saldo final</div><div class="font-semibold">{{ $empresa->formatearImporte($caja->saldo_final) }}</div></div>
            <div><div class="text-slate-500">Efectivo</div><div class="font-semibold text-emerald-600">{{ $empresa->formatearImporte($caja->total_efectivo) }}</div></div>
            <div><div class="text-slate-500">Tarjeta</div><div class="font-semibold text-blue-600">{{ $empresa->formatearImporte($caja->total_tarjeta) }}</div></div>
            <div class="col-span-2"><div class="text-slate-500">Diferencia</div><div class="font-extrabold text-xl @if($caja->diferencia<0) text-rose-600 @elseif($caja->diferencia>0) text-amber-600 @else text-emerald-600 @endif">{{ $empresa->formatearImporte($caja->diferencia) }}</div></div>
        </div>
    </div>

    <div class="card">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Movimientos</h3></div>
        <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto">
            @forelse($caja->movimientos as $m)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div>
                        <div class="font-medium text-sm">{{ $m->concepto }}</div>
                        <div class="text-xs text-slate-500">{{ $m->created_at->format('H:i') }} · {{ ucfirst($m->metodo_pago) }}</div>
                    </div>
                    <div class="font-semibold {{ $m->tipo === 'entrada' ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $m->tipo === 'entrada' ? '+' : '-' }} {{ $empresa->formatearImporte($m->importe) }}
                    </div>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-slate-400 text-sm">Sin movimientos</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
