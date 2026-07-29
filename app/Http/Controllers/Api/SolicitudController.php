<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Solicitud;
use App\Http\Resources\SolicitudResource;
use App\Http\Requests\StoreSolicitudRequest;

class SolicitudController extends Controller
{
    public function index()
    {
        $solicitudes = Solicitud::with(['estudiante', 'tipoLicencia', 'revisor'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        return SolicitudResource::collection($solicitudes);
    }

    public function store(StoreSolicitudRequest $request)
    {
        $solicitud = Solicitud::create($request->validated());
        return new SolicitudResource($solicitud);
    }
}