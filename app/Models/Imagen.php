<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imagen extends Model
{
    use HasFactory;

    protected $table = 'imagenes';

    protected $primaryKey = 'idImagen';

    protected $fillable = [
        'imagen_url',
        'thumbnail_url',
        'ActividadPK'
    ];

    public $timestamps = true;

    // Relación con la tabla 'compendios_actividades'
    public function Actividad()
    {
        return $this->belongsTo(Actividad::class, 'ActividadPK', 'idActividad');
    }
}
