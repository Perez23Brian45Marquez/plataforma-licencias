<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoLicencia;
use App\Models\Solicitud;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::connection()->disableQueryLog();

        $totalSolicitudes = 500000; // sube esto a 500000 cuando quieras escalar

        $admin = User::factory()->administrador()->create([
            'name' => 'Administrador Sistema',
            'email' => 'admin@plataforma.test',
            'password' => Hash::make('password123'),
        ]);

        $revisorPrincipal = User::factory()->revisor()->create([
            'name' => 'Revisor Demo',
            'email' => 'revisor@plataforma.test',
            'password' => Hash::make('password123'),
        ]);

        $revisores = User::factory()->revisor()->count(30)->create()->push($revisorPrincipal);

        $estudianteDemo = User::factory()->create([
        'name' => 'Estudiante Demo',
        'email' => 'estudiante@plataforma.test',
        'password' => Hash::make('password123'),
        ]);

        $estudiantes = User::factory()->count(2999)->create()->push($estudianteDemo);

        $tipos = TipoLicencia::factory()->count(5)->create();


        foreach ($revisores as $revisor) {
            $revisor->tiposLicenciaAsignados()->attach(
                $tipos->random(rand(1, 3))->pluck('id')
            );
        }


        collect(range(1, $totalSolicitudes))->chunk(2000)->each(function ($chunk) use ($estudiantes, $tipos, $revisores) {
            $rows = [];
            foreach ($chunk as $i) {
                $estado = fake()->randomElement(['pendiente', 'en_revision', 'aprobada', 'rechazada']);
                $fechaSolicitud = fake()->dateTimeBetween('-2 years', 'now');
                $rows[] = [
                    'user_id' => $estudiantes->random()->id,
                    'tipo_licencia_id' => $tipos->random()->id,
                    'revisor_id' => $estado === 'pendiente' ? null : $revisores->random()->id,
                    'estado' => $estado,
                    'fecha_solicitud' => $fechaSolicitud,
                    'fecha_resolucion' => in_array($estado, ['aprobada', 'rechazada']) ? fake()->dateTimeBetween($fechaSolicitud, 'now'): null,
                    
                    'motivo_rechazo' => $estado === 'rechazada' ? fake()->randomElement([
                        'Documentación incompleta o ilegible.',
                        'El justificativo presentado no corresponde al motivo declarado.',
                        'Fecha de solicitud fuera del plazo permitido.',
                        'No cumple con los requisitos establecidos para este tipo de licencia.',
                        'Información inconsistente con el registro académico del estudiante.',
                    ]) : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('solicitudes')->insert($rows);
        });

        $this->command->info("Seeder completado: $totalSolicitudes solicitudes generadas.");

        // Justificativos: 1-3 por solicitud
        Solicitud::query()->chunkById(2000, function ($solicitudes) {
            $rows = [];
            foreach ($solicitudes as $solicitud) {
                for ($i = 0; $i < rand(1, 3); $i++) {
                    $rows[] = [
                        'solicitud_id' => $solicitud->id,
                        'nombre_archivo' => fake()->word() . '.pdf',
                        'ruta' => 'justificativos/' . fake()->uuid() . '.pdf',
                        'mime_type' => 'application/pdf',
                        'tamano' => fake()->numberBetween(50000, 3000000),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            DB::table('justificativos')->insert($rows);
        });

        // Historial de estados: reconstruye la línea de tiempo de cada solicitud
        Solicitud::whereIn('estado', ['en_revision', 'aprobada', 'rechazada'])
            ->chunkById(2000, function ($solicitudes) {
                $rows = [];
                foreach ($solicitudes as $solicitud) {
                    $rows[] = [
                        'solicitud_id' => $solicitud->id,
                        'user_id' => $solicitud->revisor_id,
                        'estado_anterior' => 'pendiente',
                        'estado_nuevo' => 'en_revision',
                        'comentario' => 'Solicitud tomada para revisión.',
                        'created_at' => $solicitud->fecha_solicitud,
                        'updated_at' => $solicitud->fecha_solicitud,
                    ];
                        if (in_array($solicitud->estado, ['aprobada', 'rechazada'])) {
                        $rows[] = [
                            'solicitud_id' => $solicitud->id,
                            'user_id' => $solicitud->revisor_id,
                            'estado_anterior' => 'en_revision',
                            'estado_nuevo' => $solicitud->estado,
                            'comentario' => $solicitud->estado === 'rechazada' ? $solicitud->motivo_rechazo : 'Aprobado.',
                            'created_at' => $solicitud->fecha_resolucion,
                            'updated_at' => $solicitud->fecha_resolucion,
                        ];
                    }
                }
                DB::table('historial_estados')->insert($rows);
            });
    }
}
