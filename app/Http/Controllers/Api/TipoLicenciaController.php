<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TipoLicencia;
use Illuminate\Http\Request;

class TipoLicenciaController extends Controller
{
    public function index()
    {
        return TipoLicencia::orderBy('nombre')->get();
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:tipos_licencia,nombre'],
            'descripcion' => ['nullable', 'string'],
            'dias_estimados' => ['required', 'integer', 'min:1'],
            'activo' => ['boolean'],
        ]);

        $tipo = TipoLicencia::create($validated);

        return response()->json($tipo, 201);
    }

    public function show(TipoLicencia $tipoLicencia)
    {
        return $tipoLicencia;
    }

    public function update(Request $request, TipoLicencia $tipoLicencia)
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:255', 'unique:tipos_licencia,nombre,' . $tipoLicencia->id],
            'descripcion' => ['nullable', 'string'],
            'dias_estimados' => ['sometimes', 'required', 'integer', 'min:1'],
            'activo' => ['boolean'],
        ]);

        $tipoLicencia->update($validated);

        return response()->json($tipoLicencia);
    }

    public function destroy(Request $request, TipoLicencia $tipoLicencia)
    {
    $this->authorizeAdmin($request);

    if ($tipoLicencia->solicitudes()->exists()) {
        abort(422, 'No se puede eliminar este tipo de licencia porque tiene solicitudes asociadas.');
    }

    $tipoLicencia->delete();

    return response()->json(null, 204);
    }

    private function authorizeAdmin(Request $request): void
    {
        if ($request->user()->role !== 'administrador') {
            abort(403, 'Solo un administrador puede realizar esta acción.');
        }
    }
}

