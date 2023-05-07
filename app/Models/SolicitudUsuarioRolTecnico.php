<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudUsuarioRolTecnico extends Model
{
    use HasFactory;

    protected $table = 'solicitud_usuario_rol_tecnico';
    protected $primaryKey = 'idSoliUsrRol';

    protected $fillable = [
        'idSolicitud',
        'TecnicoPK',
        'estado',
        'observaciones',


    ];

    public $timestamps = true;

    // Relación con la tabla 'solicitudes'
    public function Solicitud()
    {
        return $this->belongsTo(Solicitud::class, 'idSolicitud', 'idSolicitud');
    }

    // Relación con la tabla 'citas'
    public function Citas()
    {
        return $this->hasMany(Cita::class, 'idSolicitudUsrRol', 'idSoliUsrRol');
    }

    public function Tecnico()
    {
        return $this->belongsTo(Usuario::class, 'TecnicoPK', 'idUsuario');
    }
}
