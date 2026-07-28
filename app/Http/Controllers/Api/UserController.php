<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TipoLicencia;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAdmin($request);

        $query = User::query();

        if ($request->has('role')) {
            $query->where('role', $request->query('role'));
        }

        return $query->orderBy('name')->paginate(20);
    }

    public function show(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        return $user->load('tiposLicenciaAsignados');
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'role' => ['sometimes', 'required', 'in:estudiante,revisor,administrador'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        $user->update($validated);

        return response()->json($user);
    }

    public function destroy(Request $request, User $user)
    {
        $this->authorizeAdmin($request);

        if ($user->id === $request->user()->id) {
            abort(422, 'No puedes eliminar tu propia cuenta.');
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
}