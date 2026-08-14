<?php

namespace Database\Seeders;

use App\Models\Empresa;
use Illuminate\Database\Seeder;

class EmpresaSeeder extends Seeder
{
    public function run(): void
    {
        Empresa::updateOrCreate(['id' => 1], [
            'nombre' => 'Restaurante Demo',
            'razon_social' => 'Restaurante Demo S.L.',
            'nif_cif' => 'B12345678',
            'direccion' => 'Calle Mayor 1',
            'localidad' => 'Madrid',
            'provincia' => 'Madrid',
            'codigo_postal' => '28001',
            'pais' => 'Espana',
            'telefono' => '+34 910 000 000',
            'email' => 'info@restaurante-demo.es',
            'web' => 'https://restaurante-demo.es',
            'moneda' => 'EUR',
            'simbolo_moneda' => 'EUR',
            'separador_decimales' => ',',
            'separador_miles' => '.',
            'num_decimales' => 2,
            'iva_general' => 21.00,
            'iva_reducido' => 10.00,
            'iva_superreducido' => 4.00,
            'pie_ticket' => 'Gracias por su visita',
            'cabecera_ticket' => 'BIENVENIDOS',
            'zona_horaria' => 'Europe/Madrid',
        ]);
    }
}
