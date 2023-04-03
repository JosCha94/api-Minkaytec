<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class UsuarioRol extends Pivot
{
    use HasFactory;

    protected $table = 'usuario_rol';
    protected $primaryKey = 'idUsuarioRol';

    protected $fillable = ['idUsuario', 'idRol', 'estado'];

    public function Usuario()
    {
        return $this->belongsTo(Usuario::class, 'idUsuario');
    }

    public function Rol()
    {
        return $this->belongsTo(Rol::class, 'idRol');
    }

    public function Especialidades()
    {
        return $this->belongsToMany(Especialidad::class, 'usuario_rol_especialidad', 'UsuarioRolPk', 'idEspecialidad')
            ->withPivot('estado')
            ->withTimestamps();
    }
}
