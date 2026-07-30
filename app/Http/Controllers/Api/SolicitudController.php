<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HistorialEstado;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    if ($request->filled('estado')) {
        $query->where('estado', $request->query('estado'));
    }

    if ($request->filled('q')) {
        $buscado = $request->query('q');
        $query->where(function ($qq) use ($buscado) {
            if (is_numeric($buscado)) {
                $qq->orWhere('id', $buscado);
            }
            $qq->orWhereHas('estudiante', function ($sq) use ($buscado) {
                $sq->where('name', 'ilike', "%{$buscado}%")
                ->orWhere('email', 'ilike', "%{$buscado}%");
            });
        });
    }

    return $query->latest('fecha_solicitud')->paginate(20);
}

public function store(Request $request)
{
    $validated = $request->validate([
        'tipo_licencia_id' => ['required', 'exists:tipos_licencia,id'],
        'justificativo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
    ]);

    $yaExiste = Solicitud::where('user_id', $request->user()->id)
        ->where('tipo_licencia_id', $validated['tipo_licencia_id'])
        ->whereIn('estado', ['pendiente', 'en_revision'])
        ->exists();

    if ($yaExiste) {
        return response()->json([
            'message' => 'Ya tienes una solicitud activa de este tipo de licencia.',
        ], 422);
    }

    return DB::transaction(function () use ($request, $validated) {
        $solicitud = Solicitud::create([
            'user_id' => $request->user()->id,
            'tipo_licencia_id' => $validated['tipo_licencia_id'],
            'estado' => 'pendiente',
            'fecha_solicitud' => now(),
        ]);

        $archivo = $request->file('justificativo');
        $ruta = $archivo->store('justificativos', 'public');

        $solicitud->justificativos()->create([
            'nombre_archivo' => $archivo->getClientOriginalName(),
            'ruta' => $ruta,
            'mime_type' => $archivo->getClientMimeType(),
            'tamano' => $archivo->getSize(),
        ]);

        return response()->json($solicitud->load(['tipoLicencia', 'justificativos']), 201);
    });
}
public function agregarJustificativo(Request $request, Solicitud $solicitud)
{
    if ($request->user()->id !== $solicitud->user_id) {
        abort(403, 'No puedes adjuntar documentos a esta solicitud.');
    }

    $validated = $request->validate([
        'justificativo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
    ]);

    $archivo = $validated['justificativo'];
    $ruta = $archivo->store('justificativos', 'public');

    $justificativo = $solicitud->justificativos()->create([
        'nombre_archivo' => $archivo->getClientOriginalName(),
        'ruta' => $ruta,
        'mime_type' => $archivo->getClientMimeType(),
        'tamano' => $archivo->getSize(),
    ]);

    return response()->json($justificativo, 201);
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

    $transicionesValidas = [
        'pendiente' => ['en_revision'],
        'en_revision' => ['aprobada', 'rechazada'],
        'aprobada' => [],
        'rechazada' => [],
    ];

    $rules = [
        'estado' => ['required', 'in:en_revision,aprobada,rechazada'],
        'motivo_rechazo' => ['required_if:estado,rechazada', 'nullable', 'string'],
    ];

    if ($user->role === 'administrador') {
        $rules['tipo_licencia_id'] = ['sometimes', 'exists:tipos_licencia,id'];
    }

    $validated = $request->validate($rules);


    if ($user->role === 'revisor' && ! in_array($validated['estado'], $transicionesValidas[$solicitud->estado])) {
        abort(422, "No se puede cambiar de '{$solicitud->estado}' a '{$validated['estado']}' directamente.");
    }

    $estadoAnterior = $solicitud->estado;

    $solicitud->update([
        'estado' => $validated['estado'],
        'tipo_licencia_id' => $validated['tipo_licencia_id'] ?? $solicitud->tipo_licencia_id,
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