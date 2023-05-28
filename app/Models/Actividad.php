<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    use HasFactory;

    protected $table = 'actividades';

    protected $primaryKey = 'idActividad';

    protected $fillable = [
        'CompendioPK',
        'nombre',
        'descripcion',
        'hora_inicio',
        'hora_fin'
    ];

    public $timestamps = true;

    public function Compendio()
    {
        return $this->belongsTo(Compendio::class, 'CompendioPK', 'idCompendio');
    }
    public function Imagenes(){
        return $this->hasMany(Imagen::class, 'ActividadPK', 'idActividad');
    }
}
