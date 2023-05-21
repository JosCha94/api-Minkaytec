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
        // $usuarios = Usuario::all();
        // //         return response()->json([
        // //     'usuarios' => $usuarios
        // // ]);
        $sql = "CALL SP_Usuarios";
        $usuarios = DB::select($sql);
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

                $usuarioRolController->storeUsrRol($request, $usuario->idUsuario, 2);
                DB::commit();

                return response()->json([
                    'estado' => 1,
                    'message' => 'Se creo al usuario'
                ]);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => 'No se pudo agregar al usuario, complete todos los campos'
                ]);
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
                    // 'message' => 'No se ha podido crear al usuario, intentelo mas tarde'
                    'message' => $msj
                ]);
            }
        }
    }

    // SESION USER

    public function loginUsuario(Request $request)
    {
        try {
            $datos = $request->validate([
                'correo' => ['required', 'email'],
                'password' => ['required'],
            ]);

            // if (Auth::attempt($datos)) {
            //     // $user = Auth::user();
            //     if (Auth::user()->estado != 1) {
            //         Auth::logout();
            //         return json_encode('El usuario no esta activo');
            //     } else {
            //         // $user = Usuario::where('idUsuario', Auth::user()->idUsuario)->first();
            //         $user = Usuario::find(Auth::user()->idUsuario);
            //         $expira = now();
            //         $expira->modify('+4 hours');
            //         $token = $user->createToken('token', ['read', 'create'], $expira)->plainTextToken;

            //         // $cookie = cookie('cookie_minkaytec', $token, 60 * 24);
            //         // return response(["token" => $token])->withoutCookie($cookie);
            //         return response()->json([
            //             "token" => $token,
            //             'estado' => $user,
            //             'message' => 'Bienvenido'
            //         ]);
            //     }
            // } else {
            //     // return response('Credenciales del usuario incorrectas');
            //     return response()->json([
            //         'estado' => 0,
            //         'message' => 'Credenciales del usuario incorrectas'
            //     ]);
            // }
            
            $user = Usuario::join('usuario_rol', 'usuarios.idUsuario', '=', 'usuario_rol.idUsuario')
                ->join('roles', 'usuario_rol.idRol', '=', 'roles.idRol')
                ->where('usuarios.correo', $datos['correo'])
                ->where('usuarios.estado', 1)
                ->where(function ($query) {
                    $query->Where(function ($q) {
                        $q->where('roles.nombre', 'Cliente')
                            ->where('usuario_rol.estado', 1);
                    });
                })
                ->select('usuarios.idUsuario', 'usuarios.password', 'usuario_rol.idUsuarioRol as Cliente')
                ->first();

            if (!$user || !Hash::check($datos['password'], $user->password)) {
                return json_encode('Credenciales del usuario incorrectas o el usuario no tiene permisos para acceder');
            } else {

                $expira = now();
                $expira->modify('+4 hours');
                $token = $user->createToken('token', ['read', 'create'], $expira);

                $token->accessToken->idUsuarioRol = $user->idUsuarioRol; // Agregar idUsuarioRol al token
            
                $tokenString = $token->plainTextToken;

                return response()->json([
                    "token" => $tokenString,
                    'estado' => 1,
                    'message' => 'Bienvenido'
                ]);
            }
        } catch (Exception $e) {
            $msj = $e->getMessage();
            return $msj;
        }
    }

    public function logoutUsuario(Request $request)
    {
        try {
            // $request->user()->tokens()->where('id', $request->user()->currentAccessToken()->id)->delete();
            $request->user()->currentAccessToken()->delete();
            // $request->user()->tokens()->delete();
            // Auth::logout();
            // $cookie = Cookie::forget('cookie_minkaytec');


            return response()->json([
                'estado' => 1,
                'message' => 'CHau'
            ]);
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            return response()->json([
                'estado' => 0,
                'message' => $msj
            ]);
        }
    }


    public function showUsuario(Request $request)
    {
        // try {

        //     // $usuario = Usuario::find(Auth::user()->idUsuario);
        //     $usuario = Auth::user();
        //     $idUsuarioRol = $usuario->accessToken->idUsuarioRol;
 
        //     return response()->json([
        //         'estado' => 1,
        //         'message' => $usuario,
        //         'id'=> $idUsuarioRol
        //     ]);
        // } catch (Exception $e) {
        //     $msj = $e->getMessage();
        //     // return $msj;
        //     return response()->json([
        //         'estado' => 1,
        //         'message' => $msj,
        //         // 'message' => 'No se ha podido cargar los datos, vuelva a intentarlo',
                
        //     ]);
        // }
        try {
            $user = Auth::user();
            $idUsuarioRol = $user->accessToken->idUsuarioRol; // Accede al idUsuarioRol desde el token
            
            // Accede a los demás datos del usuario
            $idUsuario = $user->idUsuario;
            $nombre = $user->nombre;
            $email = $user->email;
            // ... accede a otras propiedades según tus necesidades
    
            return response()->json([
                'estado' => 1,
                'data' => [
                    'idUsuarioRol' => $idUsuarioRol,
                    'idUsuario' => $idUsuario,
                    'nombre' => $nombre,
                    'email' => $email,
                    // ... incluye otros datos que deseas mostrar
                ],
            ]);
        } catch (Exception $e) {
            $msj = $e->getMessage();
            return response()->json([
                'estado' => 0,
                'mensaje' => $msj,
            ]);
        }
    }


    public function updateUsuario(Request $request)
    {
        try {

            if ($request->nombres != null && $request->apellidos != null && $request->tipo_documento != null && $request->numero_documento != null && $request->telefono != null && $request->correo != null) {

                $request->validate([
                    'nombres' => 'required|regex:([A-Z][a-záéíóúñ]+[\s]?)',
                    'apellidos' => 'required|regex:([A-Z][a-záéíóúñ]+[\s]?)',
                    'tipo_documento' => 'required|in:DNI,CARNET_EXTRANJERIA',
                    'numero_documento' => 'required|digits_between:8,12',
                    'telefono' => 'required|digits:9',
                    'correo' => 'required|email',

                ]);

                $usuario = Usuario::find(Auth::user()->idUsuario);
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

            if ($error = strrpos($msj, 'usuarios_numero_documento_unique') != false) {
                return response()->json([
                    'estado' => 0,
                    'message' => 'Ese numero de documento ya se encuemtra registrado para otro usuario'
                ]);
            } elseif ($error = strrpos($msj, 'usuarios_correo_unique') != false) {
                return response()->json([
                    'estado' => 0,
                    'message' => 'Esa dirección de correo ya se encuemtra registrado en el sistema para otro usuario'
                ]);
            } else {
                return response()->json([
                    'estado' => 0,
                    // 'message'=>'No se ha podido actualizar al usuario'
                    'message' => $msj
                ]);
            }
        }
    }

    public function updatePassUsuario(Request $request)
    {
        try {
            $usuario = Usuario::find(Auth::user()->idUsuario);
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
                    'message' => 'La contraseña antigua no es la correcta'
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

}
