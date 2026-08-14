<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comanda extends Model
{
    protected $table = 'comandas';
    protected $guarded = ['id'];

    protected $casts = [
        'apertura' => 'datetime',
        'cierre'   => 'datetime',
    ];

    public function mesa()    { return $this->belongsTo(Mesa::class); }
    public function user()    { return $this->belongsTo(User::class); }
    public function cliente() { return $this->belongsTo(Cliente::class); }
    public function caja()    { return $this->belongsTo(Caja::class); }
    public function items()   { return $this->hasMany(ComandaItem::class); }

    public function recalcular(): void
    {
        $subtotal = 0; $iva = 0;
        foreach ($this->items as $item) {
            $base = $item->cantidad * $item->precio_unitario;
            $base -= $base * ($item->descuento / 100);
            $subtotal += $base;
            $iva      += $base * ($item->iva / 100);
        }
        $this->subtotal = round($subtotal, 2);
        $this->iva_total = round($iva, 2);
        $this->total = round($subtotal + $iva + $this->servicio - $this->descuento, 2);
        $this->save();
    }

    public static function nuevoNumero(): string
    {
        $fecha = now()->format('Ymd');
        $last  = static::whereDate('created_at', now())->count() + 1;
        return $fecha . '-' . str_pad((string) $last, 4, '0', STR_PAD_LEFT);
    }
}
