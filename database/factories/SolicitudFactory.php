<?php

namespace Database\Factories;

use App\Models\Solicitud;
use App\Models\User;
use App\Models\TipoLicencia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Solicitud>
 */
class SolicitudFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $estado = fake()->randomElement(['pendiente', 'en_revision', 'aprobada', 'rechazada']);
        $fechaSolicitud = fake()->dateTimeBetween('-2 years', 'now');

        return [
            'user_id' => User::factory(),
            'tipo_licencia_id' => TipoLicencia::factory(),
            'revisor_id' => $estado === 'pendiente' ? null : User::factory()->revisor(),
            'estado' => $estado,
            'fecha_solicitud' => $fechaSolicitud,
            'fecha_resolucion' => $estado === 'pendiente' ? null : fake()->dateTimeBetween($fechaSolicitud, 'now'),
            'motivo_rechazo' => $estado === 'rechazada' ? fake()->randomElement([
                'Documentación incompleta o ilegible.',
                'El justificativo presentado no corresponde al motivo declarado.',
                'Fecha de solicitud fuera del plazo permitido.',
                'No cumple con los requisitos establecidos para este tipo de licencia.',
                'Información inconsistente con el registro académico del estudiante.',
            ]) : null,
        ];
    }
}
