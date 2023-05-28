<?php

namespace App\Http\Controllers;

use App\Models\Imagen;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use App\Models\Actividad;
use Intervention\Image\Facades\Image;

class ImagenController extends Controller
{
    protected $imagen;
    protected $actividad;

    public function __construct(Imagen $imagen, Actividad $actividad)
    {
        $this->imagen = $imagen;
        $this->actividad = $actividad;
    }
    /**
     * Display a listing of the resource.
     * @param int $idactividad
     * @return \Illuminate\Http\Response
     */
    public function index(int $idactividad)
    {
        //
        try {
            $listaimagenes=$this->imagen->where('ActividadPK','=',$idactividad)->get();
            if($listaimagenes){
                return response()->json($listaimagenes);
            }else{
                return response()->json(['error' => 'No hay imagenes'], 404);
            }

        }catch (\Exception $e){
            return response()->json(['error' => 'Error al obtener las imagenes de la actividad'], 500);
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
    }

    /**
     * Display the specified resource.
     *
     * @param  int $idimagen
     * @return \Illuminate\Http\Response
     */

    public function show(int $idimagen)
    {
        //
        try {
            $imagen=$this->imagen->findOrFail($idimagen);
            return response()->json($imagen);
        }catch (\Exception $e){
            return response()->json(['error' => 'Error al obtener la imagen'], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Imagen  $imagen
     * @return \Illuminate\Http\Response
     */
    public function edit(Imagen $imagen)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int $idimagen
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, int $idimagen)
    {
        //
        try {
            $request->validate([
                'Imagen' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $imagen = $this->imagen->findOrFail($idimagen);
            $rutaImagen = storage_path('app/public/images/actividades/' . $imagen->imagen_url);
            $rutaThumbnail = storage_path('app/public/images/thumbnails/' . $imagen->thumbnail_url);

            if (file_exists($rutaImagen) && file_exists($rutaThumbnail)) {
                unlink($rutaImagen);
                unlink($rutaThumbnail);

                $nuevaImagen = $request->file('Imagen');
                $nombreImagen = uniqid('', true) . '.' . $nuevaImagen->getClientOriginalExtension();

                $ruta = $nuevaImagen->storeAs('public/images/actividades', $nombreImagen);

                $thumbnail = Image::make(storage_path('app/' . $ruta))->fit(300, 200)->save(storage_path('app/public/images/thumbnails/' . 'thumbnail-' . $nombreImagen));

                $imagen->imagen_url = $nombreImagen;
                $imagen->thumbnail_url = 'thumbnail-' . $nombreImagen;
                $imagen->save();
            } else {
                return response()->json(['error' => 'No existe la imagen en el servidor'], 404);
            }

            return response()->json($imagen);
        } catch (ValidationException $e) {
            return response()->json(['error' => 'Error al actualizar la imagen', 'errores' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar la imagen'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $idimagen
     * @return \Illuminate\Http\Response
     */
    public function destroy(int $idimagen)
    {
        //
        try {
            $imagen = $this->imagen->findOrFail($idimagen);
            $rutaImagen = storage_path('app/public/images/actividades/' . $imagen->imagen_url);
            $rutaThumbnail = storage_path('app/public/images/thumbnails/' . $imagen->thumbnail_url);

            if (file_exists($rutaImagen) && file_exists($rutaThumbnail)) {
                unlink($rutaImagen);
                unlink($rutaThumbnail);
                $imagen->delete();
            } else {
                return response()->json(['error' => 'No existe la imagen en el servidor'], 404);
            }

            return response()->json($imagen);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar la imagen'], 500);
        }

    }
}
