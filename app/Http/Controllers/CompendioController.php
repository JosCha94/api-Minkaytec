<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Compendio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CompendioController extends Controller
{

    protected $compendios;
    protected $actividades;

    public function __construct(Compendio $compendios, Actividad $actividades)
    {
        $this->compendios = $compendios;
        $this->actividades = $actividades;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        try{
            $listacompendios = Compendio::whereHas('cita.solicitudTecnico.tecnico', function ($query) {
                $query->where('idUsuario', '=', 2);
            })->whereHas('cita.solicitudTecnico.tecnico.roles', function ($query) {
                $query->where('roles.idRol', '=', 1);
            })->get();
            if($listacompendios){
                return response()->json($listacompendios);
            }else{
                return response()->json(['error' => 'No hay compendios'], 404);
            }
        }catch (\Exception $e){
            return response()->json(['error' => 'Error al obtener los compendios'.$e], 500);
        }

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
    public function store(Request $request)
    {
        //
        try {

            $request->validate([
                'Detalles' => 'nullable|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                'Cita' => 'required|in:citas,idCita',
            ]);

            $compendio = new Compendio();
            $compendio->detalle_compendio = $request->Detalles;
            $compendio->idCita = $request->Cita;
            $compendio->save();
            return response()->json($compendio);
        } catch (ValidationException $e) {
            return response()->json(['error' => 'Error de validación', 'errores' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al crear el compendio', 'errores' => $e->errors()], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $idcompendio
     * @return \Illuminate\Http\Response
     */
    public function show(int $idcompendio)
    {
        //
        try {
            $compendio = Compendio::find($idcompendio);
            if ($compendio) {
                return response()->json($compendio);
            } else {
                return response()->json(['error' => 'No existe el compendio'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al obtener el compendio'], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Compendio  $compendio
     * @return \Illuminate\Http\Response
     */
    public function edit(Compendio $compendio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int $idcompendio
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, int $idcompendio)
    {
        //
        try {

            $request->validate([
                'Detalles' => 'nullable|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                'Cita' => 'required|in:citas,idCita',
            ]);

            $compendio = $this->compendios->find($idcompendio);
            if ($compendio) {
                $compendio->detalle_compendio = $request->Detalles;
                $compendio->idCita = $request->Cita;
                $compendio->save();
                return response()->json($compendio);
            } else {
                return response()->json(['error' => 'No existe el compendio'], 404);
            }
        } catch (ValidationException $e) {
            return response()->json(['error' => 'Error de validación', 'errores' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al Editar el compendio', 'errores' => $e->errors()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $idCompendio
     * @return \Illuminate\Http\Response
     */
    public function destroy(int $idCompendio)
    {
        //
        try {
            $compendio = Compendio::find($idCompendio);
            if ($compendio) {
                $compendio->delete();
                return response()->json($compendio);
            } else {
                return response()->json(['error' => 'No existe el compendio'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar el compendio'], 500);
        }
    }
}
