@extends('layouts.app')
@section('title','Configuracion')
@section('header','Configuracion del sistema')
@section('subheader','Datos de empresa, moneda, IVA y opciones operativas')

@section('content')
<form method="POST" action="{{ route('configuracion.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="card lg:col-span-2">
            <div class="p-5 border-b border-slate-100">
                <h3 class="font-semibold text-slate-900">Datos de la empresa</h3>
                <p class="text-xs text-slate-500">Informacion fiscal y de contacto</p>
            </div>
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="label">Nombre comercial *</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $empresa->nombre) }}" required class="input">
                </div>
                <div>
                    <label class="label">Razon social</label>
                    <input type="text" name="razon_social" value="{{ old('razon_social', $empresa->razon_social) }}" class="input">
                </div>
                <div>
                    <label class="label">NIF / CIF</label>
                    <input type="text" name="nif_cif" value="{{ old('nif_cif', $empresa->nif_cif) }}" class="input">
                </div>
                <div class="sm:col-span-2">
                    <label class="label">Direccion</label>
                    <input type="text" name="direccion" value="{{ old('direccion', $empresa->direccion) }}" class="input">
                </div>
                <div>
                    <label class="label">Localidad</label>
                    <input type="text" name="localidad" value="{{ old('localidad', $empresa->localidad) }}" class="input">
                </div>
                <div>
                    <label class="label">Codigo postal</label>
                    <input type="text" name="codigo_postal" value="{{ old('codigo_postal', $empresa->codigo_postal) }}" class="input">
                </div>
                <div>
                    <label class="label">Provincia</label>
                    <input type="text" name="provincia" value="{{ old('provincia', $empresa->provincia) }}" class="input">
                </div>
                <div>
                    <label class="label">Pais</label>
                    <input type="text" name="pais" value="{{ old('pais', $empresa->pais ?? 'Espana') }}" class="input">
                </div>
                <div>
                    <label class="label">Telefono</label>
                    <input type="text" name="telefono" value="{{ old('telefono', $empresa->telefono) }}" class="input">
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $empresa->email) }}" class="input">
                </div>
                <div class="sm:col-span-2">
                    <label class="label">Web</label>
                    <input type="text" name="web" value="{{ old('web', $empresa->web) }}" class="input">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="p-5 border-b border-slate-100">
                <h3 class="font-semibold text-slate-900">Logo</h3>
                <p class="text-xs text-slate-500">Aparece en tickets e informes</p>
            </div>
            <div class="p-5 text-center">
                @if($empresa->logo)
                    <img src="{{ asset('storage/'.$empresa->logo) }}" alt="logo" class="mx-auto h-32 rounded-xl border border-slate-200 object-contain mb-3">
                @else
                    <div class="mx-auto h-32 w-32 rounded-xl border-2 border-dashed border-slate-300 flex items-center justify-center text-slate-300 mb-3">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
                <input type="file" name="logo" accept="image/*" class="text-sm w-full">
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-900">Moneda y formato numerico</h3>
            <p class="text-xs text-slate-500">Como se mostraran los importes en toda la aplicacion</p>
        </div>
        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="label">Moneda</label>
                <input type="text" name="moneda" value="{{ old('moneda', $empresa->moneda) }}" maxlength="10" class="input">
            </div>
            <div>
                <label class="label">Simbolo</label>
                <input type="text" name="simbolo_moneda" value="{{ old('simbolo_moneda', $empresa->simbolo_moneda) }}" maxlength="5" class="input">
            </div>
            <div>
                <label class="label">Posicion del simbolo</label>
                <select name="posicion_simbolo" class="input" x-data="{ pos: '{{ old('posicion_simbolo', $empresa->posicion_simbolo ?? 'despues') }}' }" x-model="pos">
                    <option value="antes"   @selected(($empresa->posicion_simbolo ?? 'despues') === 'antes')>Antes del importe (ej. S/ 1.234,56)</option>
                    <option value="despues" @selected(($empresa->posicion_simbolo ?? 'despues') === 'despues')>Despues del importe (ej. 1.234,56 EUR)</option>
                </select>
            </div>
            <div>
                <label class="label">Separador decimales</label>
                <select name="separador_decimales" class="input">
                    <option value="," @selected($empresa->separador_decimales === ',')>Coma (,)</option>
                    <option value="." @selected($empresa->separador_decimales === '.')>Punto (.)</option>
                </select>
            </div>
            <div>
                <label class="label">Separador miles</label>
                <select name="separador_miles" class="input">
                    <option value="." @selected($empresa->separador_miles === '.')>Punto (.)</option>
                    <option value="," @selected($empresa->separador_miles === ',')>Coma (,)</option>
                    <option value=" " @selected($empresa->separador_miles === ' ')>Espacio</option>
                    <option value="" @selected($empresa->separador_miles === '')>(Ninguno)</option>
                </select>
            </div>
            <div>
                <label class="label">N° decimales</label>
                <input type="number" name="num_decimales" value="{{ old('num_decimales', $empresa->num_decimales) }}" min="0" max="4" class="input">
            </div>
        </div>
        <div class="px-5 pb-5">
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
                <span class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Vista previa</span>
                <div class="font-mono text-base text-slate-900 mt-1">{{ $empresa->formatearImporte(1234.56) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-900">Tipos de IVA</h3>
        </div>
        <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="label">IVA General (%)</label>
                <input type="number" step="0.01" name="iva_general" value="{{ old('iva_general', $empresa->iva_general) }}" class="input">
            </div>
            <div>
                <label class="label">IVA Reducido (%)</label>
                <input type="number" step="0.01" name="iva_reducido" value="{{ old('iva_reducido', $empresa->iva_reducido) }}" class="input">
            </div>
            <div>
                <label class="label">IVA Superreducido (%)</label>
                <input type="number" step="0.01" name="iva_superreducido" value="{{ old('iva_superreducido', $empresa->iva_superreducido) }}" class="input">
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-900">Tickets e impresion</h3>
        </div>
        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="label">Formato ticket</label>
                <select name="formato_ticket" class="input">
                    <option value="58mm" @selected($empresa->formato_ticket==='58mm')>58 mm</option>
                    <option value="80mm" @selected($empresa->formato_ticket==='80mm')>80 mm</option>
                    <option value="A4"   @selected($empresa->formato_ticket==='A4')>A4</option>
                </select>
            </div>
            <div>
                <label class="label">Zona horaria</label>
                <input type="text" name="zona_horaria" value="{{ old('zona_horaria', $empresa->zona_horaria) }}" class="input">
            </div>
            <div class="sm:col-span-2">
                <label class="label">Cabecera ticket</label>
                <textarea name="cabecera_ticket" rows="2" class="input">{{ old('cabecera_ticket', $empresa->cabecera_ticket) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="label">Pie ticket</label>
                <textarea name="pie_ticket" rows="2" class="input">{{ old('pie_ticket', $empresa->pie_ticket) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-900">Servicio</h3>
        </div>
        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
            <label class="flex items-center gap-3">
                <input type="checkbox" name="cobrar_servicio" value="1" @checked($empresa->cobrar_servicio) class="rounded text-brand-600">
                <span class="text-sm">Cobrar servicio en las comandas</span>
            </label>
            <div>
                <label class="label">% Servicio</label>
                <input type="number" step="0.01" name="porcentaje_servicio" value="{{ old('porcentaje_servicio', $empresa->porcentaje_servicio) }}" class="input">
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3 sticky bottom-0 bg-slate-50/80 backdrop-blur py-3 -mx-6 px-6 border-t border-slate-200">
        <button type="submit" class="btn-primary px-6">Guardar configuracion</button>
    </div>
</form>
@endsection
