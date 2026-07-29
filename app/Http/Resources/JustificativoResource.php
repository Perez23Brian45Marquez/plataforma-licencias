<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JustificativoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'solicitud_id' => $this->solicitud_id,
            'nombre_archivo' => $this->nombre_archivo,
            'ruta' => $this->ruta,
            'tamano' => number_format($this->tamano / 1024, 2) . ' KB',
        ];
    }
}