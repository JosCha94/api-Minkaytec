<?php

namespace App\Http\Controllers;

use App\Models\UsuarioRol;
use Illuminate\Http\Request;
use Exception;

class UsuarioRolController extends Controller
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
    // public function store($user_id, $rol_id, Request $request)
    // {
        public function store($user_id= null, $rol_id= null, Request $request)
        {
        try {

            if ($user_id != null && $rol_id != null) {
                $UsuarioRol = UsuarioRol::create([
                    'idUsuario' => $user_id,
                    'idRol' => $rol_id,
                ]);
                return response()->json([
                    'estado' => 1,
                    'message' => 'Se agrego rol al usuario'
                ], 201);
            }elseif($request->id != '' && $request->rol != '') {
                $UsuarioRol = UsuarioRol::create([
                    'idUsuario' => $request->id,
                    'idRol' => $request->rol,
                ]);
                return response()->json([
                    'estado' => 1,
                    'message' => 'Se agrego rol al usuario'
                ], 201);
            }else{
                return response()->json([
                    'estado' => 0,
                    'message' => 'Datos incompletos'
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

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\UsuarioRol  $usuarioRol
     * @return \Illuminate\Http\Response
     */
    public function show(UsuarioRol $usuarioRol)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\UsuarioRol  $usuarioRol
     * @return \Illuminate\Http\Response
     */
    public function edit(UsuarioRol $usuarioRol)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\UsuarioRol  $usuarioRol
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, UsuarioRol $usuarioRol)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\UsuarioRol  $usuarioRol
     * @return \Illuminate\Http\Response
     */
    public function destroy(UsuarioRol $usuarioRol)
    {
        //
    }
}
