@extends('layouts.app')
@section('title','Cocina')
@section('header','Cocina · Pedidos activos')
@section('subheader','Esta vista se actualiza automaticamente cada 15 segundos')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @forelse($comandas as $c)
        <div class="card border-2 border-amber-300">
            <div class="px-4 py-3 bg-amber-50 border-b border-amber-200 flex items-center justify-between">
                <div>
                    <div class="font-bold text-lg">{{ $c->mesa ? 'Mesa '.$c->mesa->numero : ucfirst($c->tipo) }}</div>
                    <div class="text-xs text-slate-600">{{ $c->numero }} · hace {{ $c->apertura->diffForHumans(null, ['short'=>true]) }}</div>
                </div>
                <span class="text-3xl">⏱️</span>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($c->items as $item)
                    <div class="px-4 py-3 flex items-center gap-3">
                        <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
                            {{ rtrim(rtrim(number_format($item->cantidad,2,',',''),'0'),',') }}
                        </div>
                        <div class="flex-1">
                            <div class="font-medium">{{ $item->producto_nombre }}</div>
                            @if($item->notas)<div class="text-xs text-amber-600 mt-0.5">📝 {{ $item->notas }}</div>@endif
                        </div>
                        <form method="POST" action="{{ route('cocina.listo', $item) }}">
                            @csrf
                            <button class="btn-success px-3 py-1.5 text-xs">✓ Listo</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="col-span-full card card-body text-center py-16">
            <div class="text-6xl mb-3">🍳</div>
            <h3 class="font-semibold text-slate-900">Sin pedidos en cocina</h3>
            <p class="text-sm text-slate-500">Todos los pedidos estan al dia</p>
        </div>
    @endforelse
</div>

@push('scripts')
<script>setTimeout(() => location.reload(), 15000);</script>
@endpush
@endsection
