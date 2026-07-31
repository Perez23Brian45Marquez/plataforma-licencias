<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAdmin($request);

        $query = User::query();

        if ($request->has('role')) {
            $query->where('role', $request->query('role'));
        }

        if ($request->has('q') && $request->query('q') !== '') {
            $buscado = $request->query('q');
            $query->where(function ($q) use ($buscado) {
                $q->where('name', 'like', "%{$buscado}%")
                  ->orWhere('email', 'like', "%{$buscado}%");
            });
        }

        return response()->json($query->with('tiposLicenciaAsignados')->orderBy('name')->paginate(20));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:estudiante,revisor,administrador'],
            'tipo_licencia_ids' => ['nullable', 'array'],
            'tipo_licencia_ids.*' => ['exists:tipos_licencia,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'codigo_estudiante' => $validated['role'] === 'estudiante' ? $this->generarCodigoEstudiante() : null,
        ]);

        if ($validated['role'] === 'revisor' && !empty($validated['tipo_licencia_ids'])) {
            $user->tiposLicenciaAsignados()->sync($validated['tipo_licencia_ids']);
        }

        return response()->json($user->load('tiposLicenciaAsignados'), 201);
    }

    public function show(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        return response()->json($user->load('tiposLicenciaAsignados'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['sometimes', 'required', 'in:estudiante,revisor,administrador'],
            'codigo_estudiante' => ['nullable', 'string', 'max:255', 'unique:users,codigo_estudiante,' . $user->id],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json($user->fresh('tiposLicenciaAsignados'));
    }

    public function destroy(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        if ((int)$user->id === (int)$request->user()->id) {
            abort(422, 'No puedes eliminar tu propia cuenta.');
        }

        $tieneSolicitudesActivas = Solicitud::where('user_id', $user->id)
            ->whereIn('estado', ['pendiente', 'en_revision'])
            ->exists();

        if ($tieneSolicitudesActivas) {
            abort(422, 'Este usuario tiene solicitudes activas (pendientes o en revisión). Resuélvelas antes de eliminarlo.');
        }

        $user->delete();

        return response()->json(null, 204);
    }

    public function asignarTipos(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        if ($user->role !== 'revisor') {
            abort(422, 'Solo se pueden asignar tipos de licencia a usuarios con rol revisor.');
        }

        $validated = $request->validate([
            'tipo_licencia_ids' => ['required', 'array'],
            'tipo_licencia_ids.*' => ['exists:tipos_licencia,id'],
        ]);

        $user->tiposLicenciaAsignados()->sync($validated['tipo_licencia_ids']);

        return response()->json($user->load('tiposLicenciaAsignados'));
    }

    private function authorizeAdmin(Request $request): void
    {
        if ($request->user()->role !== 'administrador') {
            abort(403, 'Solo un administrador puede realizar esta acción.');
        }
    }

    private function generarCodigoEstudiante(): string
    {
        do {
            $codigo = 'EST-' . random_int(100000, 999999);
        } while (User::where('codigo_estudiante', $codigo)->exists());

        return $codigo;
    }
}
