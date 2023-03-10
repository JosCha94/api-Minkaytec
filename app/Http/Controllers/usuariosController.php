<?php

namespace App\Http\Controllers;

use App\Models\Usuarios;
use Illuminate\Http\Request;
use Exception;

class usuariosController extends Controller
{
    public function obtenerUsuarios()
    {
        $usuarios = Usuarios::all();
        //         return response()->json([
        //     'usuarios' => $usuarios
        // ]);
        return json_encode($usuarios);
    }

    public function crearUsuario(Request $request)
    {
        try {
            if ($request->nombres != null && $request->apellidos != null && $request->tipo_documento != null && $request->numero_documento != null && $request->telefono != null && $request->correo != null && $request->password != null) {

                $usuario = new Usuarios;
                $usuario->nombres = $request->nombres;
                $usuario->apellidos = $request->apellidos;
                $usuario->tipo_documento = $request->tipo_documento;
                $usuario->numero_documento = $request->numero_documento;
                $usuario->telefono = $request->telefono;
                $usuario->correo = $request->correo;
                $usuario->password = $request->password;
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
            return response()->json($msj);
        }
    }
}
