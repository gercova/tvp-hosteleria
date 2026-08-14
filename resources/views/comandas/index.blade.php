@extends('layouts.app')
@section('title','Comandas')
@section('header','Historico de comandas')

@section('content')
<div class="card">
    <table class="table-tpv">
        <thead>
            <tr>
                <th>N°</th><th>Fecha</th><th>Mesa</th><th>Camarero</th>
                <th>Estado</th><th>Items</th><th class="text-right">Total</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($comandas as $c)
                <tr>
                    <td class="font-mono text-xs">{{ $c->numero }}</td>
                    <td>{{ $c->apertura->format('d/m H:i') }}</td>
                    <td>{{ $c->mesa ? $c->mesa->numero : '—' }}</td>
                    <td>{{ $c->user->name }}</td>
                    <td>
                        @php $col = ['abierta'=>'gray','enviada'=>'info','preparando'=>'warning','lista'=>'info','servida'=>'success','cobrada'=>'success','cancelada'=>'danger']; @endphp
                        <span class="badge-{{ $col[$c->estado] ?? 'gray' }} capitalize">{{ $c->estado }}</span>
                    </td>
                    <td>{{ $c->items->count() }}</td>
                    <td class="text-right font-semibold">{{ $empresa->formatearImporte($c->total) }}</td>
                    <td class="text-right">
                        <a href="{{ route('comandas.show', $c) }}" class="text-brand-600 hover:underline text-sm">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-slate-400 py-12">Sin comandas registradas</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($comandas->hasPages())<div class="p-4 border-t border-slate-100">{{ $comandas->links() }}</div>@endif
</div>
@endsection
