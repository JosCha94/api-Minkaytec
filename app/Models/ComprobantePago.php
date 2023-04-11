<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComprobantePago extends Model
{
    use HasFactory;

    protected $table = 'comprobantes_pagos';

    protected $primaryKey = 'idComprobantePago';

    protected $fillable = [
        'idCita',
        'tipo_comprobante',
        'serie_comprobante',
        'nro_comprobante',
        'descripcion',
        'igv',
        'monto_total',
        'razon_social',
        'estado',
    ];

    public $timestamps = true;

    // Relación con la tabla 'citas'
    public function Cita()
    {
        return $this->belongsTo(Cita::class, 'idCita', 'idCita');
    }
}
