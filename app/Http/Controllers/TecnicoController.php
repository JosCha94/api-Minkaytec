<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\DB;

class TecnicoController extends Controller
{
    public function obtenerTecnicos()
    {
        // $sql = "SELECT us.nombres FROM usuarios as us JOIN usuario_rol as ur on us.idUsuario = ur.idUsuario JOIN usuario_rol_especialidad as ure ON ure.idUsuario = ur.idUsuario JOIN especialidades as es on es.idEspecialidad = ure.idEspecialidad WHERE es.nombreEspecialidad ='dispositivos moviles'";
        $sql = "SELECT us.nombres FROM usuarios as us JOIN usuario_rol as ur on us.idUsuario = ur.idUsuario JOIN roles as ro on ur.idRol = ro.idRol WHERE ro.nombre ='tecnico' AND ur.ocupado = 0";
        $tecnico = DB::select($sql);
        return json_encode($tecnico);
    }

}
