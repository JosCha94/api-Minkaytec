<?php

namespace App\Http\Controllers;

use App\Models\SolicitudUsuarioRolTecnico;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;

class SolicitudUsuarioRolTecnicoController extends Controller
{
    // /**
    //  * Display a listing of the resource.
    //  *
    //  * @return \Illuminate\Http\Response
    //  */
    // public function index()
    // {
    //     //
    // }

    // /**
    //  * Show the form for creating a new resource.
    //  *
    //  * @return \Illuminate\Http\Response
    //  */
    // public function create()
    // {
    //     //
    // }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $solicitud_id = null, $tecnico_pk = null)
    {
        try {
            if ($request->solicitud != '' && $request->tecnico != '') {
                $solicitudID = $request->solicitud;
                $tecnicoPK = $request->tecnico;
            
                $result = DB::select('CALL SP_createSolicitudTecnico(?, ?, @resp)',
                                        array($solicitudID, $tecnicoPK));
                
            $response = DB::select('SELECT @resp AS respuesta');
            $respuesta = $response[0]->respuesta;
        
            return json_encode($respuesta);
            } else {
                return response()->json([
                    'estado' => 0,
                    'message' => 'No se pudo agregar solicitud al tecnico'
                ], 400);
            }
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();
            return response()->json([
                'estado' => 0,
                // 'message' => $msj
                'message' => 'No se pudo completar la operacion'
            ]);
        }
    }

    // /**
    //  * Display the specified resource.
    //  *
    //  * @param  \App\Models\SolicitudUsuarioRolTecnico  $solicitudUsuarioRolTecnico
    //  * @return \Illuminate\Http\Response
    //  */
    // public function show(SolicitudUsuarioRolTecnico $solicitudUsuarioRolTecnico)
    // {
    //     //
    // }

    // /**
    //  * Show the form for editing the specified resource.
    //  *
    //  * @param  \App\Models\SolicitudUsuarioRolTecnico  $solicitudUsuarioRolTecnico
    //  * @return \Illuminate\Http\Response
    //  */
    // public function edit(SolicitudUsuarioRolTecnico $solicitudUsuarioRolTecnico)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SolicitudUsuarioRolTecnico  $solicitudUsuarioRolTecnico
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $soliUsrRol_id = null, $estado = null)
    {
        try {
            // if ($request->$soliUsrRol_id != '' && $request->estado != '') {
                $request->validate([
                    'soliUsrRol_id' => 'required',
                    'estado' => 'required',
                    'obs' => 'nullable',
                ]);


                $soliUsrRol = $request->soliUsrRol_id;
                $estado = $request->estado;
                $obs = $request->obs;
                $result = DB::select('CALL SP_updateSolicitudTecnico(?, ?, ?, @resp)',
                                        array($soliUsrRol, $estado, $obs));
                
            $response = DB::select('SELECT @resp AS respuesta');
            $respuesta = $response[0]->respuesta;
        
            return json_encode($respuesta);
            // } else {
            //     return response()->json([
            //         'estado' => 0,
            //         'message' => 'Datos incompletos'
            //     ], 400);
            // }
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();
            return response()->json([
                'estado' => 0,
                'message' => $msj
                // 'message' => 'No se pudo completar la operacion'
            ]);
        }
    }

    // /**
    //  * Remove the specified resource from storage.
    //  *
    //  * @param  \App\Models\SolicitudUsuarioRolTecnico  $solicitudUsuarioRolTecnico
    //  * @return \Illuminate\Http\Response
    //  */
    // public function destroy(SolicitudUsuarioRolTecnico $solicitudUsuarioRolTecnico)
    // {
    //     //
    // }
}
