<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InmuebleController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\SolicitudController;

/*
|--------------------------------------------------------------------------
| API Routes — FincaRaízPro
|--------------------------------------------------------------------------
| Prefix automático: /api
| Todas las respuestas son JSON.
|
| Recursos disponibles:
|   GET    /api/inmuebles            → listar (con filtros)
|   POST   /api/inmuebles            → crear
|   GET    /api/inmuebles/{id}       → ver uno
|   PUT    /api/inmuebles/{id}       → actualizar
|   DELETE /api/inmuebles/{id}       → eliminar
|
|   GET    /api/clientes             → listar
|   POST   /api/clientes             → crear
|   GET    /api/clientes/{id}        → ver uno
|   PUT    /api/clientes/{id}        → actualizar
|   DELETE /api/clientes/{id}        → eliminar
|
|   GET    /api/solicitudes          → listar
|   POST   /api/solicitudes          → crear
|   GET    /api/solicitudes/{id}     → ver uno
|   PUT    /api/solicitudes/{id}     → actualizar
|   DELETE /api/solicitudes/{id}     → eliminar
|--------------------------------------------------------------------------
*/

Route::apiResource('inmuebles', InmuebleController::class);
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('solicitudes', SolicitudController::class);
