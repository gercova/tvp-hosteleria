<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','rol','pin','activo','avatar',
    ];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo'   => 'boolean',
        ];
    }

    public function comandas() { return $this->hasMany(Comanda::class); }
    public function cajas()    { return $this->hasMany(Caja::class); }

    public function esAdmin(): bool   { return $this->rol === 'admin'; }
    public function esGerente(): bool { return in_array($this->rol, ['admin','gerente']); }
}
