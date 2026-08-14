<?php

namespace App\Console\Commands;

use Database\Seeders\DemoDataSeeder;
use Illuminate\Console\Command;

class RefreshDemoData extends Command
{
    protected $signature = 'tpv:demo
                            {--keep : Mantiene el resto de datos (productos, usuarios, empresa) intactos}';

    protected $description = 'Regenera los datos demo (comandas, cajas, movimientos, etc.) relativos a la fecha actual para que el dashboard muestre informacion al dia.';

    public function handle(): int
    {
        $this->info('');
        $this->info('🍽️  TPV Hosteleria - Refresco de datos demo');
        $this->line('================================================');
        $this->line('Fecha actual: '.now()->isoFormat('dddd, D [de] MMMM [de] YYYY'));
        $this->line('');

        if (!$this->confirm('Esto reemplazara todas las comandas, cajas, movimientos, reservas y backups. ¿Continuar?', true)) {
            $this->warn('Cancelado.');
            return self::FAILURE;
        }

        $this->call('db:seed', ['--class' => DemoDataSeeder::class, '--force' => true]);

        $this->info('');
        $this->info('✅ Datos demo regenerados correctamente.');
        $this->line('Recarga el dashboard para ver la nueva informacion.');
        $this->line('');

        return self::SUCCESS;
    }
}
