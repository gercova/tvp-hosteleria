<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Comanda;
use App\Models\Mesa;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy   = now()->startOfDay();
        $ayer  = now()->subDay()->startOfDay();

        // === KPIs principales ===
        $totalVentasHoy = (float) Comanda::where('estado', 'cobrada')
            ->whereDate('cierre', $hoy)->sum('total');

        $totalVentasAyer = (float) Comanda::where('estado', 'cobrada')
            ->whereDate('cierre', $ayer)->sum('total');

        $deltaVentasPct = $totalVentasAyer > 0
            ? round((($totalVentasHoy - $totalVentasAyer) / $totalVentasAyer) * 100, 1)
            : ($totalVentasHoy > 0 ? 100 : 0);

        $numComandasHoy  = Comanda::whereDate('apertura', $hoy)->count();
        $numComandasAyer = Comanda::whereDate('apertura', $ayer)->count();

        $cobradasHoy = Comanda::where('estado','cobrada')->whereDate('cierre',$hoy)->count();
        $ticketMedio = $cobradasHoy > 0 ? $totalVentasHoy / $cobradasHoy : 0;

        $cobradasAyer = Comanda::where('estado','cobrada')->whereDate('cierre',$ayer)->count();
        $ticketMedioAyer = $cobradasAyer > 0 ? $totalVentasAyer / $cobradasAyer : 0;
        $deltaTicketPct = $ticketMedioAyer > 0
            ? round((($ticketMedio - $ticketMedioAyer) / $ticketMedioAyer) * 100, 1)
            : 0;

        // === Mesas ===
        $mesasLibres   = Mesa::where('estado','libre')->count();
        $mesasOcupadas = Mesa::where('estado','ocupada')->count();
        $mesasReservadas = Mesa::where('estado','reservada')->count();
        $mesasCuenta   = Mesa::where('estado','cuenta')->count();
        $mesasTotal    = Mesa::count();
        $ocupacionPct  = $mesasTotal > 0 ? round(($mesasOcupadas / $mesasTotal) * 100) : 0;

        // === Comandas activas ===
        $comandasActivas = Comanda::whereIn('estado', ['abierta','enviada','preparando','lista','servida'])
            ->with('mesa.salon','user')
            ->orderBy('apertura', 'desc')
            ->take(8)
            ->get();

        $comandasActivasTotal = Comanda::whereIn('estado', ['abierta','enviada','preparando','lista','servida'])->count();

        // === Stock bajo ===
        $productosStockBajo = Producto::where('controla_stock', true)
            ->whereColumn('stock', '<=', 'stock_minimo')
            ->orderBy('stock')->take(6)->get();

        $totalStockBajo = Producto::where('controla_stock', true)
            ->whereColumn('stock', '<=', 'stock_minimo')->count();

        // === Caja activa ===
        $cajaActiva = Caja::abierta();
        $totalCajaActiva = 0;
        if ($cajaActiva) {
            $totalCajaActiva = (float) Comanda::where('caja_id', $cajaActiva->id)
                ->where('estado', 'cobrada')->sum('total');
        }

        // === Ventas por hora (hoy) ===
        $ventasPorHora = Comanda::where('estado','cobrada')
            ->whereDate('cierre', $hoy)
            ->selectRaw("HOUR(cierre) as hora, SUM(total) as total, COUNT(*) as num")
            ->groupBy('hora')->orderBy('hora')->get();

        // Normalizar: 24 horas, rellenando con 0
        $ventasHoraMap = $ventasPorHora->keyBy('hora');
        $ventasHoraFull = collect(range(0, 23))->map(fn($h) => [
            'hora' => $h,
            'total' => (float) ($ventasHoraMap[$h]->total ?? 0),
            'num' => (int) ($ventasHoraMap[$h]->num ?? 0),
        ]);

        // === Ventas ultimos 7 dias ===
        $ventas7Dias = Comanda::where('estado','cobrada')
            ->where('cierre', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw("DATE(cierre) as dia, SUM(total) as total, COUNT(*) as num")
            ->groupBy('dia')->orderBy('dia')->get();

        // Rellenar dias vacios
        $ventas7DiasMap = $ventas7Dias->keyBy('dia');
        $ventas7DiasFull = collect();
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $ventas7DiasFull->push([
                'dia' => $d,
                'dia_label' => now()->subDays($i)->isoFormat('ddd D'),
                'total' => (float) ($ventas7DiasMap[$d]->total ?? 0),
                'num' => (int) ($ventas7DiasMap[$d]->num ?? 0),
            ]);
        }
        $totalSemana = $ventas7DiasFull->sum('total');

        // === Ventas por categoria (ultimos 7 dias) ===
        $ventasCategoria = DB::table('comanda_items')
            ->join('comandas', 'comandas.id', '=', 'comanda_items.comanda_id')
            ->join('productos', 'productos.id', '=', 'comanda_items.producto_id')
            ->join('categorias', 'categorias.id', '=', 'productos.categoria_id')
            ->where('comandas.estado', 'cobrada')
            ->where('comandas.cierre', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('categorias.nombre as categoria, categorias.color as color, SUM(comanda_items.total) as total, SUM(comanda_items.cantidad) as uds')
            ->groupBy('categorias.nombre', 'categorias.color')
            ->orderByDesc('total')
            ->take(8)->get();

        // === Top productos hoy ===
        $topProductos = DB::table('comanda_items')
            ->join('comandas', 'comandas.id', '=', 'comanda_items.comanda_id')
            ->where('comandas.estado', 'cobrada')
            ->whereDate('comandas.cierre', $hoy)
            ->selectRaw('producto_nombre, SUM(cantidad) as total_uds, SUM(comanda_items.total) as total_eur')
            ->groupBy('producto_nombre')
            ->orderByDesc('total_eur')
            ->take(5)->get();

        $maxTop = $topProductos->max('total_eur') ?: 1;

        // === Distribucion metodo de pago (hoy) ===
        $porMetodo = Comanda::where('estado','cobrada')
            ->whereDate('cierre', $hoy)
            ->selectRaw('metodo_pago, SUM(total) as total, COUNT(*) as num')
            ->groupBy('metodo_pago')->get();

        // === Top camareros (hoy) ===
        $topCamareros = DB::table('comandas')
            ->join('users', 'users.id', '=', 'comandas.user_id')
            ->where('comandas.estado', 'cobrada')
            ->whereDate('comandas.cierre', $hoy)
            ->selectRaw('users.id, users.name, COUNT(*) as num, SUM(comandas.total) as total')
            ->groupBy('users.id','users.name')
            ->orderByDesc('total')
            ->take(5)->get();

        // === Actividad reciente (ultimas 5 comandas cobradas hoy) ===
        $actividadReciente = Comanda::where('estado', 'cobrada')
            ->whereDate('cierre', $hoy)
            ->with('mesa','user')
            ->orderBy('cierre', 'desc')
            ->take(6)->get();

        return view('dashboard', compact(
            'totalVentasHoy','totalVentasAyer','deltaVentasPct',
            'numComandasHoy','numComandasAyer',
            'ticketMedio','deltaTicketPct',
            'mesasLibres','mesasOcupadas','mesasReservadas','mesasCuenta','mesasTotal','ocupacionPct',
            'comandasActivas','comandasActivasTotal',
            'productosStockBajo','totalStockBajo',
            'cajaActiva','totalCajaActiva',
            'ventasHoraFull','ventas7DiasFull','totalSemana','ventasCategoria',
            'topProductos','maxTop',
            'porMetodo','topCamareros','actividadReciente'
        ));
    }
}
