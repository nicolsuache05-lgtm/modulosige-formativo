<?php

namespace Modules\Egresados\Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Modules\Egresados\Http\Controllers\EventosController;
use Tests\TestCase;

class EventosFlowTest extends TestCase
{
    private array $backupFiles = [];
    private mixed $originalCustomCache = null;
    private mixed $originalInvCache = null;

    private array $trackedFiles = [
        'sige_custom_eventos.json',
        'sige_eventos_rsvp.json',
        'sige_eventos_asistencia.json',
        'sige_invitaciones_eventos.json',
        'sige_notificaciones_cancelacion_eventos.json',
        'sige_notificaciones.json',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.connections.mysql.database') === 'testing') {
            $envDb = 'erpsenaempresacefa';
            $envFile = base_path('.env');
            if (file_exists($envFile)) {
                foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                    if (str_starts_with(trim($line), 'DB_DATABASE=')) {
                        $envDb = trim(explode('=', $line, 2)[1]);
                        break;
                    }
                }
            }
            config(['database.connections.mysql.database' => $envDb]);
            DB::purge('mysql');
            DB::reconnect('mysql');
        }

        $this->withoutMiddleware([
            \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
        ]);

        foreach ($this->trackedFiles as $filename) {
            $path = storage_path('app/' . $filename);
            $this->backupFiles[$filename] = is_file($path) ? file_get_contents($path) : null;
        }
        $this->originalCustomCache = Cache::get('sige_custom_eventos');
        $this->originalInvCache = Cache::get('sige_invitaciones_eventos');
    }

    protected function tearDown(): void
    {
        foreach ($this->trackedFiles as $filename) {
            $path = storage_path('app/' . $filename);
            $original = $this->backupFiles[$filename] ?? null;
            if ($original === null) {
                if (is_file($path)) {
                    @unlink($path);
                }
            } else {
                file_put_contents($path, $original);
            }
        }

        if ($this->originalCustomCache === null) {
            Cache::forget('sige_custom_eventos');
        } else {
            Cache::forever('sige_custom_eventos', $this->originalCustomCache);
        }

        if ($this->originalInvCache === null) {
            Cache::forget('sige_invitaciones_eventos');
        } else {
            Cache::forever('sige_invitaciones_eventos', $this->originalInvCache);
        }

        parent::tearDown();
    }

    private function extractXlsxSheetXml(string $binaryXlsx): string
    {
        $offset = 0;
        $len = strlen($binaryXlsx);
        while ($offset + 30 <= $len) {
            if (substr($binaryXlsx, $offset, 4) !== "PK\x03\x04") {
                break;
            }
            $compMethod = unpack('v', substr($binaryXlsx, $offset + 8, 2))[1];
            $compSize   = unpack('V', substr($binaryXlsx, $offset + 18, 4))[1];
            $fnLen      = unpack('v', substr($binaryXlsx, $offset + 26, 2))[1];
            $extraLen   = unpack('v', substr($binaryXlsx, $offset + 28, 2))[1];
            $fileName   = substr($binaryXlsx, $offset + 30, $fnLen);
            $dataOffset = $offset + 30 + $fnLen + $extraLen;
            $rawData    = substr($binaryXlsx, $dataOffset, $compSize);
            if ($fileName === 'xl/worksheets/sheet1.xml') {
                return $compMethod === 8 ? (string) @gzinflate($rawData) : $rawData;
            }
            $offset = $dataOffset + $compSize;
        }
        $this->fail('xl/worksheets/sheet1.xml not found in XLSX');
    }

    public function test_export_only_inscribed_attendance_and_cancellation_notifications(): void
    {
        Mail::fake();
        Queue::fake();

        $superadmin = User::whereHas('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin']))->firstOrFail();
        $instructor = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.instructor'))
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin']))
            ->firstOrFail();
        $egresado = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.egresado'))
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin', 'egresados.instructor']))
            ->firstOrFail();

        $eventId = 'EVT-TEST-' . uniqid();
        $emptyEventId = 'EVT-EMPTY-' . uniqid();

        EventosController::saveCustomEvento([
            'id' => $eventId,
            'title' => 'Encuentro E2E Eventos',
            'type' => 'Feria laboral',
            'date' => now()->addDays(5)->format('Y-m-d'),
            'time' => '09:00 AM - 02:00 PM',
            'location' => 'Auditorio CEFA',
            'program' => 'ADSO',
            'responsible' => 'Coordinación',
            'status' => 'PROGRAMADO',
            'cupo' => 50,
            'registrados' => 0,
            'pendientes' => 0,
            'rate' => '0%',
            'rate_num' => 0,
            'description' => 'Evento de prueba integral.',
        ]);

        EventosController::saveCustomEvento([
            'id' => $emptyEventId,
            'title' => 'Evento Sin Inscritos',
            'type' => 'Taller',
            'date' => now()->addDays(6)->format('Y-m-d'),
            'time' => '10:00 AM - 12:00 PM',
            'location' => 'Sala 1',
            'program' => 'ADSO',
            'responsible' => 'Instructor',
            'status' => 'PROGRAMADO',
            'cupo' => 30,
            'registrados' => 0,
            'pendientes' => 0,
            'rate' => '0%',
            'rate_num' => 0,
            'description' => 'Sin registros.',
        ]);

        $egresadoPerson = $egresado->person;
        $egresadoNombre = $egresadoPerson
            ? trim($egresadoPerson->first_name . ' ' . $egresadoPerson->first_last_name)
            : ($egresado->nickname ?? 'Egresado');
        $egresadoDoc = (string) ($egresadoPerson ? $egresadoPerson->document_number : 'No registra');
        $egresadoEmail = (string) ($egresadoPerson ? ($egresadoPerson->misena_email ?: $egresadoPerson->personal_email) : $egresado->email);

        // Graduate registers in $eventId ONLY
        $this->actingAs($egresado)
            ->postJson('/egresados/eventos/' . $eventId . '/responder', [
                'asistencia' => 'si',
                'modalidad' => 'Presencial',
                'telefono' => '3105551234',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        // Add second confirmed attendee directly in RSVP JSON for $eventId to verify both asistio / no_asistio
        $rsvpFile = EventosController::getRsvpFile();
        $rsvps = json_decode((string) file_get_contents($rsvpFile), true) ?: [];
        $rsvps[] = [
            'evento_id' => $eventId,
            'documento' => '1099887700',
            'nombre' => 'Laura Prueba Ausente',
            'email' => 'laura.ausente@example.com',
            'telefono' => '3115550000',
            'asistencia' => 'si',
            'modalidad' => 'Presencial',
            'created_at' => now()->toDateTimeString(),
        ];
        file_put_contents($rsvpFile, json_encode($rsvps, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // 1. Export Excel includes ONLY inscribed graduates (not unrelated DB apprentices or sample names)
        $exportEmpty = $this->actingAs($superadmin)->get("/egresados/superadmin/eventos/{$emptyEventId}/exportar");
        $exportEmpty->assertOk();
        $emptyXml = $this->extractXlsxSheetXml((string) $exportEmpty->getContent());
        $this->assertStringContainsString('Total Asistentes: 0', $emptyXml);
        $this->assertStringNotContainsString('Michi Galan Pisco', $emptyXml);

        // 3. Attendance registration by Instructor and Superadmin
        $showRes = $this->actingAs($instructor)->get("/egresados/instructor/eventos/{$eventId}");
        $showRes->assertOk()
            ->assertSee($egresadoNombre)
            ->assertSee('Laura Prueba Ausente');

        $key1 = EventosController::buildAttendeeKey($egresadoDoc, $egresadoEmail, $egresadoNombre);
        $key2 = EventosController::buildAttendeeKey('1099887700', 'laura.ausente@example.com', 'Laura Prueba Ausente');

        $this->actingAs($superadmin)
            ->post("/egresados/superadmin/eventos/{$eventId}/asistencia", [
                'asistencias' => [
                    $key1 => 'asistio',
                    $key2 => 'no_asistio',
                ],
                'observaciones' => [
                    $key1 => 'Ingreso puntual',
                    $key2 => 'No se presentó',
                ],
            ])
            ->assertRedirect(route('egresados.superadmin.eventos.show', ['id' => $eventId]));

        $exportResp = $this->actingAs($instructor)->get("/egresados/instructor/eventos/{$eventId}/exportar");
        $exportResp->assertOk();
        $xml = $this->extractXlsxSheetXml((string) $exportResp->getContent());
        $this->assertStringContainsString($egresadoNombre, $xml);
        $this->assertStringContainsString('Laura Prueba Ausente', $xml);
        $this->assertStringContainsString('Total Asistentes: 2', $xml);
        $this->assertStringContainsString('ASISTIÓ', $xml);
        $this->assertStringContainsString('NO ASISTIÓ', $xml);

        // 2. Cancelling event sends real notification (portal + mail attempt) to inscribed graduates
        $this->actingAs($superadmin)
            ->put("/egresados/superadmin/eventos/{$eventId}/cancelar", [
                'motivo_cancelacion' => 'Reprogramación por clima',
            ])
            ->assertRedirect(route('egresados.superadmin.eventos.index'))
            ->assertSessionHas('success');

        $cancelNotifs = EventosController::getNotificacionesCancelacionParaEgresado($egresadoDoc, $egresadoEmail);
        $this->assertCount(1, $cancelNotifs);
        $this->assertSame('Reprogramación por clima', $cancelNotifs[0]['motivo']);
        $this->assertSame('CANCELADO', EventosController::findEvento($eventId)['status']);

        $this->actingAs($egresado)
            ->get('/egresados/dashboard-egresado')
            ->assertOk()
            ->assertSee('Evento Cancelado: Encuentro E2E Eventos')
            ->assertSee('Reprogramación por clima');
    }

    public function test_invitation_creation_and_editing_by_superadmin_and_instructor(): void
    {
        Mail::fake();
        Queue::fake();

        $superadmin = User::whereHas('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin']))->firstOrFail();
        $instructor = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.instructor'))
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin']))
            ->firstOrFail();
        $egresado = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.egresado'))
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin', 'egresados.instructor']))
            ->firstOrFail();

        $eventId = 'EVT-INV-' . uniqid();
        EventosController::saveCustomEvento([
            'id' => $eventId,
            'title' => 'Jornada Actualización ADSO',
            'type' => 'Seminario',
            'date' => now()->addDays(7)->format('Y-m-d'),
            'time' => '08:00 AM - 12:00 PM',
            'location' => 'Auditorio A',
            'program' => 'ADSO',
            'responsible' => 'Instructor',
            'status' => 'PROGRAMADO',
            'cupo' => 80,
            'registrados' => 0,
            'pendientes' => 0,
            'rate' => '0%',
            'rate_num' => 0,
            'description' => 'Descripción inicial.',
        ]);

        // Send invitation from Instructor
        $this->actingAs($instructor)
            ->post("/egresados/instructor/eventos/{$eventId}/invitar", [
                'tipo_destinatario' => 'todos',
                'mensaje' => 'Invitación inicial del instructor',
            ])
            ->assertRedirect(route('egresados.instructor.eventos.index'));

        $inv = EventosController::getInvitacionesEventos()[$eventId] ?? null;
        $this->assertNotNull($inv);
        $this->assertSame('Invitación inicial del instructor', $inv['mensaje']);

        // Edit existing invitation as Superadmin
        $this->actingAs($superadmin)
            ->put("/egresados/superadmin/eventos/{$eventId}/invitacion", [
                'title' => 'Jornada Actualización ADSO (Actualizada)',
                'mensaje' => 'Nuevo horario y auditorio confirmado',
                'date' => now()->addDays(8)->format('Y-m-d'),
                'time' => '02:00 PM - 05:00 PM',
                'location' => 'Auditorio Principal CEFA',
                'program' => 'Tecnología ADSO',
                'tipo_destinatario' => 'programa',
                'filtro_programa' => 'ADSO',
            ])
            ->assertRedirect(route('egresados.superadmin.eventos.index'))
            ->assertSessionHas('success');

        $updatedInv = EventosController::getInvitacionesEventos()[$eventId] ?? null;
        $this->assertNotNull($updatedInv);
        $this->assertSame('Jornada Actualización ADSO (Actualizada)', $updatedInv['title']);
        $this->assertSame('Nuevo horario y auditorio confirmado', $updatedInv['mensaje']);
        $this->assertSame('Auditorio Principal CEFA', $updatedInv['location']);
        $this->assertTrue((bool) ($updatedInv['editada'] ?? false));

        // Graduate dashboard reflects edited invitation
        $this->actingAs($egresado)
            ->get('/egresados/dashboard-egresado')
            ->assertOk()
            ->assertSee('Jornada Actualización ADSO (Actualizada)')
            ->assertSee('Nuevo horario y auditorio confirmado');
    }
}
