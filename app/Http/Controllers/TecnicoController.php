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
        
            $user = Usuario::join('usuario_rol', 'usuarios.idUsuario', '=', 'usuario_rol.idUsuario')
                ->join('roles', 'usuario_rol.idRol', '=', 'roles.idRol')
                ->where('usuarios.correo', $datos['correo'])
                ->where('usuarios.estado', 1)
                ->where(function ($query) {
                    $query->where(function ($q) {
                        $q->where('roles.nombre', 'tecnico')
                            ->where('usuario_rol.estado', 1);
                    })->orWhere(function ($q) {
                        $q->where('roles.nombre', 'Cliente')
                            ->where('usuario_rol.estado', 1);
                    });
                })
                ->select('usuarios.idUsuario', 'usuarios.password', 'usuario_rol.idUsuarioRol')
                ->first();
        
            if (!$user || !Hash::check($datos['password'], $user->password)) {
                return json_encode('Credenciales del usuario incorrectas o el usuario no tiene permisos para acceder');
            } else {

                // $user = Usuario::find(Auth::user()->idUsuario);
                    $expira = now();
                    $expira->modify('+4 hours');
                    $token = $user->createToken('token', ['read', 'create'], $expira)->plainTextToken;

                return response()->json([
                    "token" => $token,
                    'estado' => 1,
                    'message' => 'Bienvenido'
                ]);
            }
        } catch (Exception $e) {
            $msj = $e->getMessage();
            return $msj;
        }
    }
}
