<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'estudiante' => $this->estudiante ? $this->estudiante->name : 'N/A',
            'codigo_estudiante' => $this->estudiante ? $this->estudiante->codigo_estudiante : 'N/A',
            'tipo_licencia' => $this->tipoLicencia ? $this->tipoLicencia->nombre : 'N/A',
            'revisor' => $this->revisor_id === 1 ? 'Sin Asignar' : ($this->revisor ? $this->revisor->name : 'Sin Asignar'),
            'estado' => strtoupper($this->estado),
            'fecha_solicitud' => $this->fecha_solicitud,

            // TRANSFORMAR CENTINELA: Si la fecha es '1970-01-01...', mostrar "En trámite"
            'fecha_resolucion' => str_contains($this->fecha_resolucion, '1970-01-01')
                ? 'En trámite'
                : $this->fecha_resolucion,

            'motivo_rechazo' => $this->motivo_rechazo === 'N/A' ? '-' : $this->motivo_rechazo,
        ];
    }
}