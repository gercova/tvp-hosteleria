<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $guarded = ['id'];
    protected $casts = ['activo' => 'boolean'];

    public function comandas() { return $this->hasMany(Comanda::class); }
    public function reservas() { return $this->hasMany(Reserva::class); }
}
