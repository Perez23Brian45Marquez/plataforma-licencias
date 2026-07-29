<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tipo_licencia_id')->constrained('tipos_licencia');

            // Revisor obligatorio (por defecto apuntará al usuario centinela "Sin Asignar")
            $table->foreignId('revisor_id')->default(1)->constrained('users');

            $table->enum('estado', ['pendiente', 'en_revision', 'aprobada', 'rechazada'])->default('pendiente');
            $table->timestamp('fecha_solicitud')->useCurrent();

            // CENTINELA FECHA: '1970-01-01 00:00:00' representa "Sin resolver"
            $table->timestamp('fecha_resolucion')->default('1970-01-01 00:00:00');

            // CENTINELA TEXTO: 'N/A' representa "Sin motivo de rechazo"
            $table->text('motivo_rechazo')->default('N/A');

            $table->timestamps();

            $table->index('estado');
            $table->index('fecha_solicitud');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes');
    }
};