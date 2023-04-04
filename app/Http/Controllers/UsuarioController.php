<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Http\Controllers\UsuarioRolController;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;



class UsuarioController extends Controller
{
    // protected $UserRolController;

    // public function __construct(UsuarioRolController $usuarioRolController)
    // {
    //     $this->UserRolController = $usuarioRolController;
    // }

    public function obtenerUsuarios()
    {
        $usuarios = Usuario::all();
        //         return response()->json([
        //     'usuarios' => $usuarios
        // ]);
        return json_encode($usuarios);
    }

    public function crearUsuario(Request $request, UsuarioRolController $usuarioRolController)
    {
        try {
            DB::beginTransaction();
            if ($request->nombres != null && $request->apellidos != null && $request->tipo_documento != null && $request->numero_documento != null && $request->telefono != null && $request->correo != null && $request->password != null) {

                $request->validate([
                    'nombres' => 'required|regex:([A-Z][a-záéíóúñ]+[\s]?)',
                    'apellidos' => 'required|regex:([A-Z][a-záéíóúñ]+[\s]?)',
                    'tipo_documento' => 'required|in:DNI,CARNET_EXTRANJERIA,RUC',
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

                // $user_id = $usuario->idUsuario;

                $usuarioRolController->store($usuario->idUsuario, 2, $request);
                DB::commit();

                return response()->json([
                    'estado' => 1,
                    'message' => 'Se creo al usuario'
                ], 201);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => 'No se pudo agregar al usuario, complete todos los campos'
                ], 400);
            }
        } catch (Exception $e) {

            DB::rollback();

            $msj = $e->getMessage();
            $code = $e->getCode();

            if ($error = strrpos($msj, 'usuarios_numero_documento_unique') != false) {
                return response()->json([
                    'estado' => 0,
                    'message' => 'Ese numero de documento ya se encuemtra registrado en el sistema'
                ]);
            } elseif ($error = strrpos($msj, 'usuarios_correo_unique') != false) {
                return response()->json([
                    'estado' => 0,
                    'message' => 'Esa dirección de correo ya se encuemtra registrado en el sistema para un usuario'
                ]);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => 'No se ha podido crear al usuario, intentelo mas tarde'
                    // 'message' => $msj
                ]);
            }
        }
    }

    public function loginUsuario(Request $request)
    {
        try {
            $datos = $request->validate([
                'correo' => ['required', 'email'],
                'password' => ['required'],
            ]);

            if (Auth::attempt($datos)) {
                // $user = Auth::user();
                $user = Usuario::where('correo', $request->correo)->first();
                $token = $user->createToken('token')->plainTextToken;
                $cookie = cookie('cookie_token', $token, 60 * 24);
                return response(["token" => $token])->withoutCookie($cookie);
                // return response(Auth::user());

            } else {
                return response('Credenciales del usuario incorrectas');
            }
        } catch (Exception $e) {
            $msj = $e->getMessage();
            return $msj;
        }
    }

    public function crearSolicitud(Request $request)
    {
        try {
            // $datos = $request->validate([
            //     'servicio' => 'required|in:Reparación,Mantenimiento,Instalacion de Programas',
            //     'equipo' => 'required|in:Computadora,LapTop,Tablet,SmartPhone',
            //     'atencion' => 'required|in:Remoto,A domicilio',
            //     'descripcion' => 'required',
            //     'direccion' => 'required',
            //     'fecha_hora' => 'nullable',
            //     'idTecnico' => 'nullable',
            //     'idRolTec' => 'nullable',
            // ]);

            // $services = implode(',', $request->servicio);
            $services = ('Reparacion,Mantenimiento');

            $sql = "INSERT INTO `solicitudes`(`idUser`, `servicio`, `equipo`, `modo_atencion`, `descripcion`, `direccion`, `fecha_hora`,`created_at`, `updated_at`) VALUES ( $request->id,'$services','Laptop','A domicilio','Esta malita','En mi casa','9999-12-31 23:59:59',CURRENT_TIMESTAMP(),CURRENT_TIMESTAMP())";
            $solicitud = DB::select($sql);
            return json_encode('Solicitud creada');
        } catch (Exception $e) {
            $msj = $e->getMessage();
            return json_encode('Ocurrio un error y no se ha podido hacer la solicitud, intentelo nuevamente');
            // return $msj;
        }
    }

    public function obtenerUsuario(Request $request)
    {
        try {

            // $usuario = Usuario::where('idUsuario',  $request->id)->first();
            $usuario = Auth::user();

            return json_encode($usuario);
        } catch (Exception $e) {
            $msj = $e->getMessage();
            return json_encode('No se ha podido cargar los datos, vuelva a intentarlo');
            // return $msj;
        }
    }


    public function updateUsuario(Request $request)
    {
        try {
            $usuario = Usuario::find($request->id);

            if ($request->nombres != null && $request->apellidos != null && $request->tipo_documento != null && $request->numero_documento != null && $request->telefono != null && $request->correo != null) {

                // $request->validate([
                //     'nombres' => 'required|regex:([A-Z][a-záéíóúñ]+[\s]?)',
                //     'apellidos' => 'required|regex:([A-Z][a-záéíóúñ]+[\s]?)',
                //     'tipo_documento' => 'required|in:DNI,CARNET_EXTRANJERIA',
                //     'numero_documento' => 'required|digits_between:8,12',
                //     'telefono' => 'required|digits:9',
                //     'correo' => 'required|email',
                //     'password' => 'required|min:6|max:10|',
                // ]);

                $usuario->nombres = $request->nombres;
                $usuario->apellidos = $request->apellidos;
                $usuario->tipo_documento = $request->tipo_documento;
                $usuario->numero_documento = $request->numero_documento;
                $usuario->telefono = $request->telefono;
                $usuario->correo = $request->correo;
                $usuario->save();

                return response()->json([
                    'estado' => 1,
                    'message' => 'Se actualizo al usuario'
                ], 201);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => 'No se pudo actualizar al usuario, intentelo mas tarde'
                ], 400);
            }
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            if ($error = strrpos($msj, 'numero_documento_UNIQUE') != false) {
                return response()->json([
                    'estado' => 0,
                    'message' => 'Ese numero de documento ya se encuemtra registrado para otro usuario'
                ]);
            } elseif ($error = strrpos($msj, 'correo_UNIQUE') != false) {
                return response()->json([
                    'estado' => 0,
                    'message' => 'Esa dirección de correo ya se encuemtra registrado en el sistema para otro usuario'
                ]);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => $msj
                ]);
            }
        }
    }

    public function updatePassUsuario(Request $request)
    {
        try {
            $usuario = Usuario::find($request->id);
            $request->validate([

                'contraseña_old' => 'required',
                'contraseña' => ['required', 'confirmed',],
                'contraseña_confirmation' => 'required',
                // 'Confirmar_cambio' => 'required',
            ]);

            if (Hash::check($request->contraseña_old, $usuario->password)) {

                $usuario->update(['password' => Hash::make($request->contraseña)]);

                return response()->json([
                    'estado' => 1,
                    'message' => 'Se actualizo la contraseña del usuario'
                ], 201);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => 'No se pudo actualizar la contraseña, intentelo mas tarde'
                ], 400);
            }
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            return response()->json([
                'estado' => 0,
                'message' => $msj
            ]);
        }
    }

    public function logoutUsuario(Request $request)
    {
        try {
            // Auth::user()->tokens()->where('id', $request->user()->currentAccessToken()->id)->delete();

            Auth::logout();
            $cookie = Cookie::forget('cookie_token');

            return response()->json([
                'estado' => 1,
                'message' => 'se borro'
            ], 201);
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            return response()->json([
                'estado' => 0,
                'message' => $msj
            ]);
        }
    }
}
