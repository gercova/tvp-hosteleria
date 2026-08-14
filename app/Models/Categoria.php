<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $guarded = ['id'];
    protected $casts = [
        'activa' => 'boolean',
        'enviar_cocina' => 'boolean',
    ];

    public function productos() { return $this->hasMany(Producto::class); }
}
