<?php

namespace Database\Factories;

use App\Models\Justificativo;
use App\Models\Solicitud;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Justificativo>
 */
class JustificativoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'solicitud_id' => Solicitud::factory(),
            'nombre_archivo' => fake()->word() . '.pdf',
            'ruta' => 'justificativos/' . fake()->uuid() . '.pdf',
            'mime_type' => 'application/pdf',
            'tamano' => fake()->numberBetween(50000, 3000000),
        ];
    }
}
