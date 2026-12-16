<?php

namespace Modules\Egresados\Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class EgresadosModuleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.connections.mysql.database') === 'testing') {
            $envDb = 'bderpsenaempresa';
            $envFile = base_path('.env');
            if (file_exists($envFile)) {
                $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    if (str_starts_with(trim($line), 'DB_DATABASE=')) {
                        $envDb = trim(explode('=', $line, 2)[1]);
                        break;
                    }
                }
            }
            config(['database.connections.mysql.database' => $envDb]);
            \Illuminate\Support\Facades\DB::purge('mysql');
            \Illuminate\Support\Facades\DB::reconnect('mysql');
        }
    }

    /**
     * Prueba que las rutas públicas del módulo cargan correctamente (200 OK).
     */
    public function test_public_routes_status_ok(): void
    {
        $response = $this->get('/egresados');
        $response->assertStatus(200);

        $response = $this->get('/egresados/registro');
        $response->assertStatus(200);

        $response = $this->get('/egresados/create');
        $response->assertStatus(200);
    }

    /**
     * Prueba el acceso a las rutas de Superadmin con usuario autenticado.
     */
    public function test_superadmin_routes(): void
    {
        $user = User::whereHas('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin']))->first()
            ?? User::first();

        $this->actingAs($user);

        $response = $this->get('/egresados/dashboard');
        $response->assertStatus(200);

        $response = $this->get('/egresados/directorio');
        $response->assertStatus(200);

        $response = $this->get('/egresados/instructores');
        $response->assertStatus(200);

        $totalEncuestasCerradas = count(array_filter(
            \Modules\Egresados\Http\Controllers\EncuestasController::getAllEncuestas(),
            fn($encuesta) => strtoupper($encuesta['status'] ?? '') === 'CERRADA'
        ));
        $response = $this->get('/egresados/encuestas');
        $response->assertStatus(200)
            ->assertViewHas('totalCerradas', $totalEncuestasCerradas)
            ->assertSee('Cerradas');

        $response = $this->get('/egresados/reportes');
        $response->assertStatus(200);

        $response = $this->get('/egresados/eventos');
        $response->assertStatus(200)
            ->assertViewHas('totalCancelados')
            ->assertSee('Cancelados');

        $response = $this->get('/egresados/superadmin/noticias');
        $response->assertOk()->assertSee('min="' . date('Y-m-d') . '"', false);

        session(['custom_eventos' => [[
            'id' => 'EVT-TEST-EN-CURSO',
            'date' => '01/01/2999',
            'time' => '09:00 AM - 10:00 AM',
            'status' => 'EN CURSO',
        ], [
            'id' => 'EVT-TEST-PROGRAMADO',
            'date' => '01/01/2999',
            'time' => '09:00 AM - 10:00 AM',
            'status' => 'PROGRAMADO',
        ], [
            'id' => 'EVT-TEST-PROGRAMADO-FINALIZADO',
            'date' => '01/01/2020',
            'time' => '09:00 AM - 10:00 AM',
            'status' => 'PROGRAMADO',
        ], [
            'id' => 'EVT-TEST-CANCELADO',
            'date' => '01/01/2020',
            'time' => '09:00 AM - 10:00 AM',
            'status' => 'CANCELADO',
        ]]]);
        $eventos = collect(\Modules\Egresados\Http\Controllers\EventosController::getAllEventos());
        $this->assertSame('EN CURSO', $eventos->firstWhere('id', 'EVT-TEST-EN-CURSO')['status']);
        $this->assertSame('PROGRAMADO', $eventos->firstWhere('id', 'EVT-TEST-PROGRAMADO')['status']);
        $this->assertSame('REALIZADO', $eventos->firstWhere('id', 'EVT-TEST-PROGRAMADO-FINALIZADO')['status']);
        $this->assertSame('CANCELADO', $eventos->firstWhere('id', 'EVT-TEST-CANCELADO')['status']);

        $searchResponse = $this->getJson('/egresados/superadmin/eventos/egresados/buscar?search=EMILY');
        $searchResponse->assertOk()->assertJsonStructure(['results', 'has_more', 'page']);
    }

    /**
     * Prueba el acceso al panel del instructor.
     */
    public function test_instructor_routes(): void
    {
        $user = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.instructor'))->first()
            ?? User::first();

        $this->actingAs($user);

        $response = $this->get('/egresados/dashboard-instructor');
        $response->assertStatus(200);

        $response = $this->get('/egresados/instructor/directorio');
        $response->assertStatus(200);

        $response = $this->get('/egresados/instructor/encuestas');
        $totalEncuestasCerradas = count(array_filter(
            \Modules\Egresados\Http\Controllers\EncuestasController::getAllEncuestas(),
            fn($encuesta) => strtoupper($encuesta['status'] ?? '') === 'CERRADA'
        ));
        $response->assertStatus(200)
            ->assertViewHas('totalCerradas', $totalEncuestasCerradas)
            ->assertSee('Cerradas');

        $response = $this->get('/egresados/instructor/noticias');
        $response->assertOk()->assertSee('min="' . date('Y-m-d') . '"', false);

        $eventosResponse = $this->get('/egresados/instructor/eventos');
        $totalCancelados = count(array_filter(
            \Modules\Egresados\Http\Controllers\EventosController::getAllEventos(),
            fn($evento) => ($evento['status'] ?? '') === 'CANCELADO'
        ));
        $eventosResponse->assertOk()
            ->assertViewHas('totalCancelados', $totalCancelados)
            ->assertSee('Cancelados');

        $searchResponse = $this->getJson('/egresados/instructor/eventos/egresados/buscar?search=EMILY');
        $searchResponse->assertOk()->assertJsonStructure(['results', 'has_more', 'page']);
    }

    /**
     * Prueba el acceso al panel del egresado.
     */
    public function test_egresado_routes(): void
    {
        $user = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.egresado'))->first()
            ?? User::first();

        $this->actingAs($user);

        $response = $this->get('/egresados/dashboard-egresado');
        $response->assertStatus(200);

        $response = $this->get('/egresados/encuestas-egresado');
        $response->assertStatus(200);

        $response = $this->get('/egresados/oportunidades-egresado');
        $response->assertStatus(200);
    }

    public function test_expired_news_are_hidden_from_public_feed(): void
    {
        session(['custom_noticias' => [[
            'id' => 'NOT-TEST-EXPIRADA-PUBLICA',
            'title' => 'NOTICIA TEST QUE DEBE DESAPARECER',
            'status' => 'PUBLICADA',
            'date' => '1 ene 2020',
            'fecha_vigencia' => '01/01/2020',
        ]]]);

        $response = $this->get('/egresados');
        $response->assertOk()->assertDontSee('NOTICIA TEST QUE DEBE DESAPARECER');

        $user = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.egresado'))->first() ?? User::first();
        $this->actingAs($user);

        $dashboardResponse = $this->get('/egresados/dashboard-egresado');
        $dashboardResponse->assertOk()->assertDontSee('NOTICIA TEST QUE DEBE DESAPARECER');
    }

    public function test_survey_closes_automatically_after_deadline(): void
    {
        \Carbon\Carbon::setTestNow('2026-12-04 10:00:00');

        try {
            session(['custom_encuestas' => [[
                'id' => 'ENC-TEST-VENCIDA',
                'title' => 'Encuesta vencida de prueba',
                'fecha_cierre' => '2026-12-03',
                'status' => 'ACTIVA',
            ], [
                'id' => 'ENC-TEST-VIGENTE',
                'title' => 'Encuesta vigente de prueba',
                'fecha_cierre' => '2026-12-05',
                'status' => 'ACTIVA',
            ]]]);

            $encuestas = collect(\Modules\Egresados\Http\Controllers\EncuestasController::getAllEncuestas());
            $this->assertSame('CERRADA', $encuestas->firstWhere('id', 'ENC-TEST-VENCIDA')['status']);
            $this->assertTrue($encuestas->firstWhere('id', 'ENC-TEST-VENCIDA')['auto_cerrada']);
            $this->assertSame('ACTIVA', $encuestas->firstWhere('id', 'ENC-TEST-VIGENTE')['status']);

            $user = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.egresado'))->first() ?? User::first();
            $this->actingAs($user)
                ->from('/egresados/encuestas-egresado')
                ->post('/egresados/encuestas/ENC-TEST-VENCIDA/responder')
                ->assertRedirect('/egresados/encuestas-egresado')
                ->assertSessionHas('error');
        } finally {
            \Carbon\Carbon::setTestNow();
        }
    }
}
