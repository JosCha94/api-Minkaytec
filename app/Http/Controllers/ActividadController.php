<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Compendio;
use App\Models\Imagen;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Facades\Image;

class ActividadController extends Controller
{
    protected $actividades;
    protected $compendio;
    protected $imagen;

    public function __construct(Imagen $imagen, Actividad $actividades, Compendio $compendio)
    {
        $this->actividades = $actividades;
        $this->imagen = $imagen;
        $this->compendio = $compendio;
    }

    /**
     * Display a listing of the resource.
     * @param int $idCompendio
     * @return \Illuminate\Http\Response
     */
    public function index(int $idCompendio)
    {
        //
        try {
            $compendio = $this->compendio->find($idCompendio);
            $listaactividades= $compendio->Actividades;

            if ($listaactividades) {
                return response()->json($listaactividades);
            } else {
                return response()->json(['error' => 'Compendio no encontrado'], 404);
            }
        } catch (\Exception $e) {
            // Aquí puedes personalizar el mensaje de error según tus necesidades.
            return response()->json(['error' => 'Error al obtener las actividades del compendio'], 500);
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
                'Compendio' => 'required|exists:compendios,idCompendio',
                'Nombre' => 'required|max:50',
                'Descripcion' => 'required|max:255',
                'Inicio' => 'required|date_format:H:i:s',
                'Fin' => 'required|date_format:H:i:s',
                'Imagen'=>'required|image|mimes:jpeg,png,jpg,svg|max:2048',
            ]);

            $actividad = $this->actividades->create([
                'CompendioPK' => $request->Compendio,
                'nombre' => $request->Nombre,
                'descripcion' => $request->Descripcion,
                'hora_inicio' => $request->Inicio,
                'hora_fin' => $request->Fin,
            ]);

            $image = $request->file('Imagen');

            $filename = uniqid('', true) . '.' . $image->getClientOriginalExtension();

            $path = $image->storeAs('public/images', $filename);

            $thumbnail = Image::make(storage_path('app/' . $path))
                ->fit(200, 200)
                ->save(storage_path('app/public/images/thumbnails/' . 'thumbnails-'.$filename));

            $imagenBD= $this->imagen->create([
                'ActividadPK' => $actividad->idActividad,
                'imagen_url' => $filename,
                'thumbnail_url' => 'thumbnails-' . $filename,
            ]);

            if ($actividad && $imagenBD) {
                return response()->json([$actividad,$imagenBD]);
            } else {
                return response()->json(['error' => 'Error al crear la actividad y la imagen'], 500);
            }
        } catch (ValidationException $e) {
            return response()->json(['error' => 'Error de validación', 'errores' => $e->errors()], 422);
        }catch (\Exception $e) {
            // Aquí puedes personalizar el mensaje de error según tus necesidades.
            return response()->json(['error' => 'Error al crear la actividad','errors'=>$e->getMessage()], 500);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Actividad  $actividad
     * @return \Illuminate\Http\Response
     */
    public function show(Actividad $actividad)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Actividad  $actividad
     * @return \Illuminate\Http\Response
     */
    public function edit(Actividad $actividad)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Actividad  $actividad
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Actividad $actividad)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Actividad  $actividad
     * @return \Illuminate\Http\Response
     */
    public function destroy(Actividad $actividad)
    {
        //
    }
}
