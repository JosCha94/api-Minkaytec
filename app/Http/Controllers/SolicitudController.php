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
        $estado = 0;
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


            $result = DB::select(
                'CALL SP_createSolicitud(?, ?, ?, ?, ?, ?, ?, ?, ?, @resp)',
                array($user_id, $servicios, $equipo, $atencion, $problema, $direccion, $fecha, $hora, $tecnico_id)
            );

            $response = DB::select('SELECT @resp AS respuesta');
            $msj = $response[0]->respuesta;
            $estado = 1;
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $msj = 'Ocurrio un error y no se ha podido hacer la solicitud, intentelo nuevamente';
        }

        return response()->json([
            'estado' => $estado,
            'message' => $msj,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Solicitud  $solicitud
     * @return \Illuminate\Http\Response
     */
    public function showSolicitudes()
    {
        $estado = 0;
        try {
            $usuario = Auth::user()->idUsuario;

            $sql = "CALL SP_obtenerSolicitud($usuario,@resp)";
            $msj = DB::select($sql);
            $estado = 1;
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();
        }
        return response()->json([
            'estado' => $estado,
            'message' => $msj
        ]);
    }

    public function showSolicitudesTecnico()
    {
        $estado = 0;
        try {
            $tecnico = Auth::user()->roles->where('nombre', 'Tecnico')->pluck('pivot.idUsuarioRol');;

            $msj = Solicitud::join('solicitud_usuario_rol_tecnico', 'solicitudes.idSolicitud', '=', 'solicitud_usuario_rol_tecnico.idSolicitud')
                ->where('solicitud_usuario_rol_tecnico.TecnicoPK', '=', $tecnico[0])
                ->where('solicitud_usuario_rol_tecnico.estado', '!=', 'Aceptada')
                ->select('*')
                ->get();
            $estado = 1;

        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();
            // $msj = 'No se puede mostrar a las solicitudes pot ahora';
        }

        return response()->json([
            'estado' => $estado,
            'message' => $msj
        ]);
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
