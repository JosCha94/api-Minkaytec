<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compendio extends Model
{
    use HasFactory;

    protected $table = 'compendios';

    protected $primaryKey = 'idCompendio';

    protected $fillable = [
        'idCita',
        'detalle_compendio',
    ];

    public $timestamps = true;


    // Relación con la tabla 'citas'
    public function Cita()
    {
        return $this->belongsTo(Cita::class, 'idCita', 'idCita');
    }
    // Relación con la tabla de actividades de muchos a muchos
    public function Actividades()
    {
        return $this->hasMany(Actividad::class, 'CompendioPK', 'idCompendio');
    }

}
