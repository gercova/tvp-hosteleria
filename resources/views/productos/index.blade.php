@extends('layouts.app')
@section('title','Productos')
@section('header','Catalogo de productos')

@section('actions')
    <a href="{{ route('productos.create') }}" class="btn-primary">+ Nuevo producto</a>
@endsection

@section('content')

<form class="card card-body mb-4 grid grid-cols-1 sm:grid-cols-4 gap-3" method="GET">
    <div class="sm:col-span-2">
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre, codigo o codigo barras..." class="input">
    </div>
    <div>
        <select name="categoria_id" class="input">
            <option value="">Todas las categorias</option>
            @foreach($categorias as $c)
                <option value="{{ $c->id }}" @selected(request('categoria_id')==$c->id)>{{ $c->nombre }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn-secondary">Filtrar</button>
</form>

<div class="card">
    <table class="table-tpv">
        <thead>
            <tr>
                <th>Codigo</th><th>Producto</th><th>Categoria</th><th class="text-right">Precio</th>
                <th>IVA</th><th>Stock</th><th>Estado</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $p)
                <tr>
                    <td class="font-mono text-xs text-slate-500">{{ $p->codigo }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            @if($p->imagen)
                                <img src="{{ asset('storage/'.$p->imagen) }}" class="w-9 h-9 rounded-lg object-cover">
                            @else
                                <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400">🍽️</div>
                            @endif
                            <div>
                                <div class="font-medium">{{ $p->nombre }}</div>
                                @if($p->destacado)<span class="badge-warning text-[10px]">Destacado</span>@endif
                            </div>
                        </div>
                    </td>
                    <td><span class="badge-info" style="background-color: {{ $p->categoria->color }}20; color: {{ $p->categoria->color }}">{{ $p->categoria->nombre }}</span></td>
                    <td class="text-right font-semibold">{{ $empresa->formatearImporte($p->precio) }}</td>
                    <td>{{ rtrim(rtrim(number_format($p->iva,2,',',''),'0'),',') }}%</td>
                    <td>
                        @if($p->controla_stock)
                            <span class="@if($p->stockBajo()) text-rose-600 font-semibold @endif">
                                {{ rtrim(rtrim(number_format($p->stock,2,',',''),'0'),',') }} {{ $p->unidad_medida }}
                            </span>
                        @else
                            <span class="text-slate-400 text-xs">No controla</span>
                        @endif
                    </td>
                    <td>
                        @if($p->disponible)<span class="badge-success">Disponible</span>
                        @else<span class="badge-gray">Inactivo</span>@endif
                    </td>
                    <td class="text-right">
                        <a href="{{ route('productos.edit', $p) }}" class="text-brand-600 hover:underline text-sm">Editar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-slate-400 py-12">Sin productos. <a href="{{ route('productos.create') }}" class="text-brand-600 hover:underline">Crear el primero</a></td></tr>
            @endforelse
        </tbody>
    </table>
    @if($productos->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $productos->links() }}</div>
    @endif
</div>
@endsection
