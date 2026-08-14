@extends('layouts.app')
@section('title','Comanda '.$comanda->numero)
@section('header','Comanda '.$comanda->numero)
@section('subheader')
    @if($comanda->mesa)
        {{ $comanda->mesa->salon->nombre }} · Mesa {{ $comanda->mesa->numero }}
    @else
        {{ ucfirst($comanda->tipo) }}
    @endif
    · {{ $comanda->apertura->format('H:i') }} · {{ $comanda->user->name }}
@endsection

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-5 gap-4 h-[calc(100vh-180px)]">

    <div class="xl:col-span-3 card flex flex-col overflow-hidden"
         x-data="{categoria: {{ $categorias->first()->id ?? 0 }}, busqueda: ''}">

        <div class="p-4 border-b border-slate-100">
            <input type="search" x-model="busqueda" placeholder="🔍 Buscar producto..." class="input">
        </div>

        <div class="flex gap-2 overflow-x-auto px-4 py-3 border-b border-slate-100">
            @foreach($categorias as $c)
                <button @click="categoria={{ $c->id }}; busqueda=''"
                        :class="categoria==={{ $c->id }} ? 'text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700'"
                        :style="categoria==={{ $c->id }} ? 'background:{{ $c->color }}' : ''"
                        class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all hover:scale-105">
                    {{ $c->nombre }}
                </button>
            @endforeach
        </div>

        <div class="flex-1 overflow-y-auto p-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            @foreach($productos as $p)
                <form method="POST" action="{{ route('comandas.item', $comanda) }}"
                      x-show="(categoria === {{ $p->categoria_id }} && !busqueda) ||
                              (busqueda && '{{ strtolower(addslashes($p->nombre)) }}'.includes(busqueda.toLowerCase()))"
                      class="block">
                    @csrf
                    <input type="hidden" name="producto_id" value="{{ $p->id }}">
                    <input type="hidden" name="cantidad" value="1">
                    <button type="submit" class="w-full p-3 rounded-xl border-2 border-slate-200 bg-white hover:border-brand-400 hover:shadow-lg transition-all">
                        @if($p->imagen)
                            <img src="{{ asset('storage/'.$p->imagen) }}" class="w-full aspect-square rounded-lg object-cover mb-2">
                        @else
                            <div class="w-full aspect-square rounded-lg flex items-center justify-center text-4xl mb-2"
                                 style="background:{{ $p->categoria->color }}20">🍽️</div>
                        @endif
                        <div class="text-sm font-medium line-clamp-2">{{ $p->nombre }}</div>
                        <div class="text-sm font-bold text-brand-700 mt-1">{{ $empresa->formatearImporte($p->precio) }}</div>
                    </button>
                </form>
            @endforeach
        </div>
    </div>

    <div class="xl:col-span-2 card flex flex-col overflow-hidden">

        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold">Detalle</h3>
                <p class="text-xs text-slate-500">{{ $comanda->items->count() }} productos · {{ $comanda->num_comensales }} comensales</p>
            </div>
            <span class="badge-info capitalize">{{ $comanda->estado }}</span>
        </div>

        <div class="flex-1 overflow-y-auto divide-y divide-slate-100">
            @forelse($comanda->items as $item)
                <div class="px-4 py-3 flex items-start gap-3 hover:bg-slate-50">
                    <div class="flex-shrink-0 w-9 h-9 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center font-bold">
                        {{ rtrim(rtrim(number_format($item->cantidad, 2, ',', ''), '0'), ',') }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-sm">{{ $item->producto_nombre }}</div>
                        <div class="text-xs text-slate-500">{{ $empresa->formatearImporte($item->precio_unitario) }} · IVA {{ rtrim(rtrim(number_format($item->iva,2,',',''),'0'),',') }}%</div>
                        @if($item->notas)<div class="text-xs text-amber-600 mt-0.5">📝 {{ $item->notas }}</div>@endif
                    </div>
                    <div class="text-right">
                        <div class="font-semibold text-sm">{{ $empresa->formatearImporte($item->total) }}</div>
                        @if($comanda->estado === 'abierta')
                            <form method="POST" action="{{ route('comandas.item.delete', $item) }}" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-xs text-rose-500 hover:underline">Quitar</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-16 text-center text-slate-400">
                    <div class="text-4xl mb-2">🍽️</div>
                    <div class="text-sm">Anade productos a la comanda</div>
                </div>
            @endforelse
        </div>

        <div class="border-t border-slate-200 p-4 bg-slate-50">
            <div class="space-y-1 text-sm">
                <div class="flex justify-between"><span class="text-slate-600">Subtotal</span><span>{{ $empresa->formatearImporte($comanda->subtotal) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600">IVA</span><span>{{ $empresa->formatearImporte($comanda->iva_total) }}</span></div>
                @if($comanda->servicio>0)<div class="flex justify-between"><span class="text-slate-600">Servicio</span><span>{{ $empresa->formatearImporte($comanda->servicio) }}</span></div>@endif
                @if($comanda->descuento>0)<div class="flex justify-between text-emerald-600"><span>Descuento</span><span>-{{ $empresa->formatearImporte($comanda->descuento) }}</span></div>@endif
                <div class="flex justify-between text-lg font-extrabold pt-2 border-t border-slate-200">
                    <span>TOTAL</span><span class="text-brand-700">{{ $empresa->formatearImporte($comanda->total) }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 mt-4">
                @if($comanda->estado === 'abierta' && $comanda->items->count() > 0)
                    <form method="POST" action="{{ route('comandas.enviar', $comanda) }}">
                        @csrf
                        <button class="btn-secondary w-full">👨‍🍳 Enviar cocina</button>
                    </form>
                @endif
                @if(in_array($comanda->estado, ['abierta','enviada','preparando','lista','servida']) && $comanda->items->count() > 0)
                    <button @click="$dispatch('cobro', true)" class="btn-success w-full col-span-{{ $comanda->estado === 'abierta' ? '1' : '2' }}">
                        💳 Cobrar
                    </button>
                @endif
                @if($comanda->estado === 'cobrada')
                    <a href="{{ route('comandas.ticket', $comanda) }}" target="_blank" class="btn-primary w-full col-span-2">🖨️ Imprimir ticket</a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal cobro -->
<div x-data="{open:false}" @cobro.window="open=true" x-show="open" style="display:none"
     class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6" @click.outside="open=false" x-transition>
        <h3 class="text-xl font-bold mb-4">Cobrar comanda</h3>
        <div class="text-3xl font-extrabold text-brand-700 mb-4 text-center">{{ $empresa->formatearImporte($comanda->total) }}</div>

        <form method="POST" action="{{ route('comandas.cobrar', $comanda) }}" class="space-y-4" x-data="{metodo:'efectivo', efectivo: {{ $comanda->total }}}">
            @csrf
            <div class="grid grid-cols-4 gap-2">
                <button type="button" @click="metodo='efectivo'" :class="metodo==='efectivo' ? 'bg-brand-600 text-white' : 'bg-white border'" class="px-2 py-3 rounded-xl text-sm font-medium">💵 Efectivo</button>
                <button type="button" @click="metodo='tarjeta'" :class="metodo==='tarjeta' ? 'bg-brand-600 text-white' : 'bg-white border'" class="px-2 py-3 rounded-xl text-sm font-medium">💳 Tarjeta</button>
                <button type="button" @click="metodo='bizum'" :class="metodo==='bizum' ? 'bg-brand-600 text-white' : 'bg-white border'" class="px-2 py-3 rounded-xl text-sm font-medium">📱 Bizum</button>
                <button type="button" @click="metodo='mixto'" :class="metodo==='mixto' ? 'bg-brand-600 text-white' : 'bg-white border'" class="px-2 py-3 rounded-xl text-sm font-medium">⚖️ Mixto</button>
            </div>
            <input type="hidden" name="metodo_pago" :value="metodo">

            <div x-show="metodo==='efectivo' || metodo==='mixto'">
                <label class="label">Pago efectivo</label>
                <input type="number" step="0.01" name="pago_efectivo" x-model="efectivo" class="input text-lg font-bold">
                <div class="text-xs text-slate-500 mt-1">Cambio: <span class="font-bold text-emerald-600" x-text="(Math.max(0, efectivo - {{ $comanda->total }})).toFixed(2) + ' EUR'"></span></div>
            </div>
            <div x-show="metodo==='tarjeta' || metodo==='mixto'">
                <label class="label">Pago tarjeta</label>
                <input type="number" step="0.01" name="pago_tarjeta" value="{{ $comanda->total }}" class="input text-lg font-bold">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="open=false" class="btn-secondary">Cancelar</button>
                <button type="submit" class="btn-success">Confirmar cobro</button>
            </div>
        </form>
    </div>
</div>
@endsection
