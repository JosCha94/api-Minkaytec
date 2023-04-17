<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repuesto extends Model
{
    use HasFactory;

    protected $primaryKey = 'idRepuesto';
    protected $fillable = [
        'numero_serie',
        'modelo',
        'nombre',
        'precio',
        'stock'
    ];

    public function RepuestosEntrada()
    {
        return $this->hasMany(RepuestoEntrada::class, 'idRepuesto');
    }

    public function DetalleCitaRepuesto(){
        return $this->belongsToMany(Cita::class, 'repuestos','idRepuesto', 'idCita');
    }
}
