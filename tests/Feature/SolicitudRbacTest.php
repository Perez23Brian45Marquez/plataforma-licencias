<?php

namespace Tests\Feature;

use App\Models\Justificativo;
use App\Models\Solicitud;
use App\Models\TipoLicencia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SolicitudRbacTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $revisor1;
    protected User $revisor2;
    protected User $estudiante1;
    protected User $estudiante2;
    protected TipoLicencia $tipoLicenciaA;
    protected TipoLicencia $tipoLicenciaB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'administrador', 'email' => 'admin@test.com']);
        $this->revisor1 = User::factory()->create(['role' => 'revisor', 'email' => 'revisor1@test.com']);
        $this->revisor2 = User::factory()->create(['role' => 'revisor', 'email' => 'revisor2@test.com']);
        $this->estudiante1 = User::factory()->create(['role' => 'estudiante', 'email' => 'estudiante1@test.com']);
        $this->estudiante2 = User::factory()->create(['role' => 'estudiante', 'email' => 'estudiante2@test.com']);

        $this->tipoLicenciaA = TipoLicencia::create(['nombre' => 'Médica', 'descripcion' => 'Licencia médica', 'dias_estimados' => 5]);
        $this->tipoLicenciaB = TipoLicencia::create(['nombre' => 'Deportiva', 'descripcion' => 'Licencia deportiva', 'dias_estimados' => 3]);

        $this->revisor1->tiposLicenciaAsignados()->attach($this->tipoLicenciaA->id);
    }

    /** 1. Revisor & Student Filtering on SolicitudController@index */
    public function test_revisor_only_sees_solicitudes_matching_assigned_tipo_licencia(): void
    {
        $solicitudA = Solicitud::create(['user_id' => $this->estudiante1->id, 'tipo_licencia_id' => $this->tipoLicenciaA->id, 'estado' => 'pendiente']);
        $solicitudB = Solicitud::create(['user_id' => $this->estudiante2->id, 'tipo_licencia_id' => $this->tipoLicenciaB->id, 'estado' => 'pendiente']);

        Sanctum::actingAs($this->revisor1);
        $response = $this->getJson('/api/solicitudes');

        $response->assertStatus(200);
        $ids = collect($response->json('data'))->pluck('id');

        $this->assertTrue($ids->contains($solicitudA->id));
        $this->assertFalse($ids->contains($solicitudB->id));
    }

    public function test_estudiante_only_sees_own_solicitudes(): void
    {
        $solicitud1 = Solicitud::create(['user_id' => $this->estudiante1->id, 'tipo_licencia_id' => $this->tipoLicenciaA->id, 'estado' => 'pendiente']);
        $solicitud2 = Solicitud::create(['user_id' => $this->estudiante2->id, 'tipo_licencia_id' => $this->tipoLicenciaA->id, 'estado' => 'pendiente']);

        Sanctum::actingAs($this->estudiante1);
        $response = $this->getJson('/api/solicitudes');

        $response->assertStatus(200);
        $ids = collect($response->json('data'))->pluck('id');

        $this->assertTrue($ids->contains($solicitud1->id));
        $this->assertFalse($ids->contains($solicitud2->id));
    }

    public function test_administrador_sees_all_solicitudes(): void
    {
        $solicitud1 = Solicitud::create(['user_id' => $this->estudiante1->id, 'tipo_licencia_id' => $this->tipoLicenciaA->id, 'estado' => 'pendiente']);
        $solicitud2 = Solicitud::create(['user_id' => $this->estudiante2->id, 'tipo_licencia_id' => $this->tipoLicenciaB->id, 'estado' => 'pendiente']);

        Sanctum::actingAs($this->admin);
        $response = $this->getJson('/api/solicitudes');

        $response->assertStatus(200);
        $ids = collect($response->json('data'))->pluck('id');

        $this->assertTrue($ids->contains($solicitud1->id));
        $this->assertTrue($ids->contains($solicitud2->id));
    }

    /** 2. Solicitud Details & Justificativo Secure Download */
    public function test_student_owner_can_view_solicitud_details(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('medical.pdf', 100, 'application/pdf');
        $path = $file->store('justificativos', 'public');

        $solicitud = Solicitud::create(['user_id' => $this->estudiante1->id, 'tipo_licencia_id' => $this->tipoLicenciaA->id, 'estado' => 'pendiente']);
        Justificativo::create([
            'solicitud_id' => $solicitud->id,
            'nombre_archivo' => 'medical.pdf',
            'ruta' => $path,
            'mime_type' => 'application/pdf',
            'tamano' => 102400,
        ]);

        Sanctum::actingAs($this->estudiante1);
        $resStudent = $this->getJson("/api/solicitudes/{$solicitud->id}");
        if ($resStudent->status() !== 200) {
            fwrite(STDERR, "\nDEBUG_RES_STUDENT: " . json_encode($resStudent->json()) . "\n");
        }
        $resStudent->assertStatus(200)->assertJsonPath('justificativos.0.nombre_archivo', 'medical.pdf');
        $this->assertNotNull($resStudent->json('justificativos.0.url'));
    }

    public function test_assigned_revisor_can_view_solicitud_details(): void
    {
        $solicitud = Solicitud::create(['user_id' => $this->estudiante1->id, 'tipo_licencia_id' => $this->tipoLicenciaA->id, 'estado' => 'pendiente']);

        Sanctum::actingAs($this->revisor1);
        $resRevisor = $this->getJson("/api/solicitudes/{$solicitud->id}");
        $resRevisor->assertStatus(200);
    }

    public function test_authorized_user_can_download_justificativo(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('medical.pdf', 100, 'application/pdf');
        $path = $file->store('justificativos', 'public');

        $solicitud = Solicitud::create(['user_id' => $this->estudiante1->id, 'tipo_licencia_id' => $this->tipoLicenciaA->id, 'estado' => 'pendiente']);
        $justificativo = Justificativo::create([
            'solicitud_id' => $solicitud->id,
            'nombre_archivo' => 'medical.pdf',
            'ruta' => $path,
            'mime_type' => 'application/pdf',
            'tamano' => 102400,
        ]);

        Sanctum::actingAs($this->revisor1);
        $resDownload = $this->getJson("/api/justificativos/{$justificativo->id}/descargar");
        $resDownload->assertStatus(200);
    }

    public function test_unauthorized_student_cannot_view_solicitud_details(): void
    {
        $solicitud = Solicitud::create(['user_id' => $this->estudiante1->id, 'tipo_licencia_id' => $this->tipoLicenciaA->id, 'estado' => 'pendiente']);

        Sanctum::actingAs($this->estudiante2);
        $resUnauth = $this->getJson("/api/solicitudes/{$solicitud->id}");
        $resUnauth->assertStatus(403);
    }

    /** 3. State Machine & History Logging */
    public function test_state_transition_logs_history_and_requires_motivo_on_rejection(): void
    {
        $solicitud = Solicitud::create(['user_id' => $this->estudiante1->id, 'tipo_licencia_id' => $this->tipoLicenciaA->id, 'estado' => 'pendiente']);

        // Transition to EN_REVISION
        Sanctum::actingAs($this->revisor1);
        $resRevision = $this->putJson("/api/solicitudes/{$solicitud->id}/estado", [
            'estado' => 'EN_REVISION',
        ]);
        $resRevision->assertStatus(200)->assertJsonPath('estado', 'en_revision');

        $this->assertDatabaseHas('historial_estados', [
            'solicitud_id' => $solicitud->id,
            'user_id' => $this->revisor1->id,
            'estado_anterior' => 'pendiente',
            'estado_nuevo' => 'en_revision',
        ]);

        // Transition to RECHAZADA without motivo fails
        Sanctum::actingAs($this->revisor1);
        $resFail = $this->putJson("/api/solicitudes/{$solicitud->id}/estado", [
            'estado' => 'RECHAZADA',
        ]);
        $resFail->assertStatus(422);

        // Transition to RECHAZADA with motivo succeeds
        Sanctum::actingAs($this->revisor1);
        $resReject = $this->putJson("/api/solicitudes/{$solicitud->id}/estado", [
            'estado' => 'RECHAZADA',
            'motivo_rechazo' => 'Documentación incompleta',
        ]);
        $resReject->assertStatus(200)->assertJsonPath('estado', 'rechazada');

        $this->assertDatabaseHas('historial_estados', [
            'solicitud_id' => $solicitud->id,
            'user_id' => $this->revisor1->id,
            'estado_anterior' => 'en_revision',
            'estado_nuevo' => 'rechazada',
            'comentario' => 'Documentación incompleta',
        ]);
    }

    /** 4. User & Reviewer Management (Admin Only) */
    public function test_non_admin_cannot_manage_users_or_assign_license_types(): void
    {
        Sanctum::actingAs($this->revisor1);
        $resRevisor = $this->postJson('/api/users', [
            'name' => 'New User',
            'email' => 'newuser@test.com',
            'password' => 'password123',
            'role' => 'estudiante',
        ]);
        $resRevisor->assertStatus(403);

        Sanctum::actingAs($this->revisor1);
        $resAssign = $this->putJson("/api/users/{$this->revisor2->id}/tipos-licencia", [
            'tipo_licencia_ids' => [$this->tipoLicenciaA->id],
        ]);
        $resAssign->assertStatus(403);
    }

    public function test_admin_can_manage_users_and_assign_license_types(): void
    {
        Sanctum::actingAs($this->admin);
        $resCreate = $this->postJson('/api/users', [
            'name' => 'Nuevo Revisor',
            'email' => 'nuevo_revisor@test.com',
            'password' => 'password123',
            'role' => 'revisor',
            'tipo_licencia_ids' => [$this->tipoLicenciaA->id],
        ]);
        $resCreate->assertStatus(201);
        $newUserId = $resCreate->json('id');

        Sanctum::actingAs($this->admin);
        $resAssign = $this->putJson("/api/users/{$newUserId}/tipos-licencia", [
            'tipo_licencia_ids' => [$this->tipoLicenciaA->id, $this->tipoLicenciaB->id],
        ]);
        $resAssign->assertStatus(200);

        $this->assertDatabaseHas('revisor_tipo_licencia', [
            'user_id' => $newUserId,
            'tipo_licencia_id' => $this->tipoLicenciaB->id,
        ]);
    }

    /** 5. TipoLicencia Uniqueness Validation */
    public function test_tipo_licencia_enforces_unique_nombre_on_create_and_update(): void
    {
        Sanctum::actingAs($this->admin);
        $resCreateFail = $this->postJson('/api/tipos-licencia', [
            'nombre' => 'Médica',
            'dias_estimados' => 4,
        ]);
        $resCreateFail->assertStatus(422);

        Sanctum::actingAs($this->admin);
        $resUpdateFail = $this->putJson("/api/tipos-licencia/{$this->tipoLicenciaB->id}", [
            'nombre' => 'Médica',
        ]);
        $resUpdateFail->assertStatus(422);

        Sanctum::actingAs($this->admin);
        $resUpdateSame = $this->putJson("/api/tipos-licencia/{$this->tipoLicenciaA->id}", [
            'nombre' => 'Médica',
            'dias_estimados' => 7,
        ]);
        $resUpdateSame->assertStatus(200)->assertJsonPath('dias_estimados', 7);
    }
}
