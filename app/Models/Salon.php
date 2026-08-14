<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salon extends Model
{
    protected $table = 'salones';
    protected $guarded = ['id'];
    protected $casts = ['activo' => 'boolean'];

    public function mesas() { return $this->hasMany(Mesa::class); }
}
