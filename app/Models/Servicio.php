<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $table = 'servicios';

    protected $primaryKey = 'idServicio';

    protected $fillable = [
        'nombre_servicio',
        'detalle_servicio',
        'tiempo_aprox',
        'precio_servicio',
    ];

    public $timestamps = true;

    // Relación muchos a muchos con la tabla 'citas'
    public function Citas()
    {
        return $this->belongsToMany(Cita::class, 'cita_servicio', 'idServicio', 'idCita')
            ->withPivot('precio_real')
            ->withTimestamps();
    }

}
