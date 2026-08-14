<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComandaItem extends Model
{
    protected $table = 'comanda_items';
    protected $guarded = ['id'];

    protected $casts = [
        'enviado_at' => 'datetime',
        'listo_at'   => 'datetime',
        'servido_at' => 'datetime',
    ];

    public function comanda()  { return $this->belongsTo(Comanda::class); }
    public function producto() { return $this->belongsTo(Producto::class); }
}
