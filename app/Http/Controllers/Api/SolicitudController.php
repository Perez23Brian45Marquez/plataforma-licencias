<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HistorialEstado;
use App\Models\Solicitud;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Solicitud::with(['estudiante', 'revisor', 'tipoLicencia']);

        if ($user->role === 'estudiante') {
            $query->where('user_id', $user->id);
        } elseif ($user->role === 'revisor') {
            $tiposAsignados = $user->tiposLicenciaAsignados()->pluck('tipos_licencia.id');
            $query->whereIn('tipo_licencia_id', $tiposAsignados);
        }
        // administrador ve todas, sin filtro adicional

        return $query->latest('fecha_solicitud')->paginate(20);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_licencia_id' => ['required', 'exists:tipos_licencia,id'],
        ]);

        $solicitud = Solicitud::create([
            'user_id' => $request->user()->id,
            'tipo_licencia_id' => $validated['tipo_licencia_id'],
            'estado' => 'pendiente',
            'fecha_solicitud' => now(),
        ]);

        return response()->json($solicitud->load('tipoLicencia'), 201);
    }

    public function show(Request $request, Solicitud $solicitud)
    {
        $this->authorizeView($request, $solicitud);

        return $solicitud->load(['estudiante', 'revisor', 'tipoLicencia', 'justificativos']);
    }

    public function update(Request $request, Solicitud $solicitud)
    {
        $user = $request->user();

        if (! in_array($user->role, ['revisor', 'administrador'])) {
            abort(403, 'Solo un revisor o administrador puede actualizar el estado de una solicitud.');
        }

        $validated = $request->validate([
            'estado' => ['required', 'in:en_revision,aprobada,rechazada'],
            'motivo_rechazo' => ['required_if:estado,rechazada', 'nullable', 'string'],
        ]);

        $estadoAnterior = $solicitud->estado;

        $solicitud->update([
            'estado' => $validated['estado'],
            'revisor_id' => $solicitud->revisor_id ?? $user->id,
            'motivo_rechazo' => $validated['estado'] === 'rechazada' ? $validated['motivo_rechazo'] : null,
            'fecha_resolucion' => in_array($validated['estado'], ['aprobada', 'rechazada']) ? now() : null,
        ]);

        HistorialEstado::create([
            'solicitud_id' => $solicitud->id,
            'user_id' => $user->id,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $validated['estado'],
            'comentario' => $validated['motivo_rechazo'] ?? null,
        ]);

        return response()->json($solicitud->fresh(['estudiante', 'revisor', 'tipoLicencia']));
    }

    public function destroy(Request $request, Solicitud $solicitud)
    {
        $user = $request->user();

        $esPropietarioPendiente = $user->id === $solicitud->user_id && $solicitud->estado === 'pendiente';
        $esAdmin = $user->role === 'administrador';

        if (! $esPropietarioPendiente && ! $esAdmin) {
            abort(403, 'No puedes eliminar esta solicitud.');
        }

        $solicitud->delete();

        return response()->json(null, 204);
    }

    public function historial(Request $request, Solicitud $solicitud)
    {
        $this->authorizeView($request, $solicitud);

        return $solicitud->historial()->with('usuario')->orderBy('created_at')->get();
    }

    private function authorizeView(Request $request, Solicitud $solicitud): void
    {
        $user = $request->user();

        if ($user->role === 'administrador') {
            return;
        }

        if ($user->role === 'estudiante' && $user->id === $solicitud->user_id) {
            return;
        }

        if ($user->role === 'revisor' && $user->tiposLicenciaAsignados->contains('id', $solicitud->tipo_licencia_id)) {
            return;
        }

        abort(403, 'No tienes permiso para ver esta solicitud.');
    }
}