<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $primaryKey = 'idCita';

    protected $fillable = [
        'idSolicitudUsrRol',
        'fecha_cita',
        'hora_inicio',
        'hora_fin',
        'estado',
        'idCitaAnterior',
        'Observaciones',
    ];

    public $timestamps = true;

    // Relación con la tabla 'solicitud_usuario_rol'
    public function SolicitudUsuarioRol()
    {
        return $this->belongsTo(SolicitudUsuarioRol::class, 'idSolicitudUsrRol', 'idSoliUsrRol');
    }

    // Relación con la tabla 'compendios_actividades'
    public function CompendiosActividades()
    {
        return $this->hasMany(CompedioActividad::class, 'idCita', 'idCita');
    }

    public function ComprobantesdePagos()
    {
        return $this->hasMany(ComprobantePago::class, 'idCita', 'idCita');
    }

    // Relación muchos a muchos con la tabla 'servicios'
    public function Servicios()
    {
        return $this->belongsToMany(Servicio::class, 'cita_servicio', 'idCita', 'idServicio')
            ->withPivot('precio_real')
            ->withTimestamps();
    }

    public function DetalleCitaRepuesto(){
        return $this->belongsToMany(Repuesto::class, 'detalle_cita_respuestos','idRepuesto', 'idCita');
    }

}
