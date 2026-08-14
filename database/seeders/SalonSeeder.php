<?php

namespace Database\Seeders;

use App\Models\Mesa;
use App\Models\Salon;
use Illuminate\Database\Seeder;

class SalonSeeder extends Seeder
{
    public function run(): void
    {
        $salones = [
            ['nombre' => 'Sala Principal', 'color' => '#3582ff', 'orden' => 1, 'mesas' => 8],
            ['nombre' => 'Terraza',        'color' => '#10b981', 'orden' => 2, 'mesas' => 6],
            ['nombre' => 'Barra',          'color' => '#f59e0b', 'orden' => 3, 'mesas' => 4],
            ['nombre' => 'Reservado',      'color' => '#8b5cf6', 'orden' => 4, 'mesas' => 2],
        ];

        foreach ($salones as $i => $data) {
            $salon = Salon::updateOrCreate(
                ['nombre' => $data['nombre']],
                ['color' => $data['color'], 'orden' => $data['orden'], 'activo' => true]
            );

            for ($n = 1; $n <= $data['mesas']; $n++) {
                Mesa::updateOrCreate(
                    ['salon_id' => $salon->id, 'numero' => (string) $n],
                    [
                        'nombre'    => 'Mesa ' . $n,
                        'capacidad' => rand(2, 6),
                        'estado'    => 'libre',
                        'pos_x'     => (($n - 1) % 4) * 120 + 20,
                        'pos_y'     => intdiv($n - 1, 4) * 110 + 20,
                        'forma'     => $n % 3 === 0 ? 'circulo' : 'rectangulo',
                        'activa'    => true,
                    ]
                );
            }
        }
    }
}
