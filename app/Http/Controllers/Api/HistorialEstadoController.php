<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HistorialEstado;
use App\Http\Resources\HistorialEstadoResource;

class HistorialEstadoController extends Controller
{
    public function index()
    {
        return HistorialEstadoResource::collection(
            HistorialEstado::with('usuario')->orderBy('id', 'desc')->paginate(15)
        );
    }
}