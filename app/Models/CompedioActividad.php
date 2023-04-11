<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompedioActividad extends Model
{
    use HasFactory;

    protected $table = 'compendios_actividades';

    protected $primaryKey = 'idCompendioActividad';

    protected $fillable = [
        'idActividad',
        'idImagen',
        'idCita',
        'hora_inicio',
        'hora_fin',
        'detalle_compendio',
    ];

    public $timestamps = true;

    // Relación con la tabla 'actividades'
    public function Actividad()
    {
        return $this->belongsTo(Actividad::class, 'idActividad', 'idActividad');
    }

    // Relación con la tabla 'imagenes'
    public function Imagen()
    {
        return $this->belongsTo(Imagen::class, 'idImagen', 'idimagen');
    }

    // Relación con la tabla 'citas'
    public function Cita()
    {
        return $this->belongsTo(Cita::class, 'idCita', 'idCita');
    }
}
