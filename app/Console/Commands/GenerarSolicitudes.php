<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\TipoLicencia;
use Illuminate\Support\Str;

class GenerarSolicitudes extends Command
{
    // Firma del comando: acepta la cantidad como argumento (por defecto 100000)
    protected $signature = 'generar:solicitudes {cantidad=100000}';
    protected $description = 'Genera solicitudes de licencias masivas en bloques ultra rápidos';

    public function handle()
    {
        $cantidad = (int) $this->argument('cantidad');
        $this->info("Iniciando la generación de {$cantidad} solicitudes...");

        $estudiantesIds = User::where('role', 'estudiante')->pluck('id')->toArray();
        $revisoresIds = User::where('role', 'revisor')->where('id', '!=', 1)->pluck('id')->toArray();
        $tiposLicenciaIds = TipoLicencia::pluck('id')->toArray();

        if (empty($estudiantesIds) || empty($tiposLicenciaIds)) {
            $this->error('Primero debes ejecutar "php artisan db:seed" para crear usuarios y tipos de licencias.');
            return;
        }

        $estados = ['pendiente', 'en_revision', 'aprobada', 'rechazada'];
        $motivosRechazo = [
            'Documentación incompleta o ilegible.',
            'El justificativo presentado no corresponde al motivo declarado.',
            'Fecha de solicitud fuera del plazo permitido.',
            'No cumple con los requisitos establecidos para este tipo de licencia.',
        ];

        $chunkSize = 5000; // Insertar en bloques de 5,000 para no saturar memoria
        $bar = $this->output->createProgressBar($cantidad);
        $bar->start();

        // Obtener el último ID de la base de datos para relacionar Justificativos e Historial
        $ultimoId = DB::table('solicitudes')->max('id') ?? 0;

        for ($i = 0; $i < $cantidad; $i += $chunkSize) {
            $actualChunk = min($chunkSize, $cantidad - $i);
            $solicitudes = [];
            $justificativos = [];
            $historiales = [];
            $now = now()->toDateTimeString();

            for ($j = 0; $j < $actualChunk; $j++) {
                $ultimoId++;
                $estado = $estados[array_rand($estados)];
                $estaResuelta = in_array($estado, ['aprobada', 'rechazada']);

                $userId = $estudiantesIds[array_rand($estudiantesIds)];
                $tipoLicenciaId = $tiposLicenciaIds[array_rand($tiposLicenciaIds)];
                $revisorId = ($estado === 'pendiente') ? 1 : $revisoresIds[array_rand($revisoresIds)];

                $fechaSolicitud = date('Y-m-d H:i:s', strtotime('-' . rand(1, 700) . ' days'));
                $fechaResolucion = $estaResuelta ? date('Y-m-d H:i:s', strtotime($fechaSolicitud . ' +' . rand(1, 10) . ' days')) : '1970-01-01 00:00:00';
                $motivo = ($estado === 'rechazada') ? $motivosRechazo[array_rand($motivosRechazo)] : 'N/A';

                // Array para solicitudes
                $solicitudes[] = [
                    'id' => $ultimoId,
                    'user_id' => $userId,
                    'tipo_licencia_id' => $tipoLicenciaId,
                    'revisor_id' => $revisorId,
                    'estado' => $estado,
                    'fecha_solicitud' => $fechaSolicitud,
                    'fecha_resolucion' => $fechaResolucion,
                    'motivo_rechazo' => $motivo,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                // Array para justificativos
                $justificativos[] = [
                    'solicitud_id' => $ultimoId,
                    'nombre_archivo' => 'justificativo_' . $ultimoId . '.pdf',
                    'ruta' => 'justificativos/' . Str::uuid() . '.pdf',
                    'mime_type' => 'application/pdf',
                    'tamano' => rand(50000, 3000000),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                // Array para historial
                $historiales[] = [
                    'solicitud_id' => $ultimoId,
                    'user_id' => $userId,
                    'estado_anterior' => 'creada',
                    'estado_nuevo' => $estado,
                    'comentario' => 'Registro inicial en el sistema',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            // Insertos masivos directos a la base de datos (Bulk Inserts)
            DB::table('solicitudes')->insert($solicitudes);
            DB::table('justificativos')->insert($justificativos);
            DB::table('historial_estados')->insert($historiales);

            // Ajustar secuencia de ID en PostgreSQL para evitar saltos
            DB::statement("SELECT setval('solicitudes_id_seq', (SELECT MAX(id) FROM solicitudes))");

            $bar->advance($actualChunk);
        }

        $bar->finish();
        $this->newLine();
        $this->info("¡Éxito! Se han generado {$cantidad} solicitudes con sus justificativos e historiales.");
    }
}