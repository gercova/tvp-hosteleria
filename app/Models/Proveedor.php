<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $guarded = ['id'];
    protected $casts = ['activo' => 'boolean'];

    public function productos() { return $this->hasMany(Producto::class); }
}
