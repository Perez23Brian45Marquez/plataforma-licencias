<?php

namespace Database\Factories;

use App\Models\Solicitud;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Solicitud>
 */
class SolicitudFactory extends Factory
{
    public function definition(): array
    {
        $estado = fake()->randomElement(['pendiente', 'en_revision', 'aprobada', 'rechazada']);
        $fechaSolicitud = fake()->dateTimeBetween('-2 years', 'now');
        $estaResuelta = in_array($estado, ['aprobada', 'rechazada']);

        return [
            'user_id' => 1,          // Se sobreescribe en el Seeder
            'tipo_licencia_id' => 1, // Se sobreescribe en el Seeder
            'revisor_id' => 1,       // Se sobreescribe en el Seeder
            'estado' => $estado,
            'fecha_solicitud' => $fechaSolicitud,
            // Centinela si no está resuelta
            'fecha_resolucion' => $estaResuelta ? fake()->dateTimeBetween($fechaSolicitud, 'now') : '1970-01-01 00:00:00',
            // Centinela si no es rechazada
            'motivo_rechazo' => $estado === 'rechazada' ? fake()->randomElement([
                'Documentación incompleta o ilegible.',
                'El justificativo presentado no corresponde al motivo declarado.',
                'Fecha de solicitud fuera del plazo permitido.',
                'No cumple con los requisitos establecidos para este tipo de licencia.',
                'Información inconsistente con el registro académico del estudiante.',
            ]) : 'N/A',
        ];
    }
}