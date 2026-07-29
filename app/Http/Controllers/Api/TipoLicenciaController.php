<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TipoLicencia;
use App\Http\Resources\TipoLicenciaResource;

class TipoLicenciaController extends Controller
{
    public function index()
    {
        return TipoLicenciaResource::collection(TipoLicencia::paginate(10));
    }
}