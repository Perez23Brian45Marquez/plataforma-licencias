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
        $tipos = [
            'Licencia médica' => 'Permiso para ausentarse por motivos de salud, respaldado con certificado médico.',
            'Permiso de examen' => 'Autorización para faltar a clases por rendir un examen en otra institución o instancia académica.',
            'Licencia por viaje académico' => 'Permiso para participar en congresos, pasantías o intercambios académicos fuera de la ciudad.',
            'Permiso deportivo' => 'Autorización para representar a la institución en competencias o eventos deportivos.',
            'Licencia por duelo' => 'Permiso otorgado por el fallecimiento de un familiar directo.',
        ];

        static $index = 0;
        $nombres = array_keys($tipos);
        $nombre = $nombres[$index % count($nombres)];
        $index++;

        return [
            'nombre' => $nombre,
            'descripcion' => $tipos[$nombre],
            'dias_estimados' => fake()->numberBetween(2, 15),
            'activo' => true,
        ];
    }
}
