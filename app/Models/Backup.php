<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    protected $table = 'backups';
    protected $guarded = ['id'];

    public function user() { return $this->belongsTo(User::class); }

    public function tamanoHumano(): string
    {
        $bytes = (float) $this->tamano;
        $units = ['B','KB','MB','GB'];
        for ($i = 0; $bytes >= 1024 && $i < count($units)-1; $i++) {
            $bytes /= 1024;
        }
        return number_format($bytes, 2) . ' ' . $units[$i];
    }
}
