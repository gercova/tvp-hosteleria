@extends('layouts.app')
@section('title', isset($producto) ? 'Editar producto' : 'Nuevo producto')
@section('header', isset($producto) ? 'Editar producto' : 'Nuevo producto')

@section('content')
<form method="POST" action="{{ isset($producto) ? route('productos.update',$producto) : route('productos.store') }}"
      enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @csrf
    @if(isset($producto)) @method('PUT') @endif

    <div class="card lg:col-span-2">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Datos del producto</h3></div>
        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="label">Categoria *</label>
                <select name="categoria_id" class="input" required>
                    @foreach($categorias as $c)
                        <option value="{{ $c->id }}" @selected(old('categoria_id', $producto->categoria_id ?? null)==$c->id)>{{ $c->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Proveedor</label>
                <select name="proveedor_id" class="input">
                    <option value="">— Ninguno —</option>
                    @foreach($proveedores as $p)
                        <option value="{{ $p->id }}" @selected(old('proveedor_id', $producto->proveedor_id ?? null)==$p->id)>{{ $p->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Codigo *</label>
                <input type="text" name="codigo" value="{{ old('codigo', $producto->codigo ?? 'P'.rand(1000,9999)) }}" required class="input">
            </div>
            <div>
                <label class="label">Codigo de barras</label>
                <input type="text" name="codigo_barras" value="{{ old('codigo_barras', $producto->codigo_barras ?? '') }}" class="input">
            </div>
            <div class="sm:col-span-2">
                <label class="label">Nombre *</label>
                <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}" required class="input">
            </div>
            <div class="sm:col-span-2">
                <label class="label">Descripcion</label>
                <textarea name="descripcion" rows="2" class="input">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
            </div>
            <div>
                <label class="label">Precio venta (sin IVA) *</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio ?? 0) }}" required class="input">
            </div>
            <div>
                <label class="label">Precio compra</label>
                <input type="number" step="0.01" name="precio_compra" value="{{ old('precio_compra', $producto->precio_compra ?? 0) }}" class="input">
            </div>
            <div>
                <label class="label">IVA (%) *</label>
                <select name="iva" class="input">
                    @foreach([21, 10, 4, 0] as $iva)
                        <option value="{{ $iva }}" @selected(old('iva', $producto->iva ?? 10) == $iva)>{{ $iva }}%</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Unidad medida</label>
                <input type="text" name="unidad_medida" value="{{ old('unidad_medida', $producto->unidad_medida ?? 'ud') }}" class="input">
            </div>
        </div>
    </div>

    <div class="space-y-6">

        <div class="card">
            <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Imagen</h3></div>
            <div class="p-5 text-center">
                @if(isset($producto) && $producto->imagen)
                    <img src="{{ asset('storage/'.$producto->imagen) }}" class="mx-auto h-32 rounded-xl object-cover mb-3">
                @else
                    <div class="mx-auto h-32 w-32 rounded-xl bg-slate-100 flex items-center justify-center text-4xl mb-3">🍽️</div>
                @endif
                <input type="file" name="imagen" accept="image/*" class="text-sm w-full">
            </div>
        </div>

        <div class="card">
            <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Stock</h3></div>
            <div class="p-5 space-y-3">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="controla_stock" value="1" @checked(old('controla_stock', $producto->controla_stock ?? false)) class="rounded text-brand-600">
                    <span class="text-sm">Controlar stock</span>
                </label>
                <div>
                    <label class="label text-xs">Stock actual</label>
                    <input type="number" step="0.01" name="stock" value="{{ old('stock', $producto->stock ?? 0) }}" class="input">
                </div>
                <div>
                    <label class="label text-xs">Stock minimo</label>
                    <input type="number" step="0.01" name="stock_minimo" value="{{ old('stock_minimo', $producto->stock_minimo ?? 0) }}" class="input">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Opciones</h3></div>
            <div class="p-5 space-y-3">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="enviar_cocina" value="1" @checked(old('enviar_cocina', $producto->enviar_cocina ?? true)) class="rounded text-brand-600">
                    <span class="text-sm">Enviar a cocina</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="disponible" value="1" @checked(old('disponible', $producto->disponible ?? true)) class="rounded text-brand-600">
                    <span class="text-sm">Disponible para venta</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="destacado" value="1" @checked(old('destacado', $producto->destacado ?? false)) class="rounded text-brand-600">
                    <span class="text-sm">Producto destacado</span>
                </label>
            </div>
        </div>
    </div>

    <div class="lg:col-span-3 flex justify-end gap-2">
        <a href="{{ route('productos.index') }}" class="btn-secondary">Cancelar</a>
        <button class="btn-primary">{{ isset($producto) ? 'Guardar cambios' : 'Crear producto' }}</button>
    </div>
</form>
@endsection
