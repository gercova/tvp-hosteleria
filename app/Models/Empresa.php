<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresa';
    protected $guarded = ['id'];

    protected $casts = [
        'verifactu_activo' => 'boolean',
        'ticketbai_activo' => 'boolean',
        'cobrar_servicio'  => 'boolean',
        'iva_general' => 'decimal:2',
        'iva_reducido' => 'decimal:2',
        'iva_superreducido' => 'decimal:2',
        'porcentaje_servicio' => 'decimal:2',
    ];

    public static function actual(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'nombre' => 'Mi Restaurante',
            'moneda' => 'EUR',
            'simbolo_moneda' => 'EUR',
            'separador_decimales' => ',',
            'separador_miles' => '.',
            'num_decimales' => 2,
        ]);
    }

    public function formatearImporte($importe): string
    {
        $numero = number_format(
            (float) $importe,
            $this->num_decimales,
            $this->separador_decimales,
            $this->separador_miles
        );

        return ($this->posicion_simbolo ?? 'despues') === 'antes'
            ? $this->simbolo_moneda . ' ' . $numero
            : $numero . ' ' . $this->simbolo_moneda;
    }
}
