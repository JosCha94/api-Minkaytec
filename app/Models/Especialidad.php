<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    use HasFactory;

    protected $table = 'especialidades';
    protected $primaryKey = 'idEspecialidad';
    protected $fillable = [
        'nombreEspecialidad',
        'detalleEspecialidad',
        'estado'
    ];

    public function UsuarioRoles()
    {
        return $this->belongsToMany(UsuarioRol::class, 'usuario_rol_especialidad', 'idEspecialidad', 'UsuarioRolPk')
            ->withPivot('estado')
            ->withTimestamps();
    }
}
