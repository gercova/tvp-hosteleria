<?php

namespace App\Http\Controllers;

use App\Models\Comanda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InformeController extends Controller
{
    public function index(Request $request)
    {
        $desde = $request->get('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->get('hasta', now()->endOfMonth()->toDateString());

        $ventas = Comanda::where('estado','cobrada')
            ->whereBetween('cierre', [$desde.' 00:00:00', $hasta.' 23:59:59'])
            ->selectRaw('DATE(cierre) as dia, SUM(total) as total, COUNT(*) as num')
            ->groupBy('dia')->orderBy('dia')->get();

        $totalVentas = $ventas->sum('total');
        $totalComandas = $ventas->sum('num');
        $ticketMedio = $totalComandas > 0 ? $totalVentas / $totalComandas : 0;

        $productos = DB::table('comanda_items')
            ->join('comandas','comandas.id','=','comanda_items.comanda_id')
            ->where('comandas.estado','cobrada')
            ->whereBetween('comandas.cierre', [$desde.' 00:00:00', $hasta.' 23:59:59'])
            ->selectRaw('producto_nombre, SUM(cantidad) as uds, SUM(comanda_items.total) as total')
            ->groupBy('producto_nombre')
            ->orderByDesc('total')
            ->take(20)->get();

        $porMetodo = Comanda::where('estado','cobrada')
            ->whereBetween('cierre', [$desde.' 00:00:00', $hasta.' 23:59:59'])
            ->selectRaw('metodo_pago, SUM(total) as total, COUNT(*) as num')
            ->groupBy('metodo_pago')->get();

        return view('informes.index', compact('desde','hasta','ventas','totalVentas','totalComandas','ticketMedio','productos','porMetodo'));
    }
}
