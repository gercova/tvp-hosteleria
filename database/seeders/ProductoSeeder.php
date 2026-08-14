<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $datos = [
            'Entrantes' => [
                ['Ensalada Cesar', 8.50, 10],
                ['Croquetas caseras (6 ud)', 7.00, 10],
                ['Tabla de iberico', 14.50, 10],
                ['Gazpacho andaluz', 5.50, 10],
            ],
            'Carnes' => [
                ['Entrecot a la parrilla', 18.50, 10],
                ['Solomillo al pimienta', 22.00, 10],
                ['Pollo asado con patatas', 12.00, 10],
                ['Costillas BBQ', 14.50, 10],
            ],
            'Pescados' => [
                ['Lubina al horno', 19.50, 10],
                ['Bacalao al pil pil', 18.00, 10],
                ['Pulpo a la gallega', 16.50, 10],
            ],
            'Pastas' => [
                ['Spaghetti carbonara', 10.50, 10],
                ['Lasagna boloñesa', 11.00, 10],
                ['Penne al pesto', 9.50, 10],
            ],
            'Pizzas' => [
                ['Pizza Margarita', 9.00, 10],
                ['Pizza Cuatro Quesos', 11.50, 10],
                ['Pizza Barbacoa', 12.00, 10],
            ],
            'Postres' => [
                ['Tarta de queso', 5.50, 10],
                ['Tiramisu', 6.00, 10],
                ['Flan casero', 4.50, 10],
                ['Helado (3 bolas)', 5.00, 10],
            ],
            'Refrescos' => [
                ['Coca Cola', 2.50, 10],
                ['Coca Cola Zero', 2.50, 10],
                ['Fanta Naranja', 2.50, 10],
                ['Agua mineral', 1.80, 10],
            ],
            'Cervezas' => [
                ['Cana Estrella', 2.20, 10],
                ['Cerveza 1/3', 3.00, 10],
                ['Cerveza sin alcohol', 2.50, 10],
            ],
            'Vinos' => [
                ['Copa vino tinto', 3.50, 10],
                ['Copa vino blanco', 3.50, 10],
                ['Botella Rioja Crianza', 18.00, 10],
            ],
            'Cafes' => [
                ['Cafe solo', 1.40, 10],
                ['Cafe con leche', 1.60, 10],
                ['Cortado', 1.50, 10],
                ['Te', 1.80, 10],
            ],
        ];

        $codigo = 1000;
        foreach ($datos as $catNombre => $productos) {
            $cat = Categoria::where('nombre', $catNombre)->first();
            if (!$cat) continue;

            foreach ($productos as $p) {
                Producto::updateOrCreate(
                    ['nombre' => $p[0]],
                    [
                        'categoria_id' => $cat->id,
                        'codigo' => 'P' . (++$codigo),
                        'precio' => $p[1],
                        'precio_compra' => round($p[1] * 0.35, 2),
                        'iva' => $p[2],
                        'enviar_cocina' => $cat->enviar_cocina,
                        'controla_stock' => false,
                        'disponible' => true,
                        'unidad_medida' => 'ud',
                    ]
                );
            }
        }
    }
}
