<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\MovimientoCaja;
use Illuminate\Http\Request;

class CajaController extends Controller
{
    public function index()
    {
        $cajaActiva = Caja::abierta();
        $cajas = Caja::with('user')->latest()->paginate(20);
        return view('caja.index', compact('cajaActiva','cajas'));
    }

    public function abrir(Request $request)
    {
        if (Caja::abierta()) {
            return back()->withErrors(['caja' => 'Ya hay una caja abierta.']);
        }
        $data = $request->validate(['saldo_inicial' => ['required','numeric','min:0']]);
        Caja::create([
            'user_id'       => $request->user()->id,
            'apertura'      => now(),
            'saldo_inicial' => $data['saldo_inicial'],
            'estado'        => 'abierta',
        ]);
        return back()->with('ok','Caja abierta.');
    }

    public function cerrar(Request $request, Caja $caja)
    {
        $data = $request->validate([
            'saldo_final' => ['required','numeric','min:0'],
            'observaciones' => ['nullable','string'],
        ]);

        $totalEfectivo = (float) \App\Models\Comanda::where('caja_id',$caja->id)
            ->where('estado','cobrada')->sum('pago_efectivo');
        $totalTarjeta  = (float) \App\Models\Comanda::where('caja_id',$caja->id)
            ->where('estado','cobrada')->sum('pago_tarjeta');

        $totalVentas = $totalEfectivo + $totalTarjeta;
        $teorico = (float) $caja->saldo_inicial + $totalEfectivo;
        $diferencia = (float) $data['saldo_final'] - $teorico;

        $caja->update([
            'cierre' => now(),
            'saldo_final' => $data['saldo_final'],
            'total_ventas' => $totalVentas,
            'total_efectivo' => $totalEfectivo,
            'total_tarjeta' => $totalTarjeta,
            'diferencia' => $diferencia,
            'estado' => 'cerrada',
            'observaciones' => $data['observaciones'] ?? null,
        ]);

        return back()->with('ok','Caja cerrada.');
    }

    public function movimiento(Request $request, Caja $caja)
    {
        $data = $request->validate([
            'tipo' => ['required','in:entrada,salida'],
            'concepto' => ['required','string','max:255'],
            'importe' => ['required','numeric','min:0.01'],
            'metodo_pago' => ['nullable','in:efectivo,tarjeta,transferencia,bizum,otro'],
            'observaciones' => ['nullable','string'],
        ]);
        MovimientoCaja::create($data + [
            'caja_id' => $caja->id,
            'user_id' => $request->user()->id,
            'metodo_pago' => $data['metodo_pago'] ?? 'efectivo',
        ]);
        return back()->with('ok','Movimiento registrado.');
    }

    public function show(Caja $caja)
    {
        $caja->load('movimientos','user','comandas.items');
        return view('caja.show', compact('caja'));
    }
}
