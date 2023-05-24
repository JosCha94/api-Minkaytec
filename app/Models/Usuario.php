<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// use Illuminate\Database\Eloquent\Model;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'usuarios';
    protected $primaryKey = 'idUsuario';

    protected $fillable = [
        'nombres',
        'apellidos',
        'tipo_documento',
        'numero_documento',
        'telefono',
        'correo',
        'password',
        'estado',
        'ocupado',
    ];

    protected $hidden = [
        'password', 'remember_token', 'created_at','updated_at'
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function Roles()
    {
        return $this->belongsToMany(Rol::class, 'usuario_rol', 'idUsuario', 'idRol')->withPivot('estado')->withTimestamps();
    }
    //Funcion para sacar un rol en especifico de un usuario en especifico
    public function RolUsuario($rol, $idUsuario)
    {
        try {
            $usuariorol=$this->with(['roles' => function ($query) use ($rol) {
                $query->where('nombre', $rol);
            }])->findOrFail($idUsuario);
            return $usuariorol;
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e){
            return 'El Usuario no existe';
        }
    }
}
