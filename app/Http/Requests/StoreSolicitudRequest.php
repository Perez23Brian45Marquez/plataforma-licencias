<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Exigido en tus reglas
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'tipo_licencia_id' => 'required|exists:tipos_licencia,id',
            'estado' => 'required|in:pendiente,en_revision,aprobada,rechazada',
        ];
    }
}