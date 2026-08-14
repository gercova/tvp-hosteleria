<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';
    protected $guarded = ['id'];

    protected $casts = ['fecha_hora' => 'datetime'];

    public function mesa()    { return $this->belongsTo(Mesa::class); }
    public function cliente() { return $this->belongsTo(Cliente::class); }
}
