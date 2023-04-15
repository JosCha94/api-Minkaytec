<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    protected $table = 'solicitudes';

    protected $primaryKey = 'idSolicitud';

    protected $fillable = [
        'ClientePK',
        'servicio',
        'equipo',
        'modo_atencion',
        'descripcion',
        'direccion',
        'fecha',
        'hora',
        'estado',
    ];

    public $timestamps = true;

    // Relación con la tabla 'solicitud_usuario_rol'
    public function SolicitudesUsuarioRol()
    {
        return $this->hasMany(SolicitudUsuarioRol::class, 'idSolicitud', 'idSolicitud');
    }
}
