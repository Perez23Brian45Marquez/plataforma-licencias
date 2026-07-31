<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TipoLicenciaController;
use App\Http\Controllers\Api\SolicitudController;
use App\Http\Controllers\Api\UserController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('tipos-licencia', TipoLicenciaController::class)
        ->parameters(['tipos-licencia' => 'tipoLicencia']);

    Route::apiResource('solicitudes', SolicitudController::class)
        ->parameters(['solicitudes' => 'solicitud'])
        ->except(['update']);
    Route::put('/solicitudes/{solicitud}', [SolicitudController::class, 'update']);
    Route::put('/solicitudes/{solicitud}/estado', [SolicitudController::class, 'cambiarEstado']);
    Route::get('/solicitudes/{solicitud}/historial', [SolicitudController::class, 'historial']);
    Route::post('/solicitudes/{solicitud}/justificativos', [SolicitudController::class, 'agregarJustificativo']);

    Route::get('/justificativos/{justificativo}/descargar', [SolicitudController::class, 'descargarJustificativo']);
    Route::get('/justificativos/{justificativo}', [SolicitudController::class, 'descargarJustificativo']);

    Route::apiResource('users', UserController::class);
    Route::put('/users/{user}/tipos-licencia', [UserController::class, 'asignarTipos']);
});
