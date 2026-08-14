<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $guarded = ['id'];

    protected $casts = [
        'controla_stock' => 'boolean',
        'enviar_cocina'  => 'boolean',
        'disponible'     => 'boolean',
        'destacado'      => 'boolean',
        'alergenos'      => 'array',
        'precio'         => 'decimal:2',
        'precio_compra'  => 'decimal:2',
        'iva'            => 'decimal:2',
        'stock'          => 'decimal:2',
        'stock_minimo'   => 'decimal:2',
    ];

    public function categoria()        { return $this->belongsTo(Categoria::class); }
    public function proveedor()        { return $this->belongsTo(Proveedor::class); }
    public function movimientosStock() { return $this->hasMany(MovimientoStock::class); }

    public function stockBajo(): bool
    {
        return $this->controla_stock && $this->stock <= $this->stock_minimo;
    }
}
