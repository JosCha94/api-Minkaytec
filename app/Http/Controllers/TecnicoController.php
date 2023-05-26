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
                ->where('roles.nombre', '=', 'Tecnico')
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

    public function loginUsuarioTecAdmin(Request $request)
    {
        try {
            $datos = $request->validate([
                'correo' => ['required', 'email'],
                'password' => ['required'],
            ]);

            if (Auth::attempt($datos)) {
                $roles = Auth::user()->roles->pluck('nombre')->toArray();
                if (Auth::user()->estado != 1) {
                    Auth::logout();
                    return response()->json([
                        'estado' => 0,
                        'message' => 'El usuario no esta activo'
                    ]);
                } elseif (in_array("Tecnico", $roles) || in_array("Administrador", $roles) ) {
                    $user = Usuario::find(Auth::user()->idUsuario);
                    $expira = now();
                    $expira->modify('+4 hours');
                    $token = $user->createToken('token', ['read', 'create'], $expira)->plainTextToken;
                } else {
                    Auth::logout();
                    return response()->json([
                        'estado' => 0,
                        'message' => 'El usuario no tiene permiso para acceder aqui'
                    ]);
                }
                return response()->json([
                    "token" => $token,
                    'estado' => 1,
                    'message' => Auth::user()->nombres.' '.Auth::user()->apellidos 
                ]);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => 'Credenciales del usuario incorrectas'
                ]);
            }
        } catch (Exception $e) {
            $msj = $e->getMessage();
            return $msj;
        }
    }
}
