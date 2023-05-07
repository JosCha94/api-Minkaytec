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
    public function showTecnicos()
    {
        try {
            $usuarios = Usuario::join('usuario_rol', 'usuarios.idUsuario', '=', 'usuario_rol.idUsuario')
                ->join('roles', 'usuario_rol.idRol', '=', 'roles.idRol')
                ->where('roles.nombre', '=', 'tecnico')
                ->where('usuarios.ocupado', '=', 0)
                ->select('usuarios.nombres', 'usuarios.apellidos', 'usuario_rol.idUsuarioRol')
                ->get();
            return response()->json([
                'estado' => 1,
                'message' => $usuarios
            ]);
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            return response()->json([
                'estado' => 0,
                'message' => 'No se puede mostrar a los tecnicos por ahora',
                // 'message' => $msj
            ]);
        }
    }
}
