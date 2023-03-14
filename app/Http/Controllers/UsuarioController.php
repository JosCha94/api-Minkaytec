<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function obtenerUsuarios()
    {
        $usuarios = Usuario::all();
        //         return response()->json([
        //     'usuarios' => $usuarios
        // ]);
        return json_encode($usuarios);
    }

    public function crearUsuario(Request $request)
    {
        try {
            if ($request->nombres != null && $request->apellidos != null && $request->tipo_documento != null && $request->numero_documento != null && $request->telefono != null && $request->correo != null && $request->password != null) {

                $request->validate([
                    'nombres' => 'required|regex:([A-Z][a-záéíóúñ]+[\s]?)',
                    'apellidos' => 'required|regex:([A-Z][a-záéíóúñ]+[\s]?)',
                    'tipo_documento' => 'required|in:DNI,CARNET_EXTRANJERIA',
                    'numero_documento' => 'required|digits_between:8,12',
                    'telefono' => 'required|digits:9',
                    'correo' => 'required|email',
                    'password' => 'required|min:6|max:10|',
                ]);

                $usuario = new Usuario;
                $usuario->nombres = $request->nombres;
                $usuario->apellidos = $request->apellidos;
                $usuario->tipo_documento = $request->tipo_documento;
                $usuario->numero_documento = $request->numero_documento;
                $usuario->telefono = $request->telefono;
                $usuario->correo = $request->correo;
                $usuario->password = Hash::make($request->password);
                $usuario->save();

                return response()->json([
                    'estado' => 1,
                    'message' => 'Se agrego al usuario'
                ], 201);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => 'No se pudo agregar al usuario, complete todos los campos'
                ], 201);
            }
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            if ($error = strrpos($msj, 'numero_documento_UNIQUE') != false) {
                return response()->json([
                    'estado' => 0,
                    'message' => 'Ese numero de documento ya se encuemtra registrado en el sistema'
                ]);
            } elseif ($error = strrpos($msj, 'correo_UNIQUE') != false) {
                return response()->json([
                    'estado' => 0,
                    'message' => 'Esa dirección de correo ya se encuemtra registrado en el sistema para un usuario'
                ]);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => $msj
                ]);
            }
        }
    }

    public function loginUsuario(Request $request)
    {
        $datos = $request->validate([
            'correo' => ['required|email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($datos)) {
            $user = Auth::user();
        }
    }
}
