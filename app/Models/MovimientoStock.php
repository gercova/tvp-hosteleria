<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoStock extends Model
{
    protected $table = 'movimientos_stock';
    protected $guarded = ['id'];

    public function producto() { return $this->belongsTo(Producto::class); }
    public function user()     { return $this->belongsTo(User::class); }
}
