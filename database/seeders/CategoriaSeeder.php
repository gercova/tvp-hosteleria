<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            ['nombre'=>'Entrantes',  'tipo'=>'entrante','color'=>'#10b981','icono'=>'salad','orden'=>1],
            ['nombre'=>'Carnes',     'tipo'=>'comida',  'color'=>'#ef4444','icono'=>'beef', 'orden'=>2],
            ['nombre'=>'Pescados',   'tipo'=>'comida',  'color'=>'#3b82f6','icono'=>'fish', 'orden'=>3],
            ['nombre'=>'Pastas',     'tipo'=>'comida',  'color'=>'#f59e0b','icono'=>'wheat','orden'=>4],
            ['nombre'=>'Pizzas',     'tipo'=>'comida',  'color'=>'#dc2626','icono'=>'pizza','orden'=>5],
            ['nombre'=>'Postres',    'tipo'=>'postre',  'color'=>'#ec4899','icono'=>'cake', 'orden'=>6],
            ['nombre'=>'Refrescos',  'tipo'=>'bebida',  'color'=>'#06b6d4','icono'=>'cup',  'orden'=>7, 'enviar_cocina'=>false],
            ['nombre'=>'Cervezas',   'tipo'=>'bebida',  'color'=>'#f97316','icono'=>'beer', 'orden'=>8, 'enviar_cocina'=>false],
            ['nombre'=>'Vinos',      'tipo'=>'bebida',  'color'=>'#7c2d12','icono'=>'wine', 'orden'=>9, 'enviar_cocina'=>false],
            ['nombre'=>'Cafes',      'tipo'=>'bebida',  'color'=>'#78350f','icono'=>'coffee','orden'=>10,'enviar_cocina'=>false],
        ];

        foreach ($cats as $c) {
            Categoria::updateOrCreate(
                ['nombre' => $c['nombre']],
                array_merge(['activa' => true, 'enviar_cocina' => true], $c)
            );
        }
    }
}
