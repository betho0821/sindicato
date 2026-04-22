<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agremiado extends Model
{
    protected $fillable = [
        'numero_control',
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'fecha_nacimiento',
        'curp',
        'rfc',
        'expediente_juridico',
        'numero_expediente',
        'dependencia_id'
    ];

    public function dependencia()
    {
        return $this->belongsTo(\App\Models\Dependencia::class);
    }
    public function cuotas()
    {
        return $this->hasMany(\App\Models\Cuota::class);
    }
    public function show($id)
    {
        $agremiado = \App\Models\Agremiado::with('dependencia', 'cuotas')->findOrFail($id);

        $total = $agremiado->cuotas->sum('cantidad');

        return view('agremiados.show', compact('agremiado', 'total'));
    }
}
