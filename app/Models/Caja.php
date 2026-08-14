<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $table = 'cajas';
    protected $guarded = ['id'];

    protected $casts = [
        'apertura' => 'datetime',
        'cierre'   => 'datetime',
    ];

    public function user()        { return $this->belongsTo(User::class); }
    public function movimientos() { return $this->hasMany(MovimientoCaja::class); }
    public function comandas()    { return $this->hasMany(Comanda::class); }

    public static function abierta(): ?self
    {
        return static::where('estado','abierta')->latest()->first();
    }
}
