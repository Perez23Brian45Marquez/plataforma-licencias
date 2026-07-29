<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TipoLicencia;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuario Centinela (ID 1)
        User::factory()->create([
            'name' => 'Sin Revisor Asignado',
            'email' => 'sistema@licencias.com',
            'role' => 'revisor',
            'codigo_estudiante' => '0000000000',
        ]);

        // 2. Administrador y Usuarios base
        User::factory()->administrador()->create([
            'name' => 'Administrador General',
            'email' => 'admin@admin.com',
        ]);

        $revisores = User::factory(20)->revisor()->create();
        User::factory(500)->create(); // 500 estudiantes

        // 3. Tipos de Licencia
        $tiposLicencia = TipoLicencia::factory(5)->create();

        // 4. Asignar licencias a revisores
        foreach ($revisores as $revisor) {
            $revisor->tiposLicenciaAsignados()->attach(
                $tiposLicencia->random(rand(1, 3))->pluck('id')
            );
        }
    }
}