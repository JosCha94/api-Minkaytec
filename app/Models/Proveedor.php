<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    protected $primaryKey = 'idProveedor';
    protected $fillable = [
        'nro_ruc',
        'razon_social',
        'correo',
        'telefono',
        'estado'
    ];

    public function Entradas()
    {
        return $this->hasMany(Entrada::class, 'idProveedor');
    }
}
