<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Comanda;
use App\Models\ComandaItem;
use App\Models\Mesa;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComandaController extends Controller
{
    public function index()
    {
        $comandas = Comanda::with('mesa','user','items')->latest()->paginate(30);
        return view('comandas.index', compact('comandas'));
    }

    public function abrir(Request $request, Mesa $mesa)
    {
        $comanda = $mesa->comandaActiva;
        if (!$comanda) {
            $comanda = Comanda::create([
                'numero'   => Comanda::nuevoNumero(),
                'mesa_id'  => $mesa->id,
                'user_id'  => $request->user()->id,
                'tipo'     => 'mesa',
                'estado'   => 'abierta',
                'apertura' => now(),
                'num_comensales' => 1,
            ]);
            $mesa->update(['estado' => 'ocupada']);
        }
        return redirect()->route('comandas.show', $comanda);
    }

    public function show(Comanda $comanda)
    {
        $comanda->load('items.producto','mesa.salon','user','cliente');
        $categorias = Categoria::where('activa',true)->orderBy('orden')->orderBy('nombre')->get();
        $productos  = Producto::where('disponible',true)->orderBy('nombre')->get();
        return view('comandas.show', compact('comanda','categorias','productos'));
    }

    public function agregarItem(Request $request, Comanda $comanda)
    {
        $data = $request->validate([
            'producto_id' => ['required','exists:productos,id'],
            'cantidad' => ['required','numeric','min:0.1'],
            'notas' => ['nullable','string','max:255'],
        ]);

        $producto = Producto::findOrFail($data['producto_id']);

        $base = $data['cantidad'] * $producto->precio;
        $iva  = $base * ($producto->iva / 100);

        DB::transaction(function() use ($comanda, $producto, $data, $base, $iva) {
            ComandaItem::create([
                'comanda_id' => $comanda->id,
                'producto_id' => $producto->id,
                'producto_nombre' => $producto->nombre,
                'cantidad' => $data['cantidad'],
                'precio_unitario' => $producto->precio,
                'iva' => $producto->iva,
                'descuento' => 0,
                'subtotal' => $base,
                'total' => $base + $iva,
                'estado' => 'pendiente',
                'notas' => $data['notas'] ?? null,
            ]);
            $comanda->load('items');
            $comanda->recalcular();
        });

        if ($request->wantsJson()) return response()->json(['ok' => true]);
        return back()->with('ok','Producto anadido.');
    }

    public function quitarItem(ComandaItem $item)
    {
        $comanda = $item->comanda;
        $item->delete();
        $comanda->load('items');
        $comanda->recalcular();
        return back()->with('ok','Producto quitado.');
    }

    public function enviarCocina(Comanda $comanda)
    {
        $comanda->items()->where('estado','pendiente')->update([
            'estado' => 'enviado',
            'enviado_at' => now(),
        ]);
        $comanda->update(['estado' => 'enviada']);
        return back()->with('ok','Pedido enviado a cocina.');
    }

    public function cobrar(Request $request, Comanda $comanda)
    {
        $data = $request->validate([
            'metodo_pago' => ['required','in:efectivo,tarjeta,transferencia,bizum,mixto,otro'],
            'pago_efectivo' => ['nullable','numeric','min:0'],
            'pago_tarjeta' => ['nullable','numeric','min:0'],
        ]);

        $caja = \App\Models\Caja::abierta();

        $efectivo = (float) ($data['pago_efectivo'] ?? 0);
        $tarjeta  = (float) ($data['pago_tarjeta']  ?? 0);
        if ($data['metodo_pago'] === 'efectivo' && !$efectivo) $efectivo = (float) $comanda->total;
        if ($data['metodo_pago'] === 'tarjeta'  && !$tarjeta)  $tarjeta  = (float) $comanda->total;

        $cambio = max(0, ($efectivo + $tarjeta) - (float) $comanda->total);

        $comanda->update([
            'estado' => 'cobrada',
            'metodo_pago' => $data['metodo_pago'],
            'pago_efectivo' => $efectivo,
            'pago_tarjeta' => $tarjeta,
            'cambio' => $cambio,
            'cierre' => now(),
            'caja_id' => $caja?->id,
        ]);

        if ($comanda->mesa) {
            $comanda->mesa->update(['estado' => 'libre']);
        }

        return redirect()->route('comandas.show', $comanda)->with('ok','Comanda cobrada correctamente.');
    }

    public function ticket(Comanda $comanda)
    {
        $comanda->load('items','mesa','user','cliente');
        return view('comandas.ticket', compact('comanda'));
    }

    public function cocina()
    {
        $comandas = Comanda::with(['items' => function($q){
            $q->whereIn('estado',['enviado','preparando'])->with('producto.categoria');
        }, 'mesa.salon'])
        ->whereIn('estado',['enviada','preparando'])
        ->orderBy('apertura')
        ->get();
        return view('comandas.cocina', compact('comandas'));
    }

    public function marcarListo(ComandaItem $item)
    {
        $item->update([
            'estado'  => 'listo',
            'listo_at'=> now(),
        ]);
        return back();
    }
}
