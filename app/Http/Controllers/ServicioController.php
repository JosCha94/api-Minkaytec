<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;
use Exception;

class ServicioController extends Controller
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
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre_servicio' => 'required',
                'detalle_servicio' => 'required',
                'precio_servicio' => 'required',

            ]);
            $rol = Servicio::create([
                'nombre_servicio' => $request->nombre,
                'detalle_servicio' => $request->detalle,
                'precio_servicio' => $request->precio,

            ]);
            return response()->json([
                'estado' => 1,
                'message' => 'Se creo el servicio'

            ]);
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            return response()->json([
                'estado' => 0,
                'message' => 'No se ha podido crear el servicio, intentelo mas tarde'
                // 'message' => $msj
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Servicio  $servicio
     * @return \Illuminate\Http\Response
     */
    public function showServicios()
    {
        try {
            $servicios = Servicio::all();
            // return json_encode($servicios);
            return response()->json([
                'estado' => 1,
                'message' => $servicios
            ]);
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            return response()->json([
                'estado' => 0,
                'message' => 'No se puede mostrar los servicios por ahora'
                // 'message' => $msj
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Servicio  $servicio
     * @return \Illuminate\Http\Response
     */
    public function edit(Servicio $servicio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Servicio  $servicio
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Servicio $servicio)
    {
        try {
            $request->validate([
                'nombre_servicio' => 'required',
                'detalle_servicio' => 'required',
                'precio_servicio' => 'required',
                'imagen_url' => 'nullable',

            ]);
            Servicio::where('id', $servicio)
                ->update([
                    'nombre_servicio' => $request->nombre,
                    'detalle_servicio' => $request->detalle,
                    'precio_servicio' => $request->precio,
                    'imagen_url' => $request->img,
                ]);
            return response()->json([
                'estado' => 1,
                'message' => 'Se actualizo el servicio'

            ]);
        } catch (Exception $e) {
            $msj = $e->getMessage();
            $code = $e->getCode();

            return response()->json([
                'estado' => 0,
                'message' => 'No se ha podido actualizar el servicio, intentelo mas tarde'
                // 'message' => $msj
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Servicio  $servicio
     * @return \Illuminate\Http\Response
     */
    public function destroy(Servicio $servicio)
    {
        //
    }
}
