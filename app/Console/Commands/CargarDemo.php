<?php

namespace App\Console\Commands;

use Database\Seeders\CategoriaSeeder;
use Database\Seeders\DemoDataSeeder;
use Database\Seeders\EmpresaSeeder;
use Database\Seeders\ProductoSeeder;
use Database\Seeders\SalonSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Throwable;

class CargarDemo extends Command
{
    protected $signature = 'tpv:demo';

    protected $description = 'Carga datos base y 10+ registros demo por modulo en fechas variadas para el dashboard. Autodiagnostico incluido.';

    public function handle(): int
    {
        // Mostrar a que base de datos estamos conectados realmente
        $db = DB::connection()->getDatabaseName();
        $host = config('database.connections.'.config('database.default').'.host');
        $this->info("🔌 Conectado a la base de datos: '{$db}' en {$host}");
        $this->newLine();

        $seeders = [
            'Empresa'        => EmpresaSeeder::class,
            'Usuarios'       => UserSeeder::class,
            'Salones/Mesas'  => SalonSeeder::class,
            'Categorias'     => CategoriaSeeder::class,
            'Productos'      => ProductoSeeder::class,
            'Datos demo'     => DemoDataSeeder::class,
        ];

        foreach ($seeders as $nombre => $clase) {
            try {
                $this->line("   • {$nombre}...");
                Artisan::call('db:seed', ['--class' => $clase, '--force' => true]);
            } catch (Throwable $e) {
                $this->error("   ✗ ERROR en {$nombre}: ".$e->getMessage());
                $this->warn('     Linea: '.$e->getFile().':'.$e->getLine());
                return self::FAILURE;
            }
        }

        // Conteo final por tabla (autodiagnostico)
        $this->newLine();
        $this->info('📊 Registros tras la carga:');
        $tablas = [
            'users','empresa','salones','mesas','categorias','productos',
            'proveedores','clientes','cajas','comandas','comanda_items',
            'movimientos_caja','movimientos_stock','reservas','backups',
        ];
        foreach ($tablas as $t) {
            try {
                $this->line(sprintf('   %-18s %d', $t, DB::table($t)->count()));
            } catch (Throwable $e) {
                $this->line(sprintf('   %-18s (no existe)', $t));
            }
        }

        $this->newLine();
        $this->info('✅ Proceso terminado. Recarga el dashboard.');
        $this->warn('Si los conteos son > 0 pero el dashboard sigue vacio, la app lee OTRA base de datos: ejecuta "php artisan config:clear".');

        return self::SUCCESS;
    }
}
