<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Modules\Egresados\Http\Controllers\EncuestasController;
use Modules\Egresados\Http\Middleware\CheckEgresadosRole;
use Modules\Egresados\Http\Middleware\PreventBackHistory;
use Modules\Egresados\Http\Middleware\SigeSessionTimeout;
use Modules\Egresados\Models\EncuestaEnvio;
use Modules\Egresados\Models\EncuestaRespuesta;
use Tests\TestCase;

class EgresadoSurveyWorkflowTest extends TestCase
{
    private User $egresado;
    private array $survey;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => true,
        ]);
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('nickname')->nullable();
            $table->unsignedBigInteger('person_id')->nullable();
            $table->string('email')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });

        $migration = require base_path('database/migrations/2026_12_06_000001_create_egresado_encuesta_responses_tables.php');
        $migration->up();
        Cache::flush();

        $this->egresado = User::create([
            'name' => 'Egresado de prueba',
            'email' => 'egresado-' . Str::uuid() . '@example.test',
            'password' => 'secret',
        ]);

        $this->survey = [
            'id' => 'ENC-TEST-' . Str::upper(Str::random(8)),
            'title' => 'Encuesta de prueba',
            'full_title' => 'Encuesta de prueba',
            'status' => 'ACTIVA',
            'fecha_cierre' => '31/12/2099',
            'enviadas' => 1,
            'preguntas' => [
                [
                    'id' => 'question-choice',
                    'texto' => '¿Cuál es tu opción?',
                    'tipo' => 'opcion_multiple',
                    'opciones' => ['Opción A', 'Opción B'],
                    'obligatoria' => true,
                ],
                [
                    'id' => 'question-checkboxes',
                    'texto' => 'Selecciona los temas',
                    'tipo' => 'casillas',
                    'opciones' => ['Tema 1', 'Tema 2'],
                    'obligatoria' => true,
                ],
                [
                    'id' => 'question-text',
                    'texto' => 'Comentario',
                    'tipo' => 'texto_corto',
                    'obligatoria' => false,
                ],
            ],
        ];

        session(['custom_encuestas' => [$this->survey]]);
        $this->withoutMiddleware([
            CheckEgresadosRole::class,
            PreventBackHistory::class,
            SigeSessionTimeout::class,
        ]);
    }

    public function test_answers_are_validated_persisted_once_and_used_for_results(): void
    {
        $this->actingAs($this->egresado);

        $this->postJson(route('egresados.encuestas.responder', $this->survey['id']), [
            'encuesta_id' => $this->survey['id'],
            'respuestas' => [0 => 'Opción A'],
        ])->assertUnprocessable();

        $this->assertDatabaseCount('egresado_encuesta_envios', 0);

        $this->postJson(route('egresados.encuestas.responder', $this->survey['id']), [
            'encuesta_id' => $this->survey['id'],
            'respuestas' => [
                0 => 'Opción A',
                1 => ['Tema 1', 'Tema 2'],
                2 => 'Comentario de prueba',
            ],
        ])->assertOk()
            ->assertJsonPath('success', true);

        $submission = EncuestaEnvio::where('survey_id', $this->survey['id'])->firstOrFail();
        $this->assertSame($this->egresado->id, $submission->user_id);
        $this->assertSame(3, EncuestaRespuesta::where('submission_id', $submission->id)->count());

        $this->postJson(route('egresados.encuestas.responder', $this->survey['id']), [
            'encuesta_id' => $this->survey['id'],
            'respuestas' => [
                0 => 'Opción B',
                1 => ['Tema 2'],
            ],
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'Ya respondiste esta encuesta.');

        $results = EncuestasController::getSurveyResults($this->survey);
        $this->assertSame(1, $results['participantes']);
        $this->assertSame(100.0, $results['preguntas_resultados'][0]['respuestas'][0]['porcentaje']);
        $this->assertSame('Comentario de prueba', $results['preguntas_resultados'][2]['respuestas_texto'][0]);

        $this->get(route('egresados.superadmin.encuestas.resultados', $this->survey['id']))
            ->assertOk()
            ->assertSee('Comentario de prueba')
            ->assertSee('Participantes');
    }

    public function test_closed_survey_rejects_responses_but_retains_result_access(): void
    {
        $this->survey['status'] = 'CERRADA';
        session(['custom_encuestas' => [$this->survey]]);
        $this->actingAs($this->egresado);

        $this->postJson(route('egresados.encuestas.responder', $this->survey['id']), [
            'encuesta_id' => $this->survey['id'],
            'respuestas' => [
                0 => 'Opción A',
                1 => ['Tema 1'],
            ],
        ])->assertUnprocessable()
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('egresado_encuesta_envios', 0);
        $this->get(route('egresados.superadmin.encuestas.resultados', $this->survey['id']))
            ->assertOk()
            ->assertSee('CERRADA')
            ->assertSee('Participantes');
    }
}
