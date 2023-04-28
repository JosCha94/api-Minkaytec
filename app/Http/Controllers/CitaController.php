<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception; 

class CitaController extends Controller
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
    public function storeCita(Request $request)
    {
        try {
            // $services = implode(',', $request->servicio);
          $request->validate([
                'SoliUsr_id' => 'required',
                'fecha' => 'required',
                'hora_inicio' => 'required',
            ]);

            
            $SoliUsr_id = $request->SoliUsr_id;
            $fecha = $request->fecha;
            $hora_inicio = $request->hora_inicio;

        
            $result = DB::select('CALL SP_createCita(?, ?, ?, @resp)',
                                    array($SoliUsr_id,$fecha, $hora_inicio));
        
            $response = DB::select('SELECT @resp AS respuesta');
            $respuesta = $response[0]->respuesta;
        
            return json_encode($respuesta);
        } catch (Exception $e) {           

            $msj = $e->getMessage();
            return json_encode('Ocurrio un error y no se ha podido hacer la solicitud, intentelo nuevamente');
            // return $msj;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Cita  $cita
     * @return \Illuminate\Http\Response
     */
    public function show(Cita $cita)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Cita  $cita
     * @return \Illuminate\Http\Response
     */
    public function edit(Cita $cita)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cita  $cita
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Cita $cita)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Cita  $cita
     * @return \Illuminate\Http\Response
     */
    public function destroy(Cita $cita)
    {
        //
    }
}
