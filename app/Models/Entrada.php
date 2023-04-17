<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrada extends Model
{
    use HasFactory;

    protected $primaryKey = 'idEntrada';
    protected $fillable = [
        'idProveedor',
        'cantidad',
        'monto',
        'serie_factura',
        'nro_factura',
        'fecha_registro',
        'fecha_factura'
    ];

    public function Proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'idProveedor');
    }

    public function RepuestosEntrada()
    {
        return $this->hasMany(RepuestoEntrada::class, 'idEntrada');
    }
}
