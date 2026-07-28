<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TipoLicenciaController;
use App\Http\Controllers\Api\SolicitudController;
use App\Http\Controllers\Api\UserController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('tipos-licencia', TipoLicenciaController::class);

    Route::apiResource('solicitudes', SolicitudController::class)->except(['update']);
    Route::put('/solicitudes/{solicitud}', [SolicitudController::class, 'update']);
    Route::get('/solicitudes/{solicitud}/historial', [SolicitudController::class, 'historial']);
    Route::apiResource('users', UserController::class)->except(['store']);
    Route::put('/users/{user}/tipos-licencia', [UserController::class, 'asignarTipos']);
});