<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HistorialEstado;
use App\Models\Justificativo;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SolicitudController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Solicitud::with(['estudiante', 'revisor', 'tipoLicencia', 'justificativos']);
        $userRole = strtolower(trim((string)$user->role));

        if ($userRole === 'estudiante') {
            $query->where('user_id', $user->id);
        } elseif ($userRole === 'revisor') {
            $tiposAsignados = DB::table('revisor_tipo_licencia')
                ->where('user_id', $user->id)
                ->pluck('tipo_licencia_id');
            $query->whereIn('tipo_licencia_id', $tiposAsignados);
        }

        if ($request->filled('estado')) {
            $estado = strtolower($request->query('estado'));
            $query->where('estado', $estado);
        }

        if ($request->filled('q')) {
            $buscado = $request->query('q');
            $query->where(function ($qq) use ($buscado) {
                if (is_numeric($buscado)) {
                    $qq->orWhere('id', $buscado);
                }
                $qq->orWhereHas('estudiante', function ($sq) use ($buscado) {
                    $sq->where('name', 'like', "%{$buscado}%")
                      ->orWhere('email', 'like', "%{$buscado}%");
                });
            });
        }

        return response()->json($query->latest('fecha_solicitud')->paginate(20));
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
        if ((int)$request->user()->id !== (int)$solicitud->user_id) {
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

        return response()->json($solicitud->load(['estudiante', 'revisor', 'tipoLicencia', 'justificativos', 'historial']));
    }

    public function update(Request $request, Solicitud $solicitud)
    {
        return $this->cambiarEstado($request, $solicitud);
    }

    public function cambiarEstado(Request $request, Solicitud $solicitud)
    {
        $user = $request->user();
        $userRole = strtolower(trim((string)$user->role));

        if (! in_array($userRole, ['revisor', 'administrador'], true)) {
            abort(403, 'Solo un revisor o administrador puede actualizar el estado de una solicitud.');
        }

        if ($request->has('estado')) {
            $request->merge(['estado' => strtolower($request->input('estado'))]);
        }

        $validated = $request->validate([
            'estado' => ['required', 'in:pendiente,en_revision,aprobada,rechazada'],
            'motivo_rechazo' => ['required_if:estado,rechazada', 'nullable', 'string'],
            'comentario' => ['nullable', 'string'],
            'tipo_licencia_id' => ['sometimes', 'exists:tipos_licencia,id'],
        ]);

        $estadoAnterior = $solicitud->estado;
        $nuevoEstado = $validated['estado'];

        $motivoRechazo = $nuevoEstado === 'rechazada' ? $validated['motivo_rechazo'] : null;
        $comentarioLog = $validated['comentario'] ?? ($nuevoEstado === 'rechazada' ? $motivoRechazo : "Cambio de estado a {$nuevoEstado}");

        DB::transaction(function () use ($solicitud, $user, $validated, $estadoAnterior, $nuevoEstado, $motivoRechazo, $comentarioLog) {
            $solicitud->update([
                'estado' => $nuevoEstado,
                'tipo_licencia_id' => $validated['tipo_licencia_id'] ?? $solicitud->tipo_licencia_id,
                'revisor_id' => $solicitud->revisor_id ?? $user->id,
                'motivo_rechazo' => $motivoRechazo,
                'fecha_resolucion' => in_array($nuevoEstado, ['aprobada', 'rechazada']) ? now() : $solicitud->fecha_resolucion,
            ]);

            HistorialEstado::create([
                'solicitud_id' => $solicitud->id,
                'user_id' => $user->id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => $nuevoEstado,
                'comentario' => $comentarioLog,
            ]);
        });

        return response()->json($solicitud->fresh(['estudiante', 'revisor', 'tipoLicencia', 'justificativos', 'historial']));
    }

    public function destroy(Request $request, Solicitud $solicitud)
    {
        $user = $request->user();
        $userRole = strtolower(trim((string)$user->role));

        $esPropietarioPendiente = (int)$user->id === (int)$solicitud->user_id && $solicitud->estado === 'pendiente';
        $esAdmin = $userRole === 'administrador';

        if (! $esPropietarioPendiente && ! $esAdmin) {
            abort(403, 'No puedes eliminar esta solicitud.');
        }

        $solicitud->delete();

        return response()->json(null, 204);
    }

    public function historial(Request $request, Solicitud $solicitud)
    {
        $this->authorizeView($request, $solicitud);

        return response()->json($solicitud->historial()->with('usuario')->orderBy('created_at')->get());
    }

    public function descargarJustificativo(Request $request, Justificativo $justificativo)
    {
        $solicitud = $justificativo->solicitud;
        $this->authorizeView($request, $solicitud);

        $fullPath = storage_path('app/public/' . ltrim($justificativo->ruta, '/'));

        if (! file_exists($fullPath)) {
            if (Storage::disk('public')->exists($justificativo->ruta)) {
                $fullPath = Storage::disk('public')->path($justificativo->ruta);
            } else {
                return response()->json(['message' => 'El archivo justificativo no fue encontrado.'], 404);
            }
        }

        return response()->file($fullPath, [
            'Content-Type' => $justificativo->mime_type ?? 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $justificativo->nombre_archivo . '"',
        ]);
    }

    private function authorizeView(Request $request, Solicitud $solicitud): void
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Unauthenticated');
        }

        $userRole = strtolower(trim((string)$user->role));
        $userId = (int) $user->id;
        $solicitudUserId = (int) $solicitud->user_id;

        if ($userRole === 'administrador') {
            return;
        }

        if ($userRole === 'estudiante' && $userId === $solicitudUserId) {
            return;
        }

        if ($userRole === 'revisor') {
            $tiposIds = DB::table('revisor_tipo_licencia')
                ->where('user_id', $userId)
                ->pluck('tipo_licencia_id')
                ->map(fn ($id) => (int) $id)
                ->toArray();

            $solicitudTipoId = (int) $solicitud->tipo_licencia_id;
            $solicitudRevisorId = (int) $solicitud->revisor_id;

            if (in_array($solicitudTipoId, $tiposIds, true) || ($solicitudRevisorId > 0 && $solicitudRevisorId === $userId)) {
                return;
            }
        }

        abort(403, 'No tienes permiso para ver esta solicitud.');
    }
}