<?php

namespace Database\Factories;

use App\Models\HistorialEstado;
use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HistorialEstado>
 */
class HistorialEstadoFactory extends Factory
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
            'user_id' => User::factory(),
            'estado_anterior' => fake()->randomElement(['pendiente', 'en_revision']),
            'estado_nuevo' => fake()->randomElement(['en_revision', 'aprobada', 'rechazada']),
            'comentario' => fake()->optional()->sentence(),
        ];
    }
}
