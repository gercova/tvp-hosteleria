@extends('layouts.app')
@section('title','Caja')
@section('header','Caja')
@section('subheader','Apertura, cierre y movimientos')

@section('content')

@if(!$cajaActiva)
    <div class="card card-body bg-gradient-to-br from-amber-50 to-orange-50 border-amber-200 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-amber-900 mb-1">Caja cerrada</h3>
                <p class="text-sm text-amber-800">Para registrar ventas, abre primero la caja del dia.</p>
            </div>
            <form method="POST" action="{{ route('caja.abrir') }}" class="flex items-center gap-2">
                @csrf
                <input type="number" step="0.01" name="saldo_inicial" placeholder="Saldo inicial" required class="input w-32">
                <button class="btn-primary">🔓 Abrir caja</button>
            </form>
        </div>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        <div class="card card-body bg-gradient-to-br from-emerald-600 to-emerald-800 text-white">
            <div class="text-xs uppercase tracking-wider text-emerald-100 font-semibold">Caja activa</div>
            <div class="text-3xl font-extrabold mt-2">{{ $empresa->formatearImporte($cajaActiva->saldo_inicial) }}</div>
            <div class="text-xs text-emerald-100 mt-1">Saldo inicial · {{ $cajaActiva->apertura->format('d/m H:i') }} · {{ $cajaActiva->user->name }}</div>
        </div>

        @php
            $totalEf = $cajaActiva->comandas()->where('estado','cobrada')->sum('pago_efectivo');
            $totalTar = $cajaActiva->comandas()->where('estado','cobrada')->sum('pago_tarjeta');
        @endphp
        <div class="card card-body">
            <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Efectivo</div>
            <div class="text-3xl font-extrabold mt-2 text-emerald-600">{{ $empresa->formatearImporte($totalEf) }}</div>
        </div>
        <div class="card card-body">
            <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Tarjeta</div>
            <div class="text-3xl font-extrabold mt-2 text-blue-600">{{ $empresa->formatearImporte($totalTar) }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        <div class="card">
            <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Nuevo movimiento</h3></div>
            <form method="POST" action="{{ route('caja.movimiento', $cajaActiva) }}" class="p-5 space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label">Tipo</label>
                        <select name="tipo" class="input"><option value="entrada">Entrada</option><option value="salida">Salida</option></select>
                    </div>
                    <div>
                        <label class="label">Metodo</label>
                        <select name="metodo_pago" class="input"><option>efectivo</option><option>tarjeta</option><option>transferencia</option><option>bizum</option><option>otro</option></select>
                    </div>
                </div>
                <div><label class="label">Concepto</label><input type="text" name="concepto" required class="input"></div>
                <div><label class="label">Importe</label><input type="number" step="0.01" name="importe" required class="input"></div>
                <button class="btn-primary w-full">Registrar</button>
            </form>
        </div>

        <div class="card">
            <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Cerrar caja</h3></div>
            <form method="POST" action="{{ route('caja.cerrar', $cajaActiva) }}" class="p-5 space-y-3">
                @csrf
                <div><label class="label">Saldo final contado</label><input type="number" step="0.01" name="saldo_final" required class="input"></div>
                <div><label class="label">Observaciones</label><textarea name="observaciones" rows="2" class="input"></textarea></div>
                <button onclick="return confirm('¿Cerrar la caja? Esta accion no se puede deshacer.')" class="btn-danger w-full">🔒 Cerrar caja</button>
            </form>
        </div>
    </div>
@endif

<div class="card">
    <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Historico de cajas</h3></div>
    <table class="table-tpv">
        <thead><tr><th>Apertura</th><th>Cierre</th><th>Usuario</th><th>Saldo inicial</th><th>Ventas</th><th>Diferencia</th><th>Estado</th></tr></thead>
        <tbody>
            @forelse($cajas as $c)
                <tr>
                    <td>{{ $c->apertura->format('d/m H:i') }}</td>
                    <td>{{ $c->cierre?->format('d/m H:i') ?? '—' }}</td>
                    <td>{{ $c->user->name }}</td>
                    <td>{{ $empresa->formatearImporte($c->saldo_inicial) }}</td>
                    <td>{{ $empresa->formatearImporte($c->total_ventas) }}</td>
                    <td class="@if($c->diferencia<0) text-rose-600 font-bold @elseif($c->diferencia>0) text-amber-600 font-bold @endif">{{ $empresa->formatearImporte($c->diferencia) }}</td>
                    <td>@if($c->estado==='abierta')<span class="badge-success">Abierta</span>@else<span class="badge-gray">Cerrada</span>@endif</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-slate-400 py-8">Sin cajas registradas</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($cajas->hasPages())<div class="p-4 border-t border-slate-100">{{ $cajas->links() }}</div>@endif
</div>
@endsection
