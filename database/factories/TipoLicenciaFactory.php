<?php

namespace Database\Factories;

use App\Models\TipoLicencia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoLicencia>
 */
class TipoLicenciaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tipos = ['Licencia médica', 'Permiso de examen', 'Licencia por viaje académico', 'Permiso deportivo', 'Licencia por duelo'];
        return [
            'nombre' => fake()->unique()->randomElement($tipos),
            'descripcion' => fake()->sentence(),
            'dias_estimados' => fake()->numberBetween(2, 15),
            'activo' => true,
        ];
    }
}
