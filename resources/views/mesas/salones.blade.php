@extends('layouts.app')
@section('title','Salones')
@section('header','Salones y zonas')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="card lg:col-span-2">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold">Salones configurados</h3>
        </div>
        <table class="table-tpv">
            <thead><tr><th>Nombre</th><th>Color</th><th>Orden</th><th>Estado</th></tr></thead>
            <tbody>
                @forelse($salones as $s)
                    <tr>
                        <td class="font-medium">{{ $s->nombre }}</td>
                        <td><span class="inline-block w-6 h-6 rounded" style="background:{{ $s->color }}"></span></td>
                        <td>{{ $s->orden }}</td>
                        <td>
                            @if($s->activo) <span class="badge-success">Activo</span>
                            @else <span class="badge-gray">Inactivo</span> @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-slate-400 py-8">Sin salones</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold">Nuevo salon</h3>
        </div>
        <form method="POST" action="{{ route('salones.store') }}" class="p-5 space-y-3">
            @csrf
            <div><label class="label">Nombre *</label><input type="text" name="nombre" required class="input"></div>
            <div><label class="label">Descripcion</label><input type="text" name="descripcion" class="input"></div>
            <div><label class="label">Color</label><input type="color" name="color" value="#3582ff" class="input h-12"></div>
            <div><label class="label">Orden</label><input type="number" name="orden" value="0" class="input"></div>
            <button class="btn-primary w-full">Crear salon</button>
        </form>
    </div>
</div>
@endsection
