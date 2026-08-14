<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $table = 'mesas';
    protected $guarded = ['id'];
    protected $casts = ['activa' => 'boolean'];

    public function salon()    { return $this->belongsTo(Salon::class); }
    public function comandas() { return $this->hasMany(Comanda::class); }
    public function comandaActiva() {
        return $this->hasOne(Comanda::class)->whereNotIn('estado', ['cobrada','cancelada']);
    }

    public function colorEstado(): string
    {
        return match($this->estado) {
            'libre'         => '#10b981',
            'ocupada'       => '#ef4444',
            'reservada'     => '#f59e0b',
            'cuenta'        => '#3b82f6',
            'fuera_servicio'=> '#6b7280',
            default         => '#9ca3af',
        };
    }
}
