@extends('layouts.app')
@section('title','Categorias')
@section('header','Categorias de productos')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="card lg:col-span-2">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Categorias</h3></div>
        <table class="table-tpv">
            <thead><tr><th>Nombre</th><th>Tipo</th><th>Productos</th><th>Cocina</th><th>Estado</th></tr></thead>
            <tbody>
                @foreach($categorias as $c)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full" style="background:{{ $c->color }}"></span>
                                <span class="font-medium">{{ $c->nombre }}</span>
                            </div>
                        </td>
                        <td><span class="badge-info capitalize">{{ $c->tipo }}</span></td>
                        <td>{{ $c->productos_count }}</td>
                        <td>{{ $c->enviar_cocina ? '✓' : '—' }}</td>
                        <td>
                            @if($c->activa)<span class="badge-success">Activa</span>
                            @else<span class="badge-gray">Inactiva</span>@endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Nueva categoria</h3></div>
        <form method="POST" action="{{ route('categorias.store') }}" class="p-5 space-y-3">
            @csrf
            <div><label class="label">Nombre *</label><input type="text" name="nombre" required class="input"></div>
            <div><label class="label">Tipo</label>
                <select name="tipo" class="input">
                    <option value="comida">Comida</option>
                    <option value="bebida">Bebida</option>
                    <option value="postre">Postre</option>
                    <option value="entrante">Entrante</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div><label class="label">Color</label><input type="color" name="color" value="#3582ff" class="input h-12"></div>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="enviar_cocina" value="1" checked class="rounded text-brand-600">
                <span class="text-sm">Enviar a cocina</span>
            </label>
            <button class="btn-primary w-full">Crear categoria</button>
        </form>
    </div>
</div>
@endsection
