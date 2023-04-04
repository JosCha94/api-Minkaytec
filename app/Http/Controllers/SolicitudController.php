<?php

namespace App\Http\Controllers;
use App\Http\Controllers\SolicitudUsuarioRolTecnicoController;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;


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
    public function store(Request $request, SolicitudUsuarioRolTecnicoController $SoliUsrRolTec )
    {
        try {
            DB::beginTransaction();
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

            $sql = "INSERT INTO `solicitudes`(`ClientePK`, `servicio`, `equipo`, `modo_atencion`, `detalle_problema`, `direccion`, `fecha_hora`,`created_at`, `updated_at`) VALUES ( $request->id,'$services','Laptop','A domicilio','Esta malita','En mi casa','9999-12-31 23:59:59',CURRENT_TIMESTAMP(),CURRENT_TIMESTAMP())";
            $solicitud = DB::select($sql);

            // $solicitud = new Solicitud;
            // $solicitud->ClientePK=$request->id;
            // $solicitud->servicio=$services;
            // $solicitud->equipo='Laptop';
            // $solicitud->modo_atencion='A domicilio';
            // $solicitud->detalle_problema='Esta malita';
            // $solicitud->direccion='En mi casa';
            // $solicitud->fecha_hora='9999-12-31 23:59:59';
            // $solicitud->save();

            $SoliUsrRolTec->store($request, 2, 2,);
                DB::commit();
                
            return json_encode('Solicitud creada');
        } catch (Exception $e) {
            DB::rollback();

            $msj = $e->getMessage();
            return json_encode('Ocurrio un error y no se ha podido hacer la solicitud, intentelo nuevamente');
            // return $msj;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Solicitud  $solicitud
     * @return \Illuminate\Http\Response
     */
    public function show(Solicitud $solicitud)
    {
        //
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
