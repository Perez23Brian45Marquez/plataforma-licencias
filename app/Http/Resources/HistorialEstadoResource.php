<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HistorialEstadoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'solicitud_id' => $this->solicitud_id,
            'usuario' => $this->usuario ? $this->usuario->name : 'Sistema',
            'estado_anterior' => strtoupper($this->estado_anterior),
            'estado_nuevo' => strtoupper($this->estado_nuevo),
            'comentario' => $this->comentario ?? '-',
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}