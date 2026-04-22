<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuota extends Model
{
    protected $fillable = [
        'tipo',
        'cantidad',
        'fecha_pago',
        'agremiado_id'
    ];

    public function agremiado()
    {
        return $this->belongsTo(\App\Models\Agremiado::class);
    }
}
