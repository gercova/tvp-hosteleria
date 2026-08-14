<?php

namespace Database\Seeders;

use App\Models\Backup;
use App\Models\Caja;
use App\Models\Cliente;
use App\Models\Comanda;
use App\Models\ComandaItem;
use App\Models\Mesa;
use App\Models\MovimientoCaja;
use App\Models\MovimientoStock;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🍽️ Generando datos demo para el dashboard...');

        $this->limpiarDatosDemo();
        $this->seedProveedores();
        $this->seedClientes();
        $this->seedProductosStock();
        $this->seedMesasOcupadas();
        $this->seedCajas();
        $this->seedComandas();
        $this->seedMovimientosCaja();
        $this->seedMovimientosStock();
        $this->seedReservas();
        $this->seedBackupsRegistro();

        $this->command->info('✅ Datos demo generados correctamente.');
    }

    private function limpiarDatosDemo(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        ComandaItem::truncate();
        Comanda::truncate();
        MovimientoCaja::truncate();
        Caja::truncate();
        MovimientoStock::truncate();
        Reserva::truncate();
        Backup::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    private function seedProveedores(): void
    {
        $datos = [
            ['Distribuciones Carnicas SA',  'B11111111', 'Juan Garcia',      '910111111'],
            ['Pescados del Mar SL',          'B22222222', 'Maria Lopez',      '910222222'],
            ['Bodegas Vintage',              'B33333333', 'Pedro Sanchez',    '910333333'],
            ['Frutas y Verduras Frescas',    'B44444444', 'Ana Martinez',     '910444444'],
            ['Lacteos La Vaca SL',           'B55555555', 'Luis Rodriguez',   '910555555'],
            ['Bebidas Coca y Co',            'B66666666', 'Sofia Ruiz',       '910666666'],
            ['Panaderia El Horno',           'B77777777', 'Carlos Diaz',      '910777777'],
            ['Aceites Premium',              'B88888888', 'Elena Moreno',     '910888888'],
            ['Cafe Gourmet Imports',         'B99999999', 'Miguel Torres',    '910999999'],
            ['Helados Artesanos',            'B10101010', 'Laura Vidal',      '911010101'],
        ];

        foreach ($datos as $i => $d) {
            Proveedor::updateOrCreate(
                ['nombre' => $d[0]],
                [
                    'razon_social' => $d[0].' S.L.',
                    'nif_cif'      => $d[1],
                    'contacto'     => $d[2],
                    'telefono'     => $d[3],
                    'email'        => 'proveedor'.($i+1).'@ejemplo.es',
                    'direccion'    => 'Poligono Industrial '.($i+1).', Nave '.rand(1,30),
                    'notas'        => 'Proveedor demo numero '.($i+1),
                    'activo'       => true,
                ]
            );
        }
    }

    private function seedClientes(): void
    {
        $datos = [
            ['Juan Perez Garcia',      '12345678A', '600111111'],
            ['Maria Garcia Lopez',     '23456789B', '600222222'],
            ['Pedro Martinez Ruiz',    '34567890C', '600333333'],
            ['Ana Lopez Fernandez',    '45678901D', '600444444'],
            ['Luis Sanchez Moreno',    '56789012E', '600555555'],
            ['Carmen Rodriguez Diaz',  '67890123F', '600666666'],
            ['Jose Fernandez Torres',  '78901234G', '600777777'],
            ['Isabel Ruiz Hernandez',  '89012345H', '600888888'],
            ['Antonio Vega Martin',    '90123456I', '600999999'],
            ['Lucia Diaz Castro',      '01234567J', '601010101'],
        ];

        foreach ($datos as $i => $c) {
            Cliente::updateOrCreate(
                ['nombre' => $c[0]],
                [
                    'nif'           => $c[1],
                    'telefono'      => $c[2],
                    'email'         => 'cliente'.($i+1).'@ejemplo.es',
                    'direccion'     => 'Calle Ficticia '.($i+1).', Piso '.rand(1,5).'°',
                    'localidad'     => 'Madrid',
                    'codigo_postal' => '2800'.($i % 10),
                    'descuento'     => $i % 3 === 0 ? 5 : 0,
                    'activo'        => true,
                ]
            );
        }
    }

    private function seedProductosStock(): void
    {
        // Activa control de stock en 10 productos: 4 con stock bajo, 6 con stock normal
        $productos = Producto::take(10)->get();
        foreach ($productos as $i => $p) {
            $p->update([
                'controla_stock' => true,
                'stock'          => $i < 4 ? rand(0, 4) : rand(15, 120),
                'stock_minimo'   => 5,
            ]);
        }
    }

    private function seedMesasOcupadas(): void
    {
        // Marca algunas mesas como ocupadas o reservadas para el dashboard
        Mesa::query()->update(['estado' => 'libre']);
        Mesa::orderBy('id')->take(4)->get()->each(fn($m) => $m->update(['estado' => 'ocupada']));
        Mesa::orderBy('id')->skip(4)->take(3)->get()->each(fn($m) => $m->update(['estado' => 'reservada']));
        Mesa::orderBy('id')->skip(7)->take(2)->get()->each(fn($m) => $m->update(['estado' => 'cuenta']));
    }

    private function seedCajas(): void
    {
        $cajeros = User::whereIn('rol', ['cajero','gerente','admin'])->get();
        if ($cajeros->isEmpty()) return;

        // 9 cajas cerradas (una por dia, ultimos 9 dias)
        for ($i = 9; $i >= 1; $i--) {
            $apertura = now()->subDays($i)->setTime(9, 0);
            $cierre   = $apertura->copy()->setTime(23, 30);

            $totalEf  = rand(300, 900);
            $totalTar = rand(400, 1300);
            $totalVentas = $totalEf + $totalTar;
            $saldoFinal  = 100 + $totalEf + rand(-5, 5);

            Caja::create([
                'user_id'        => $cajeros->random()->id,
                'apertura'       => $apertura,
                'cierre'         => $cierre,
                'saldo_inicial'  => 100,
                'saldo_final'    => $saldoFinal,
                'total_ventas'   => $totalVentas,
                'total_efectivo' => $totalEf,
                'total_tarjeta'  => $totalTar,
                'total_otros'    => 0,
                'diferencia'     => $saldoFinal - (100 + $totalEf),
                'estado'         => 'cerrada',
                'observaciones'  => 'Cierre del dia '.$apertura->format('d/m/Y'),
                'created_at'     => $apertura,
                'updated_at'     => $cierre,
            ]);
        }

        // 1 caja abierta hoy
        Caja::create([
            'user_id'        => $cajeros->random()->id,
            'apertura'       => now()->setTime(9, 0),
            'saldo_inicial'  => 150,
            'estado'         => 'abierta',
        ]);
    }

    private function seedComandas(): void
    {
        $usuarios  = User::whereIn('rol', ['camarero','cajero','admin','gerente'])->get();
        $mesas     = Mesa::all();
        $productos = Producto::where('disponible', true)->get();
        $clientes  = Cliente::all();
        $cajas     = Caja::all()->keyBy(fn($c) => $c->apertura->toDateString());

        if ($usuarios->isEmpty() || $mesas->isEmpty() || $productos->isEmpty()) return;

        $totalComandas = 0;
        $counter = 1;

        // 10-18 comandas por dia los ultimos 7 dias (incluido hoy)
        for ($d = 6; $d >= 0; $d--) {
            $dia = now()->subDays($d);
            $numComandas = $d === 0 ? rand(8, 14) : rand(11, 18);

            for ($i = 0; $i < $numComandas; $i++) {
                $hora = $this->horaRealista();
                $minuto = rand(0, 59);
                $apertura = $dia->copy()->setTime($hora, $minuto);
                if ($apertura->isFuture()) $apertura = now()->subMinutes(rand(15, 120));

                $duracion = rand(25, 100);
                $cierre = $apertura->copy()->addMinutes($duracion);
                if ($cierre->isFuture()) $cierre = now()->subMinutes(rand(1, 10));

                $cajaDia = $cajas->get($apertura->toDateString()) ?? $cajas->first();
                $mesa    = $mesas->random();
                $tipo    = collect(['mesa','mesa','mesa','mesa','barra','recoger'])->random();

                $comanda = Comanda::create([
                    'numero'        => $apertura->format('Ymd').'-'.str_pad((string)$counter, 4, '0', STR_PAD_LEFT),
                    'mesa_id'       => $tipo === 'mesa' ? $mesa->id : null,
                    'user_id'       => $usuarios->random()->id,
                    'cliente_id'    => rand(0, 4) === 0 ? $clientes->random()->id : null,
                    'caja_id'       => $cajaDia?->id,
                    'tipo'          => $tipo,
                    'estado'        => 'cobrada',
                    'num_comensales'=> rand(1, 6),
                    'apertura'      => $apertura,
                    'cierre'        => $cierre,
                    'created_at'    => $apertura,
                    'updated_at'    => $cierre,
                ]);
                $counter++;

                // 2-6 productos por comanda
                $numItems = rand(2, 6);
                $itemsProductos = $productos->random(min($numItems, $productos->count()));
                $subtotal = 0;
                $ivaTotal = 0;

                foreach ($itemsProductos as $p) {
                    $cantidad = rand(1, 3);
                    $base = $cantidad * (float) $p->precio;
                    $iva  = $base * ((float) $p->iva / 100);

                    ComandaItem::create([
                        'comanda_id'      => $comanda->id,
                        'producto_id'     => $p->id,
                        'producto_nombre' => $p->nombre,
                        'cantidad'        => $cantidad,
                        'precio_unitario' => $p->precio,
                        'iva'             => $p->iva,
                        'descuento'       => 0,
                        'subtotal'        => round($base, 2),
                        'total'           => round($base + $iva, 2),
                        'estado'          => 'servido',
                        'enviado_at'      => $apertura,
                        'listo_at'        => $apertura->copy()->addMinutes(8),
                        'servido_at'      => $apertura->copy()->addMinutes(15),
                        'created_at'      => $apertura,
                        'updated_at'      => $cierre,
                    ]);

                    $subtotal += $base;
                    $ivaTotal += $iva;
                }

                $total  = round($subtotal + $ivaTotal, 2);
                $metodo = collect(['efectivo','tarjeta','tarjeta','tarjeta','bizum','mixto'])->random();

                $pagoEf  = 0;
                $pagoTar = 0;
                $cambio  = 0;

                if ($metodo === 'efectivo') {
                    $pagoEf = ceil($total / 5) * 5; // redondea al multiplo de 5 superior
                    $cambio = round($pagoEf - $total, 2);
                } elseif ($metodo === 'tarjeta' || $metodo === 'bizum') {
                    $pagoTar = $total;
                } elseif ($metodo === 'mixto') {
                    $pagoEf  = round($total * 0.4, 2);
                    $pagoTar = round($total - $pagoEf, 2);
                }

                $comanda->update([
                    'subtotal'      => round($subtotal, 2),
                    'iva_total'     => round($ivaTotal, 2),
                    'total'         => $total,
                    'metodo_pago'   => $metodo,
                    'pago_efectivo' => $pagoEf,
                    'pago_tarjeta'  => $pagoTar,
                    'cambio'        => $cambio,
                ]);

                $totalComandas++;
            }
        }

        // Comandas abiertas en mesas marcadas como ocupadas (sin cobrar)
        $mesasOcupadas = Mesa::where('estado', 'ocupada')->get();
        foreach ($mesasOcupadas as $mesa) {
            $apertura = now()->subMinutes(rand(10, 75));
            $comanda = Comanda::create([
                'numero'        => now()->format('Ymd').'-A'.str_pad((string) $counter, 3, '0', STR_PAD_LEFT),
                'mesa_id'       => $mesa->id,
                'user_id'       => $usuarios->random()->id,
                'tipo'          => 'mesa',
                'estado'        => collect(['abierta','enviada','preparando'])->random(),
                'num_comensales'=> rand(2, 5),
                'apertura'      => $apertura,
                'created_at'    => $apertura,
                'updated_at'    => now(),
            ]);
            $counter++;

            $itemsProductos = $productos->random(rand(2, 4));
            $subtotal = 0;
            $ivaTotal = 0;

            foreach ($itemsProductos as $p) {
                $cantidad = rand(1, 2);
                $base = $cantidad * (float) $p->precio;
                $iva  = $base * ((float) $p->iva / 100);

                ComandaItem::create([
                    'comanda_id'      => $comanda->id,
                    'producto_id'     => $p->id,
                    'producto_nombre' => $p->nombre,
                    'cantidad'        => $cantidad,
                    'precio_unitario' => $p->precio,
                    'iva'             => $p->iva,
                    'descuento'       => 0,
                    'subtotal'        => round($base, 2),
                    'total'           => round($base + $iva, 2),
                    'estado'          => collect(['pendiente','enviado','preparando'])->random(),
                    'enviado_at'      => $apertura,
                ]);

                $subtotal += $base;
                $ivaTotal += $iva;
            }

            $comanda->update([
                'subtotal'  => round($subtotal, 2),
                'iva_total' => round($ivaTotal, 2),
                'total'     => round($subtotal + $ivaTotal, 2),
            ]);
        }

        $this->command->info("   → {$totalComandas} comandas cobradas + ".$mesasOcupadas->count().' abiertas');
    }

    /**
     * Devuelve una hora realista de servicio en restaurante:
     * - Mas peso en horarios de comida (13-15h) y cena (20-23h)
     */
    private function horaRealista(): int
    {
        $bucket = rand(1, 100);
        if ($bucket <= 8)  return rand(11, 12);     // mediodia
        if ($bucket <= 50) return rand(13, 15);     // comida (pico)
        if ($bucket <= 60) return rand(16, 19);     // tarde
        if ($bucket <= 100) return rand(20, 23);    // cena (pico)
        return 21;
    }

    private function seedMovimientosCaja(): void
    {
        $cajas    = Caja::all();
        $usuarios = User::whereIn('rol', ['cajero','gerente','admin'])->get();
        if ($cajas->isEmpty() || $usuarios->isEmpty()) return;

        $conceptos = [
            ['entrada', 'Cambio caja',                  rand(50, 200)],
            ['entrada', 'Aporte propietario',           rand(100, 500)],
            ['salida',  'Compra panaderia',             rand(15, 80)],
            ['salida',  'Pago proveedor frutas',        rand(50, 200)],
            ['salida',  'Propina personal',             rand(20, 60)],
            ['salida',  'Material limpieza',            rand(10, 40)],
            ['entrada', 'Devolucion proveedor',         rand(30, 150)],
            ['salida',  'Pago tarjeta restaurante',     rand(80, 250)],
            ['salida',  'Vale empleado',                rand(15, 50)],
            ['entrada', 'Cobro extraordinario',         rand(40, 120)],
        ];

        foreach ($conceptos as $i => $c) {
            $caja  = $cajas->random();
            $fecha = $caja->apertura->copy()->addMinutes(rand(30, 600));
            MovimientoCaja::create([
                'caja_id'       => $caja->id,
                'user_id'       => $usuarios->random()->id,
                'tipo'          => $c[0],
                'concepto'      => $c[1],
                'importe'       => $c[2],
                'metodo_pago'   => collect(['efectivo','efectivo','efectivo','tarjeta'])->random(),
                'observaciones' => null,
                'created_at'    => $fecha,
                'updated_at'    => $fecha,
            ]);
        }
    }

    private function seedMovimientosStock(): void
    {
        $productos = Producto::where('controla_stock', true)->get();
        $usuarios  = User::whereIn('rol', ['admin','gerente'])->get();
        if ($productos->isEmpty() || $usuarios->isEmpty()) return;

        $tipos = ['entrada','entrada','entrada','salida','merma','ajuste'];

        for ($i = 0; $i < 10; $i++) {
            $p = $productos->random();
            $tipo = $tipos[array_rand($tipos)];
            $cantidad = rand(5, 50);
            $stockAnt = (float) $p->stock;
            $stockNew = $tipo === 'entrada'
                ? $stockAnt + $cantidad
                : max(0, $stockAnt - $cantidad);

            $fecha = now()->subDays(rand(0, 15))->subHours(rand(0, 23));

            MovimientoStock::create([
                'producto_id'    => $p->id,
                'user_id'        => $usuarios->random()->id,
                'tipo'           => $tipo,
                'cantidad'       => $cantidad,
                'stock_anterior' => $stockAnt,
                'stock_actual'   => $stockNew,
                'coste_unitario' => $p->precio_compra,
                'referencia'     => 'ALB-'.rand(1000, 9999),
                'observaciones'  => 'Movimiento '.$tipo.' demo',
                'created_at'     => $fecha,
                'updated_at'     => $fecha,
            ]);
        }
    }

    private function seedReservas(): void
    {
        $mesas    = Mesa::where('activa', true)->get();
        $clientes = Cliente::all();
        if ($mesas->isEmpty()) return;

        $nombres = [
            'Ana Garcia',      'Pedro Lopez',   'Luis Martinez',
            'Maria Sanchez',   'Jose Rodriguez','Carmen Fernandez',
            'Antonio Diaz',    'Isabel Ruiz',   'Manuel Moreno', 'Sofia Vidal',
        ];

        $observ = [
            'Cumpleanos',  'Aniversario',  'Cena empresa',  null,  'Comida familiar',
            'Reservado por web',  null,  'Sin gluten',  null,  'Alergia a frutos secos',
        ];

        for ($i = 0; $i < 10; $i++) {
            $diasFut = rand(-2, 14); // algunas en el pasado, otras futuras
            $hora    = rand(13, 22);
            $fecha   = now()->addDays($diasFut)->setTime($hora, [0,15,30,45][rand(0,3)]);

            $estado = $diasFut < 0
                ? collect(['sentada','no_show','sentada'])->random()
                : collect(['pendiente','confirmada','confirmada','confirmada'])->random();

            Reserva::create([
                'mesa_id'        => $mesas->random()->id,
                'cliente_id'     => $clientes->isNotEmpty() && rand(0,2) > 0 ? $clientes->random()->id : null,
                'nombre_cliente' => $nombres[$i],
                'telefono'       => '60012345'.$i,
                'fecha_hora'     => $fecha,
                'num_personas'   => rand(2, 8),
                'estado'         => $estado,
                'observaciones'  => $observ[$i],
            ]);
        }
    }

    private function seedBackupsRegistro(): void
    {
        $admin = User::where('rol','admin')->first();
        if (!$admin) return;

        for ($i = 0; $i < 10; $i++) {
            $fecha = now()->subDays($i)->setTime(rand(2, 23), rand(0, 59));
            Backup::create([
                'user_id'       => $admin->id,
                'nombre'        => 'Backup '.$fecha->format('d/m/Y H:i'),
                'archivo'       => 'tpv_backup_'.$fecha->format('Ymd_His').'.sql',
                'tamano'        => rand(500_000, 5_000_000),
                'tipo'          => $i % 3 === 0 ? 'automatico' : 'manual',
                'observaciones' => $i % 3 === 0 ? 'Backup automatico diario programado' : 'Backup manual antes de cambios',
                'created_at'    => $fecha,
                'updated_at'    => $fecha,
            ]);
        }
    }
}
