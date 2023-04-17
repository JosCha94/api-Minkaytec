<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devolucion extends Model
{
    use HasFactory;

    protected $primaryKey = 'idDevolucion';
    protected $fillable = [
        'fecha',
        'motivo',
        'cantidad'
    ];

    public function RepuestosEntrada()
    {
        return $this->belongsToMany(RepuestoEntrada::class, 'repuesto_entrada_devolucion', 'idDevolucion', 'idRepuEntrada')
            ->withTimestamps();
    }
}
