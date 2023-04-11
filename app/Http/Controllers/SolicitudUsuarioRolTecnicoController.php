<?php

namespace App\Http\Controllers;

use App\Models\SolicitudUsuarioRolTecnico;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;

class SolicitudUsuarioRolTecnicoController extends Controller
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
    public function store(Request $request, $solicitud_id = null, $tecnico_pk = null)
    {
        try {
            if ($solicitud_id != null && $tecnico_pk != null) {
                // $SoliUsrRol = SolicitudUsuarioRolTecnico::create([
                //     'idSolicitud' => $solicitud_id,
                //     'TecnicoPK' => $tecnico_pk,
                // ]);
                $sql = "INSERT INTO `solicitud_usuario_rol_tecnico`(`idSolicitud`, `TecnicoPK`)                 
                VALUES ($solicitud_id,$tecnico_pk)";
                $solicitud = DB::select($sql);
                return response()->json([
                    'estado' => 1,
                    'message' => 'Se agrego solicitud al tecnico'
                ], 201);
            } elseif ($request->solicitud != '' && $request->tecnico != '') {
                // $SoliUsrRol = SolicitudUsuarioRolTecnico::create([
                //     'idSolicitud' => $request->solicitud,
                //     'TecnicoPK' => $request->tecnico,
                // ]);
                $sql = "INSERT INTO `solicitud_usuario_rol_tecnico`(`idSolicitud`, `TecnicoPK`)                 
                VALUES ($request->solicitud,$request->tecnico)";
                $solicitud = DB::select($sql);
                return response()->json([
                    'estado' => 1,
                    'message' => 'Se agrego solicitud al tecnico'
                ], 201);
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
                'message' => $msj
                // 'message' => 'No se pudo completar la operacion'
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SolicitudUsuarioRolTecnico  $solicitudUsuarioRolTecnico
     * @return \Illuminate\Http\Response
     */
    public function show(SolicitudUsuarioRolTecnico $solicitudUsuarioRolTecnico)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SolicitudUsuarioRolTecnico  $solicitudUsuarioRolTecnico
     * @return \Illuminate\Http\Response
     */
    public function edit(SolicitudUsuarioRolTecnico $solicitudUsuarioRolTecnico)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SolicitudUsuarioRolTecnico  $solicitudUsuarioRolTecnico
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SolicitudUsuarioRolTecnico $solicitudUsuarioRolTecnico)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SolicitudUsuarioRolTecnico  $solicitudUsuarioRolTecnico
     * @return \Illuminate\Http\Response
     */
    public function destroy(SolicitudUsuarioRolTecnico $solicitudUsuarioRolTecnico)
    {
        //
    }
}
