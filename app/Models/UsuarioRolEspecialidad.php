<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsuarioRolEspecialidad extends Model
{
    use HasFactory;

    protected $table = 'usuario_rol_especialidad';
    protected $primaryKey = ['UsuarioRolPk', 'idEspecialidad'];

    protected $guarded = [];

    public function UsuarioRol()
    {
        return $this->belongsTo(UsuarioRol::class, 'UsuarioRolPk');
    }

    public function Especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'idEspecialidad');
    }
}
