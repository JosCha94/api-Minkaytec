<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;
    protected $table = 'roles';

    protected $primaryKey = 'idRol';

    protected $fillable = [
        'nombre',
        'estado'
    ];

    public function Usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'usuario_rol', 'idRol', 'idUsuario')->withPivot('estado')->withTimestamps();
    }
}
