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
            $listaactividades = $compendio->Actividades;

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
     * @param \Illuminate\Http\Request $request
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
                'Imagen.*' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
                'Imagen' => 'min:1|max:3',
            ]);

            $actividad = $this->actividades->create([
                'CompendioPK' => $request->Compendio,
                'nombre' => $request->Nombre,
                'descripcion' => $request->Descripcion,
                'hora_inicio' => $request->Inicio,
                'hora_fin' => $request->Fin,
            ]);

            $imagenes = [];

            foreach ($request->file('Imagen') as $img) {
                $nombreimagen = uniqid('', true) . '.' . $img->getClientOriginalExtension();

                $ruta = $img->storeAs('public/images/actividades', $nombreimagen);

                $thumbnail = Image::make(storage_path('app/' . $ruta))->fit(300, 200)->save(storage_path('app/public/images/thumbnails/' . 'thumbnail-' . $nombreimagen));

                $imagenBD=$this->imagen->create([
                    'ActividadPK'=>$actividad->idActividad,
                    'imagen_url'=>$nombreimagen,
                    'thumbnail_url'=>'thumbnail-'.$nombreimagen,
                ]);

                $imagenes[] = $imagenBD;
            }

            if ($actividad && !empty($imagenes)) {
                return response()->json([$actividad, $imagenBD]);
            } else {
                return response()->json(['error' => 'Error al crear la actividad y la imagen'], 500);
            }
        } catch (ValidationException $e) {
            return response()->json(['error' => 'Error de validación', 'errores' => $e->errors()], 422);
        } catch (\Exception $e) {
            // Aquí puedes personalizar el mensaje de error según tus necesidades.
            return response()->json(['error' => 'Error al crear la actividad', 'errors' => $e->getMessage()], 500);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param int $idactividad
     * @return \Illuminate\Http\Response
     */
    public function show(int $idactividad)
    {
        //
        try {
            $actividad = $this->actividades->find($idactividad);

            if ($actividad) {
                return response()->json($actividad);
            } else {
                return response()->json(['error' => 'Actividad no encontrada'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al obtener la actividad','errors'=> $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Actividad $actividad
     * @return \Illuminate\Http\Response
     */
    public function edit(Actividad $actividad)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $idactividad
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, int $idactividad)
    {
        //
        try {
            $actividad = $this->actividades->find($idactividad);
            $request->validate([
                'Compendio' => 'required|exists:compendios,idCompendio',
                'Nombre' => 'required|max:50',
                'Descripcion' => 'required|max:255',
                'Inicio' => 'required|date_format:H:i:s',
                'Fin' => 'required|date_format:H:i:s',
            ]);
            if ($actividad) {
                $actividad->CompendioPK = $request->Compendio;
                $actividad->nombre = $request->Nombre;
                $actividad->descripcion = $request->Descripcion;
                $actividad->hora_inicio = $request->Inicio;
                $actividad->hora_fin = $request->Fin;
                $actividad->save();
                return response()->json($actividad);
            } else {
                return response()->json(['error' => 'Error al actualizar la actividad'], 500);
            }

        }catch (ValidationException $e) {
            return response()->json(['error' => 'Error de validación', 'errores' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar la actividad', 'errors' => $e->getMessage()], 500);
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $idactividad
     * @return \Illuminate\Http\Response
     */
    public function destroy(int $idactividad)
    {
        //
        try {
            $actividad = $this->actividades->find($idactividad);

            if ($actividad) {
                $actividad->delete();
                return response()->json(['success' => 'Actividad eliminada correctamente']);
            } else {
                return response()->json(['error' => 'Error al eliminar la actividad'], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar la actividad', 'errors' => $e->getMessage()], 500);
        }
    }
}
