<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\DB;

class TecnicoController extends Controller
{
    public function obtenerTecnicos()
    {
        // $sql = "SELECT us.nombres, us.apellidos, ur.idUsuarioRol FROM usuarios as us JOIN usuario_rol as ur on us.idUsuario = ur.idUsuario JOIN roles as ro on ur.idRol = ro.idRol WHERE ro.nombre ='tecnico' AND us.ocupado = 0";
        // $tecnico = DB::select($sql);
        // return json_encode($tecnico);

        $usuarios = Usuario::join('usuario_rol', 'usuarios.idUsuario', '=', 'usuario_rol.idUsuario')
        ->join('roles', 'usuario_rol.idRol', '=', 'roles.idRol')
        ->where('roles.nombre', '=', 'tecnico')
        ->where('usuarios.ocupado', '=', 0)
        ->select('usuarios.nombres', 'usuarios.apellidos', 'usuario_rol.idUsuarioRol')
        ->get();
        return json_encode($usuarios);
    }

}
