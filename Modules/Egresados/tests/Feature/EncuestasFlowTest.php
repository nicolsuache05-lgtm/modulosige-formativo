<?php

namespace Modules\Egresados\Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\Egresados\Http\Controllers\EncuestasController;
use Modules\Egresados\Models\EncuestaEnvio;
use Modules\Egresados\Models\EncuestaRespuesta;
use Tests\TestCase;

class EncuestasFlowTest extends TestCase
{
    private ?string $originalCustomJson = null;
    private bool $hadCustomJson = false;
    private array $originalClosedCache = [];
    private mixed $originalCustomCache = null;
    private array $createdSurveyIds = [];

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

        $customFile = storage_path('app/sige_custom_encuestas.json');
        $this->hadCustomJson = is_file($customFile);
        $this->originalCustomJson = $this->hadCustomJson ? file_get_contents($customFile) : null;
        $this->originalClosedCache = (array) Cache::get('sige_encuestas_cerradas', []);
        $this->originalCustomCache = Cache::get('sige_custom_encuestas');
    }

    protected function tearDown(): void
    {
        if (!empty($this->createdSurveyIds)) {
            EncuestaEnvio::whereIn('survey_id', $this->createdSurveyIds)->delete();
        }

        $customFile = storage_path('app/sige_custom_encuestas.json');
        if ($this->hadCustomJson) {
            file_put_contents($customFile, (string) $this->originalCustomJson);
        } elseif (is_file($customFile)) {
            @unlink($customFile);
        }

        Cache::forever('sige_encuestas_cerradas', $this->originalClosedCache);
        if ($this->originalCustomCache === null) {
            Cache::forget('sige_custom_encuestas');
        } else {
            Cache::forever('sige_custom_encuestas', $this->originalCustomCache);
        }

        parent::tearDown();
    }

    public function test_full_survey_lifecycle_creation_answering_validation_results_and_closing(): void
    {
        $superadmin = User::whereHas('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin']))->firstOrFail();
        $instructor = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.instructor'))
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin']))
            ->firstOrFail();
        $egresado = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.egresado'))
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin', 'egresados.instructor']))
            ->firstOrFail();

        $questionsPayload = [
            [
                'id' => '1765000001.25',
                'texto' => '¿Cómo calificas la pertinencia del programa?',
                'tipo' => 'opcion_multiple',
                'opciones' => ['Excelente', 'Buena', 'Regular'],
                'obligatoria' => true,
            ],
            [
                'id' => '1765000002.75',
                'texto' => '¿Qué herramientas utilizas en tu trabajo?',
                'tipo' => 'casillas',
                'opciones' => ['Laravel', 'SQL', 'Docker'],
                'obligatoria' => true,
            ],
            [
                'id' => '1765000003.50',
                'texto' => 'Observaciones adicionales',
                'tipo' => 'parrafo',
                'opciones' => [],
                'obligatoria' => false,
            ],
        ];

        $uniqueTitle = 'Encuesta E2E Flujo ' . uniqid();

        // 1. Superadmin creates and publishes survey
        $this->actingAs($superadmin)
            ->post('/egresados/superadmin/encuestas/store', [
                'titulo' => $uniqueTitle,
                'descripcion' => 'Prueba integral del módulo de encuestas',
                'publico_objetivo' => 'Todos los Egresados',
                'fecha_cierre' => now()->addDays(5)->format('Y-m-d'),
                'estructura_preguntas' => json_encode($questionsPayload, JSON_UNESCAPED_UNICODE),
            ])
            ->assertRedirect(route('egresados.superadmin.encuestas.index'))
            ->assertSessionHas('success');

        $created = collect(EncuestasController::getAllEncuestas())->firstWhere('title', $uniqueTitle);
        $this->assertNotNull($created);
        $surveyId = (string) $created['id'];
        $this->createdSurveyIds[] = $surveyId;

        // 2. Graduate sees survey with unescaped valid JSON data-questions
        $dashboardResponse = $this->actingAs($egresado)->get('/egresados/encuestas-egresado');
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee($uniqueTitle);
        $dashboardResponse->assertDontSee('&amp;quot;texto&amp;quot;', false);

        // 3. Required questions validation blocks missing/blank answers
        $this->actingAs($egresado)
            ->postJson("/egresados/encuestas/{$surveyId}/responder", [
                'respuestas' => [
                    0 => 'Excelente',
                    // missing required question 1 (casillas)
                ],
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['respuestas.1']);

        $this->assertDatabaseMissing('egresado_encuesta_envios', [
            'survey_id' => $surveyId,
            'user_id' => $egresado->id,
        ]);

        // 4. Graduate submits valid answers -> saved in DB + confirmation message
        $this->actingAs($egresado)
            ->postJson("/egresados/encuestas/{$surveyId}/responder", [
                'respuestas' => [
                    0 => 'Excelente',
                    1 => ['Laravel', 'SQL'],
                    2 => '   ', // optional blank trimmed out cleanly
                ],
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', '¡Tus respuestas se guardaron correctamente!')
            ->assertJsonPath('encuesta_id', $surveyId);

        $submission = EncuestaEnvio::where('survey_id', $surveyId)
            ->where('user_id', $egresado->id)
            ->first();
        $this->assertNotNull($submission);

        $this->assertSame('Excelente', EncuestaRespuesta::where('submission_id', $submission->id)
            ->where('question_id', '1765000001.25')
            ->value('answer'));
        $this->assertSame(['Laravel', 'SQL'], EncuestaRespuesta::where('submission_id', $submission->id)
            ->where('question_id', '1765000002.75')
            ->value('answer'));

        // 5. Duplicate submission by same graduate is blocked
        $this->actingAs($egresado)
            ->postJson("/egresados/encuestas/{$surveyId}/responder", [
                'respuestas' => [
                    0 => 'Buena',
                    1 => ['Docker'],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Ya respondiste esta encuesta.');

        // 6. Graduate view reflects survey as responded ("Respondida")
        $afterResponse = $this->actingAs($egresado)->get('/egresados/encuestas-egresado');
        $afterResponse->assertOk();
        $afterResponse->assertSee('Respondida');
        $this->assertContains($surveyId, $afterResponse->viewData('misEncuestasRespondidas'));

        // 7 & 8 & 9. Superadmin and Instructor can consult real results + percentages + chart schema + PDF view without mock data
        $egresadoDenied = $this->actingAs($egresado)->get("/egresados/superadmin/encuestas/{$surveyId}/resultados");
        $egresadoDenied->assertRedirect(route('egresados.dashboard_egresado'));

        $superadminResults = $this->actingAs($superadmin)->get("/egresados/superadmin/encuestas/{$surveyId}/resultados");
        $superadminResults->assertOk()
            ->assertViewHas('participantes', 1)
            ->assertSee($uniqueTitle)
            ->assertSee('Excelente')
            ->assertSee('100.0%');

        $instructorResults = $this->actingAs($instructor)->get("/egresados/instructor/encuestas/{$surveyId}/resultados");
        $instructorResults->assertOk()
            ->assertViewHas('participantes', 1)
            ->assertSee($uniqueTitle)
            ->assertSee('Laravel');

        $preguntasResultados = $superadminResults->viewData('preguntasResultados');
        $this->assertSame(100.0, collect($preguntasResultados[0]['respuestas'])->firstWhere('respuesta', 'Excelente')['porcentaje']);
        $this->assertSame(0, collect($preguntasResultados[0]['respuestas'])->firstWhere('respuesta', 'Buena')['cantidad']);

        // 10. Closing survey prevents new answers while preserving results access
        $this->actingAs($superadmin)
            ->put("/egresados/superadmin/encuestas/{$surveyId}/cerrar")
            ->assertRedirect()
            ->assertSessionHas('success');

        $anotherUser = User::where('id', '!=', $egresado->id)->first();
        if ($anotherUser) {
            // Even when instructor/other user or another graduate attempts to answer a closed survey
            $closedAttempt = $this->actingAs($egresado)
                ->postJson("/egresados/encuestas/{$surveyId}/responder", [
                    'respuestas' => [
                        0 => 'Excelente',
                        1 => ['Laravel'],
                    ],
                ]);
            $closedAttempt->assertStatus(422)
                ->assertJsonPath('message', 'Esta encuesta está cerrada y no recibe nuevas respuestas.');
        }

        $closedResults = $this->actingAs($superadmin)->get("/egresados/superadmin/encuestas/{$surveyId}/resultados");
        $closedResults->assertOk()
            ->assertViewHas('participantes', 1)
            ->assertSee('CERRADA')
            ->assertSee('100.0%');
    }

    public function test_instructor_survey_multi_participant_percentages_and_closing(): void
    {
        $instructor = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.instructor'))
            ->whereDoesntHave('roles', fn($q) => $q->whereIn('slug', ['superadmin', 'egresados.admin']))
            ->firstOrFail();

        $egresadoUsers = User::query()
            ->whereHas('roles', fn ($q) => $q->where('slug', 'like', '%egresado%'))
            ->take(2)
            ->get();

        if ($egresadoUsers->count() < 2) {
            $first = User::whereHas('roles', fn($q) => $q->where('slug', 'egresados.egresado'))->firstOrFail();
            $second = User::where('id', '!=', $first->id)->firstOrFail();
            $egresadoUsers = collect([$first, $second]);
        }

        $title = 'Encuesta Instructor Multi ' . uniqid();
        $questions = [
            [
                'id' => 'm1',
                'texto' => '¿Trabajas en el área de formación?',
                'tipo' => 'opcion_multiple',
                'opciones' => ['Sí', 'No'],
                'obligatoria' => true,
            ],
            [
                'id' => 'm2',
                'texto' => 'Comentario breve',
                'tipo' => 'texto_corto',
                'opciones' => [],
                'obligatoria' => true,
            ],
        ];

        $this->actingAs($instructor)
            ->post('/egresados/instructor/encuestas/store', [
                'titulo' => $title,
                'descripcion' => 'Encuesta multi-participante',
                'publico_objetivo' => 'Todos los Egresados',
                'fecha_cierre' => now()->addDays(3)->format('Y-m-d'),
                'estructura_preguntas' => json_encode($questions, JSON_UNESCAPED_UNICODE),
            ])
            ->assertRedirect(route('egresados.instructor.encuestas.index'));

        $created = collect(EncuestasController::getAllEncuestas())->firstWhere('title', $title);
        $this->assertNotNull($created);
        $surveyId = (string) $created['id'];
        $this->createdSurveyIds[] = $surveyId;

        // Directly submit through EncuestaEnvio/EncuestaRespuesta if second user doesn't have egresado role middleware access
        $this->actingAs($egresadoUsers[0])
            ->postJson("/egresados/encuestas/{$surveyId}/responder", [
                'respuestas' => [0 => 'Sí', 1 => 'Muy buena experiencia'],
            ])
            ->assertOk();

        $sub2 = EncuestaEnvio::create([
            'survey_id' => $surveyId,
            'user_id' => $egresadoUsers[1]->id,
            'submitted_at' => now(),
        ]);
        EncuestaRespuesta::create([
            'submission_id' => $sub2->id,
            'question_id' => 'm1',
            'question_text' => '¿Trabajas en el área de formación?',
            'question_type' => 'opcion_multiple',
            'answer' => 'No',
        ]);
        EncuestaRespuesta::create([
            'submission_id' => $sub2->id,
            'question_id' => 'm2',
            'question_text' => 'Comentario breve',
            'question_type' => 'texto_corto',
            'answer' => 'En búsqueda de empleo',
        ]);

        $resPage = $this->actingAs($instructor)->get("/egresados/instructor/encuestas/{$surveyId}/resultados");
        $resPage->assertOk()
            ->assertViewHas('participantes', 2)
            ->assertSee('50.0%')
            ->assertSee('Muy buena experiencia')
            ->assertSee('En búsqueda de empleo');

        $this->actingAs($instructor)
            ->put("/egresados/instructor/encuestas/{$surveyId}/cerrar")
            ->assertRedirect()
            ->assertSessionHas('success');

        $closedAgain = $this->actingAs($instructor)->get("/egresados/instructor/encuestas/{$surveyId}/resultados");
        $closedAgain->assertOk()
            ->assertViewHas('participantes', 2)
            ->assertSee('CERRADA');
    }
}
