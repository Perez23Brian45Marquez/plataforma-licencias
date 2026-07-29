<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SolicitudController;
use App\Http\Controllers\Api\TipoLicenciaController;
use App\Http\Controllers\Api\JustificativoController;
use App\Http\Controllers\Api\HistorialEstadoController;

Route::get('/solicitudes', [SolicitudController::class, 'index']);
Route::get('/tipos-licencia', [TipoLicenciaController::class, 'index']);
Route::get('/justificativos', [JustificativoController::class, 'index']);
Route::get('/historiales', [HistorialEstadoController::class, 'index']);