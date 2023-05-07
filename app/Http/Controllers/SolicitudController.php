<?php

namespace App\Http\Controllers;
use App\Http\Controllers\SolicitudUsuarioRolTecnicoController;
use App\Models\Solicitud;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class SolicitudController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeSolicitud(Request $request)
    {
        try {
            // $services = implode(',', $request->servicio);
          $request->validate([
                'servicios' => 'required',
                'equipo' => 'required',
                'atencion' => 'required|in:remota,domicilio',
                'problema' => 'required',
                'direccion' => 'nullable',
                'fecha' => 'required|date_format:Y-m-d',
                'hora' => 'required|date_format:H:i',
                'tecnico' => 'required',

            ]);


            $services = implode(',', $request->servicios);

            $user_id = Auth::user()->idUsuario;
            $servicios = $services;
            $equipo = $request->equipo;
            $atencion = $request->atencion;
            $problema = $request->problema;
            $direccion = $request->direccion;
            $fecha = $request->fecha;
            $hora = $request->hora;
            $tecnico_id = $request->tecnico;

        
            $result = DB::select('CALL SP_createSolicitud(?, ?, ?, ?, ?, ?, ?, ?, ?, @resp)',
                                    array($user_id, $servicios, $equipo, $atencion, $problema, $direccion, $fecha, $hora, $tecnico_id));
        
            $response = DB::select('SELECT @resp AS respuesta');
            $respuesta = $response[0]->respuesta;
        
            return response()->json([
                'estado' => 1,
                'message' => $respuesta
            ]);
        } catch (Exception $e) {          
            $msj = $e->getMessage();
            return response()->json([
                'estado' => 0,
                // 'message'=>$msj,
                'message' => 'Ocurrio un error y no se ha podido hacer la solicitud, intentelo nuevamente'
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Solicitud  $solicitud
     * @return \Illuminate\Http\Response
     */
    public function showSolicitud()
    {
        try {
            // $usuario = Usuario::join('usuario_rol', 'usuarios.idUsuario', '=', 'usuario_rol.idUsuario')
            //     ->join('roles', 'usuario_rol.idRol', '=', 'roles.idRol')
            //     ->where('roles.nombre', '=', 'Cliente')
            //     ->where('usuarios.idUsuario', '=', Auth::user()->idUsuario)
            //     ->select('usuario_rol.idUsuarioRol')
            //     ->first();

            // // $solicitudes = Solicitud::where('ClientePK', '=', $usuario);

            $sql = "CALL SP_obtenerSolicitud(21,@resp)";
        $solicitudes = DB::select($sql);
        return json_encode($solicitudes);

            return response()->json([
                'estado' => 1,
                'message' => $solicitudes
            ]);
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            return response()->json([
                'estado' => 0,
                // 'message' => 'No se puede mostrar a los tecnicos por ahora',
                'message' => $msj
            ]);
        }
    
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Solicitud  $solicitud
     * @return \Illuminate\Http\Response
     */
    public function edit(Solicitud $solicitud)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Solicitud  $solicitud
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Solicitud $solicitud)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Solicitud  $solicitud
     * @return \Illuminate\Http\Response
     */
    public function destroy(Solicitud $solicitud)
    {
        //
    }
}


