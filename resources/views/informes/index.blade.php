@extends('layouts.app')
@section('title','Informes')
@section('header','Informes de ventas')

@section('content')
<form method="GET" class="card card-body mb-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
    <div><label class="label">Desde</label><input type="date" name="desde" value="{{ $desde }}" class="input"></div>
    <div><label class="label">Hasta</label><input type="date" name="hasta" value="{{ $hasta }}" class="input"></div>
    <div class="flex items-end"><button class="btn-primary w-full">Aplicar filtro</button></div>
</form>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="card card-body">
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Total ventas</div>
        <div class="text-3xl font-extrabold mt-2 text-emerald-600">{{ $empresa->formatearImporte($totalVentas) }}</div>
    </div>
    <div class="card card-body">
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Comandas</div>
        <div class="text-3xl font-extrabold mt-2 text-brand-600">{{ $totalComandas }}</div>
    </div>
    <div class="card card-body">
        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Ticket medio</div>
        <div class="text-3xl font-extrabold mt-2 text-accent-600">{{ $empresa->formatearImporte($ticketMedio) }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="card lg:col-span-2">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Evolucion ventas</h3></div>
        <div class="p-5"><canvas id="chart" height="80"></canvas></div>
    </div>
    <div class="card">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Por metodo de pago</h3></div>
        <div class="divide-y divide-slate-100">
            @forelse($porMetodo as $m)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div>
                        <div class="capitalize font-medium text-sm">{{ $m->metodo_pago ?? '—' }}</div>
                        <div class="text-xs text-slate-500">{{ $m->num }} comandas</div>
                    </div>
                    <div class="font-semibold text-emerald-600">{{ $empresa->formatearImporte($m->total) }}</div>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-slate-400 text-sm">Sin datos</div>
            @endforelse
        </div>
    </div>
</div>

<div class="card">
    <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Top 20 productos</h3></div>
    <table class="table-tpv">
        <thead><tr><th>#</th><th>Producto</th><th>Unidades</th><th class="text-right">Total</th></tr></thead>
        <tbody>
            @foreach($productos as $i => $p)
                <tr>
                    <td class="font-mono text-slate-500">#{{ $i + 1 }}</td>
                    <td class="font-medium">{{ $p->producto_nombre }}</td>
                    <td>{{ rtrim(rtrim(number_format($p->uds,2,',',''),'0'),',') }}</td>
                    <td class="text-right font-semibold text-emerald-600">{{ $empresa->formatearImporte($p->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chart'), {
    type: 'line',
    data: {
        labels: @json($ventas->pluck('dia')),
        datasets: [{
            label: 'Ventas',
            data: @json($ventas->pluck('total')),
            borderColor: '#10b981', backgroundColor:'rgba(16,185,129,.1)', fill:true, tension:.35
        }]
    },
    options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});
</script>
@endpush
@endsection
