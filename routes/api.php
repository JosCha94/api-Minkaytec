<?php

use App\Http\Controllers\CompendioController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\SolicitudUsuarioRolTecnicoController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\UsuarioRolController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ServicioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


// USUARIOS
Route::get('/usuarios', [UsuarioController::class, 'obtenerUsuarios']);
Route::post('/usuariocreate', [UsuarioController::class, 'crearUsuario']);
Route::post('/usuariologin', [UsuarioController::class, 'loginUsuario']);



// Route::get('/usuario',[UsuarioController::class,'obtenerUsuario']);

// USUARIO_ROL
Route::post('/userrolcreate', [UsuarioRolController::class, 'storeUsrRol']);
Route::put('/userrolupdate', [UsuarioRolController::class, 'updateUsrRol']);



// CITA
Route::post('/citacreate', [CitaController::class, 'storeCita']);

// SOLICITUD_USRROL
Route::post('/createSoliTec', [SolicitudUsuarioRolTecnicoController::class, 'storeSolicitudTecnico']);
Route::put('/updateSoliTec', [SolicitudUsuarioRolTecnicoController::class, 'updateSolicitudTecnico']);

// TECNICOS
Route::get('/tecnico', [TecnicoController::class, 'showTecnicos']);
Route::post('/tecadminlogin', [TecnicoController::class, 'loginUsuarioTecAdmin']);

//SERVICIOS
Route::get('/servicios', [ServicioController::class, 'showServicios']);

Route::group(['middleware' => ['auth:sanctum']], function () {
// CLIENTE
// ------------ USUARIO 
    Route::get('/usuario', [UsuarioController::class, 'showUsuario']);
    Route::post('/usuariologout', [UsuarioController::class, 'logoutUsuario']);
    Route::put('/usuarioupdate', [UsuarioController::class, 'updateUsuario']);
    Route::put('/usuarioupdatepass', [UsuarioController::class, 'updatePassUsuario']);
    // ----------- SOLICITUD
    Route::post('/solicitudcreate', [SolicitudController::class, 'storeSolicitud']);
    Route::get('/solicitudes', [SolicitudController::class, 'showSolicitudes']);

    // TECNICOS
    // ----------- SOLICITUD
    Route::get('/solicitudestecnico', [SolicitudController::class, 'showSolicitudesTecnico']);

});


//Prueba de compendios mostrar
Route::get('/compendios', [CompendioController::class, 'index']);
Route::post('/compendios/crear', [CompendioController::class, 'store']);
Route::post('/compendios/editar/{id}', [CompendioController::class, 'update']);
Route::get('/compendios/ver/{id}', [CompendioController::class, 'show']);
Route::get('/compendios/eliminar/{id}', [CompendioController::class, 'destroy']);

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
