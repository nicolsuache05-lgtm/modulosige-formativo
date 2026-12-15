<?php

namespace Modules\Egresados\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EncuestasController extends Controller
{
    /**
     * Ruta al archivo persistente de encuestas creadas por Admin o Superadmin.
     */
    public static function getCustomEncuestasFile(): string
    {
        return storage_path('app/sige_custom_encuestas.json');
    }

    /**
     * Parsea la fecha límite o de cierre de una encuesta para determinar su vigencia.
     */
    public static function parseSurveyClosingDate(?string $dateStr): ?\Carbon\Carbon
    {
        if (empty($dateStr)) return null;
        $dateStr = trim($dateStr);
        try {
            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dateStr, $m)) {
                return \Carbon\Carbon::createFromDate((int)$m[3], (int)$m[2], (int)$m[1])->endOfDay();
            }
            if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $dateStr, $m)) {
                return \Carbon\Carbon::createFromDate((int)$m[1], (int)$m[2], (int)$m[3])->endOfDay();
            }
            return \Carbon\Carbon::parse($dateStr)->endOfDay();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Listado base predeterminado de encuestas institucionales del sistema.
     */
    public static function getDefaultEncuestas(): array
    {
        return [
            [
                'id' => 'ENC-025',
                'title' => 'Inserción Laboral ADSO',
                'full_title' => 'Encuesta Inserción Laboral 2026',
                'description' => 'Diagnóstico de inserción y estabilidad en el mercado de software para egresados ADSO.',
                'date' => '01/11/2026',
                'fecha_cierre' => '30/11/2026',
                'status' => 'ACTIVA',
                'status_pill' => 'status-green',
                'target' => 'Egresado ADSO',
                'creado_por' => 'Carlos Mendoza (Instructor)',
                'enviadas' => 120,
                'respondidas' => 90,
                'pendientes' => 30,
                'rate' => '75%',
                'rate_num' => 75,
                'url' => 'https://forms.office.com/r/sample1',
                'category' => 'laboral',
            ],
            [
                'id' => 'ENC-024',
                'title' => 'Impacto y Empleabilidad 2026',
                'full_title' => 'Seguimiento Impacto Productivo 2026',
                'description' => 'Evaluación de competencias técnicas y salariales en el sector agroindustrial.',
                'date' => '25/10/2026',
                'fecha_cierre' => '20/11/2026',
                'status' => 'ACTIVA',
                'status_pill' => 'status-green',
                'target' => 'Egresados Tecnólogos',
                'creado_por' => 'Carlos Mendoza (Instructor)',
                'enviadas' => 80,
                'respondidas' => 68,
                'pendientes' => 12,
                'rate' => '85%',
                'rate_num' => 85,
                'url' => 'https://forms.office.com/r/sample2',
                'category' => 'laboral',
            ],
            [
                'id' => 'ENC-023',
                'title' => 'Satisfacción Formativa CEFA',
                'full_title' => 'Evaluación de Calidad Formativa CEFA',
                'description' => 'Percepción de egresados sobre la pertinencia de las instalaciones y docentes del CEFA.',
                'date' => '10/10/2026',
                'fecha_cierre' => '31/10/2026',
                'status' => 'CERRADA',
                'status_pill' => 'status-gray',
                'target' => 'Todas las Especialidades',
                'creado_por' => 'Coordinación Académica (Super Admin)',
                'enviadas' => 150,
                'respondidas' => 105,
                'pendientes' => 45,
                'rate' => '70%',
                'rate_num' => 70,
                'url' => 'https://forms.office.com/r/sample3',
                'category' => 'institucional',
            ],
            [
                'id' => 'ENC-022',
                'title' => 'Competencias Blandas e Idiomas',
                'full_title' => 'Diagnóstico de Habilidades y Bilingüismo',
                'description' => 'Nivel de dominio de inglés y habilidades de trabajo en equipo en el puesto de trabajo.',
                'date' => '10/03/2026',
                'fecha_cierre' => '10/03/2026',
                'status' => 'CERRADA',
                'status_pill' => 'status-gray',
                'target' => 'Egresados ADSO / Multimedia',
                'creado_por' => 'Carlos Mendoza (Instructor)',
                'enviadas' => 95,
                'respondidas' => 88,
                'pendientes' => 7,
                'rate' => '92%',
                'rate_num' => 92,
                'url' => '',
                'category' => 'institucional',
            ],
            [
                'id' => 'ENC-021',
                'title' => 'Emprendimiento Fondo Emprender',
                'full_title' => 'Sondeo de Proyectos Productivos',
                'description' => 'Monitoreo de unidades productivas y emprendimientos rurales creados por egresados.',
                'date' => '15/02/2026',
                'fecha_cierre' => '15/02/2026',
                'status' => 'CERRADA',
                'status_pill' => 'status-gray',
                'target' => 'Egresados Emprendedores',
                'creado_por' => 'Coordinación de Emprendimiento (Super Admin)',
                'enviadas' => 60,
                'respondidas' => 42,
                'pendientes' => 18,
                'rate' => '70%',
                'rate_num' => 70,
                'url' => '',
                'category' => 'laboral',
            ],
        ];
    }

    /**
     * Obtiene las encuestas creadas dinámicamente por Administradores o Superadministradores.
     */
    public static function getCustomEncuestas(): array
    {
        $file = self::getCustomEncuestasFile();
        $fileList = [];
        if (file_exists($file)) {
            $content = @file_get_contents($file);
            $fileList = json_decode($content, true) ?: [];
        }

        $cacheList = [];
        try {
            $cacheList = \Illuminate\Support\Facades\Cache::get('sige_custom_encuestas', []);
        } catch (\Throwable $e) {}

        $sessionCustom = [];
        try {
            $sessionCustom = session('custom_encuestas', []);
        } catch (\Throwable $e) {}

        $sessionNuevas = [];
        try {
            $sessionNuevas = session('nuevas_encuestas', []);
        } catch (\Throwable $e) {}

        $combined = [];
        foreach ((file_exists($file) ? $fileList : (array)$cacheList) as $enc) {
            if (!empty($enc['id']) && !isset($combined[$enc['id']])) {
                $combined[$enc['id']] = $enc;
            }
        }

        return array_values($combined);
    }

    /**
     * Guarda o actualiza una encuesta creada por Admin o Superadmin en almacenamiento compartido.
     */
    public static function saveCustomEncuesta(array $encuesta): void
    {
        $custom = self::getCustomEncuestas();
        $found = false;
        foreach ($custom as &$c) {
            if ($c['id'] === $encuesta['id']) {
                $c = $encuesta;
                $found = true;
                break;
            }
        }
        unset($c);

        if (!$found) {
            array_unshift($custom, $encuesta);
        }

        $file = self::getCustomEncuestasFile();
        if (file_put_contents($file, json_encode($custom, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), LOCK_EX) === false) { throw new \RuntimeException("No se pudo guardar el registro compartido."); }
        
        try {
            \Illuminate\Support\Facades\Cache::forever('sige_custom_encuestas', $custom);
        } catch (\Throwable $e) {}

        try {
            session(['custom_encuestas' => $custom]);
            session(['nuevas_encuestas' => $custom]);
            session(['encuestas_creadas_count' => count($custom) + 25]);
        } catch (\Throwable $e) {}
    }

    /**
     * Obtiene todas las encuestas combinadas (creadas + predeterminadas) con su estado actualizado.
     */
    public static function getAllEncuestas(): array
    {
        $custom = self::getCustomEncuestas();
        $defaults = self::getDefaultEncuestas();

        $cerradas = [];
        try {
            $cerradas = session('encuestas_cerradas', []);
        } catch (\Throwable $e) {}

        $cerradasCache = [];
        try {
            $cerradasCache = \Illuminate\Support\Facades\Cache::get('sige_encuestas_cerradas', []);
        } catch (\Throwable $e) {}

        $todasCerradas = array_unique(array_merge((array)$cerradas, (array)$cerradasCache));

        $customIds = array_column($custom, 'id');
        $filteredDefaults = array_filter($defaults, fn($d) => !in_array($d['id'], $customIds));

        $all = array_values(array_merge($custom, $filteredDefaults));

        $dbCounts = [];
        try {
            $dbCounts = \Modules\Egresados\Models\EncuestaEnvio::query()
                ->selectRaw('survey_id, COUNT(DISTINCT user_id) as total')
                ->groupBy('survey_id')
                ->pluck('total', 'survey_id')
                ->toArray();
        } catch (\Throwable $e) {}

        $jsonCounts = [];
        $respFile = storage_path('app/sige_respuestas_encuestas.json');
        if (file_exists($respFile)) {
            $respList = json_decode(@file_get_contents($respFile), true) ?: [];
            $seenBySurvey = [];
            foreach ($respList as $r) {
                $sid = (string)($r['encuesta_id'] ?? $r['survey_id'] ?? '');
                $uid = (string)($r['user_id'] ?? $r['egresado_id'] ?? uniqid());
                if ($sid !== '') {
                    $seenBySurvey[$sid][$uid] = true;
                }
            }
            foreach ($seenBySurvey as $sid => $users) {
                $jsonCounts[$sid] = count($users);
            }
        }

        $now = \Carbon\Carbon::now();
        foreach ($all as &$enc) {
            $sid = (string)($enc['id'] ?? '');
            $realCount = max((int)($dbCounts[$sid] ?? 0), (int)($jsonCounts[$sid] ?? 0));
            if ($realCount > 0 || in_array($sid, $customIds, true)) {
                $enviadas = (int)($enc['enviadas'] ?? 0);
                $enc['respondidas'] = $realCount;
                $enc['pendientes'] = max(0, $enviadas - $realCount);
                $enc['tasa_respuesta'] = $enviadas > 0 ? min(100, round(($realCount / $enviadas) * 100)) . '%' : '0%';
            }
            if (in_array($enc['id'], $todasCerradas)) {
                $enc['status'] = 'CERRADA';
                $enc['status_pill'] = 'status-gray';
            } else {
                // Cierre automático si la fecha límite de la encuesta ya venció
                $cierreCarbon = self::parseSurveyClosingDate($enc['fecha_cierre'] ?? ($enc['date'] ?? null));
                if ($cierreCarbon && $cierreCarbon->lessThanOrEqualTo($now)) {
                    $enc['status'] = 'CERRADA';
                    $enc['status_pill'] = 'status-gray';
                    $enc['auto_cerrada'] = true;
                }
            }
        }
        unset($enc);

        return $all;
    }

    /**
     * Valida si el público objetivo corresponde a "Todos los Egresados" o a cualquier ficha/programa de formación.
     * Permite seleccionar cualquier ficha del listado o digitar una ficha válida.
     */
    public static function publicoGeneral(string $target): bool
    {
        return in_array(mb_strtolower(trim($target)), ['todos los egresados', 'todos los egresados (general cefa)', 'todas las especialidades', 'todos', 'general'], true);
    }

    public static function codigoFicha(string $target): ?string
    {
        return preg_match('/^(?:Ficha\s*[:#]?\s*)?(\d{4,8})(?:\s*[-—].*)?$/iu', trim($target), $m) ? $m[1] : null;
    }

    public static function destinatariosEncuesta(string $target)
    {
        $query = \Modules\SICA\Entities\Apprentice::query()
            ->whereHas('person.users.roles', fn($q) => $q->where('slug', 'egresados.egresado'));
        if (self::publicoGeneral($target)) return $query;
        $code = self::codigoFicha($target);
        return $code === null ? $query->whereRaw('1 = 0') : $query->whereHas('course', fn($q) => $q->where('code', $code));
    }

    public static function encuestaPermitida(array $encuesta, $user): bool
    {
        if (!$user || !$user->person_id || !$user->roles()->where('slug', 'egresados.egresado')->exists()) return false;
        if (self::publicoGeneral((string)($encuesta['target'] ?? ''))) return true;
        return self::destinatariosEncuesta((string)($encuesta['target'] ?? ''))
            ->where('person_id', $user->person_id)->exists();
    }

    public static function isValidPublicoObjetivo(?string $target): bool
    {
        if (!$target) return false;
        if (self::publicoGeneral($target)) return true;
        $code = self::codigoFicha($target);
        return $code !== null && \Modules\SICA\Entities\Course::where('code', $code)->exists();
    }

    /**
     * Muestra la vista principal de Gestión de Encuestas para el Superadmin.
     */
    public function index(Request $request)
    {
        $encuestas = self::getAllEncuestas();
        $totalCreadas = count($encuestas);
        $totalEnviadas = 0;
        $totalPendientes = 0;
        $totalRespondidas = 0;
        $totalCerradas = count(array_filter($encuestas, fn($encuesta) => strtoupper($encuesta['status'] ?? '') === 'CERRADA'));

        foreach ($encuestas as $e) {
            $totalEnviadas += (int)($e['enviadas'] ?? 0);
            $totalPendientes += (int)($e['pendientes'] ?? 0);
            $totalRespondidas += (int)($e['respondidas'] ?? 0);
        }
        if ($totalEnviadas === 0) {
            $totalEnviadas = 320;
            $totalPendientes = 78;
            $totalRespondidas = 242;
        }

        $tasaRespuestaGeneral = $totalEnviadas > 0 ? round(($totalRespondidas / $totalEnviadas) * 100) . '%' : '75%';

        // Obtener cursos/fichas con aprendices en el ERP SENA
        try {
            $courses = \Modules\SICA\Entities\Course::with('program')
                ->whereHas('apprentices')
                ->orderBy('code')
                ->get();
            if ($courses->isEmpty()) {
                $courses = \Modules\SICA\Entities\Course::with('program')->orderBy('code')->get();
            }
        } catch (\Throwable $e) {
            $courses = collect([]);
        }

        return view('egresados::superadmin.encuestas.index', compact(
            'encuestas',
            'courses',
            'totalCreadas',
            'totalEnviadas',
            'totalPendientes',
            'totalRespondidas',
            'totalCerradas',
            'tasaRespuestaGeneral'
        ));
    }

    /**
     * Guarda una nueva encuesta institucional creada por el superadministrador con su estructura nativa de preguntas.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo'               => ['required','string','min:10','max:255','regex:/\p{L}/u'],
            'descripcion'          => ['nullable','string','min:20','regex:/\p{L}/u'],
            'publico_objetivo'     => 'required|string|max:200',
            'fecha_cierre'         => 'required|date|after_or_equal:today',
            'url_formulario'       => 'nullable|url|max:500',
            'estructura_preguntas' => 'required|json',
        ], [
            'titulo.min' => 'El título debe tener al menos 10 caracteres.',
            'titulo.regex' => 'El título debe contener letras.',
            'descripcion.min' => 'La descripción debe tener al menos 20 caracteres.',
            'descripcion.regex' => 'La descripción debe contener letras.',
            'titulo.required'           => 'El título de la encuesta es obligatorio.',
            'publico_objetivo.required' => 'Debe indicar el público objetivo.',
            'fecha_cierre.required'     => 'Debe definir la fecha de cierre.',
            'url_formulario.url'        => 'El enlace del formulario debe ser una URL válida.',
        ]);

        $estructura = json_decode($request->input('estructura_preguntas'), true);
        $validator = \Illuminate\Support\Facades\Validator::make(['preguntas' => $estructura], [
            'preguntas' => 'required|array|min:1',
            'preguntas.*.texto' => ['required','string','min:10','regex:/\p{L}/u'],
            'preguntas.*.tipo' => 'required|in:opcion_multiple,casillas,texto_corto,parrafo',
        ], ['preguntas.*.texto.min' => 'Cada pregunta debe tener al menos 10 caracteres.', 'preguntas.*.texto.regex' => 'Cada pregunta debe contener letras.']);
        $validator->after(function ($validator) use ($estructura) {
            foreach (is_array($estructura) ? $estructura : [] as $p) {
                if (!is_array($p)) continue;
                if (in_array($p['tipo'] ?? '', ['opcion_multiple','casillas'], true)) {
                    $ops = $p['opciones'] ?? [];
                    if (!is_array($ops) || count($ops) < 2 || array_filter($ops, fn($o) => !is_string($o) || mb_strlen(trim($o)) < 2)) {
                        $validator->errors()->add('preguntas', 'Cada pregunta de selección debe tener dos opciones como mínimo, de al menos 2 caracteres.');
                    }
                }
                if (is_string($p['texto'] ?? null) && mb_strlen(trim($p['texto'])) < 10) $validator->errors()->add('preguntas', 'Cada pregunta debe tener al menos 10 caracteres sin contar espacios externos.');
            }
        });
        $validator->validate();

        // Validación estricta del público objetivo: Todos los egresados o ficha ERP válida
        if (!self::isValidPublicoObjetivo($request->publico_objetivo)) {
            return redirect()->back()
                ->withErrors(['publico_objetivo' => 'Digite un dato correcto. Debe seleccionar "Todos los Egresados" o una ficha de formación válida registrada en el sistema.'])
                ->withInput();
        }

        $targetInput = trim($request->publico_objetivo);
        $targetLabel = 'Todos los Egresados';
        if (!self::publicoGeneral($targetInput)) {
            $courseMatch = \Modules\SICA\Entities\Course::with('program')->where('code', self::codigoFicha($targetInput))->firstOrFail();
            $targetLabel = "Ficha {$courseMatch->code} - " . ($courseMatch->program->name ?? 'General');
        }
        $enviadas = self::destinatariosEncuesta($targetLabel)->distinct()->count('person_id');

        $allCurrent = self::getAllEncuestas();
        $newId = 'ENC-' . str_pad(count($allCurrent) + 26, 3, '0', STR_PAD_LEFT);

        // Decodificar la estructura dinámica de preguntas creada con Alpine.js
        $preguntas = [];
        if ($request->filled('estructura_preguntas')) {
            $preguntas = json_decode($request->input('estructura_preguntas'), true) ?: [];
        }

        $totalPreguntas = count($preguntas);

        $creadorNombre = 'Super Admin (Coordinación)';
        if (\Illuminate\Support\Facades\Auth::check()) {
            $u = \Illuminate\Support\Facades\Auth::user();
            $creadorNombre = ($u->full_name ?? ($u->name ?? 'Super Admin')) . ' (Super Admin)';
        }

        $nuevaEncuesta = [
            'id'          => $newId,
            'title'       => $request->titulo,
            'full_title'  => $request->titulo,
            'description' => $request->descripcion ?? 'Encuesta enviada a ' . $targetLabel . ($totalPreguntas > 0 ? " ({$totalPreguntas} preguntas nativas)" : ''),
            'date'        => date('d/m/Y'),
            'fecha_cierre'=> $request->fecha_cierre,
            'status'      => 'ACTIVA',
            'status_pill' => 'status-green',
            'target'      => $targetLabel,
            'creado_por'  => $creadorNombre,
            'enviadas'    => $enviadas,
            'respondidas' => 0,
            'pendientes'  => $enviadas,
            'rate'        => '0%',
            'rate_num'    => 0,
            'url'         => $request->url_formulario ?? '',
            'category'    => (stripos($request->titulo, 'empleo') !== false || stripos($request->titulo, 'laboral') !== false) ? 'laboral' : 'institucional',
            'preguntas'   => $preguntas,
        ];

        // Guardar en almacenamiento compartido (archivo JSON + Cache + Sesión)
        self::saveCustomEncuesta($nuevaEncuesta);

        $msg = '¡Encuesta "' . $request->titulo . '" creada exitosamente' . ($totalPreguntas > 0 ? " con {$totalPreguntas} preguntas nativas." : '!');

        return redirect()->route('egresados.superadmin.encuestas.index')
            ->with('success', $msg);
    }

    /**
     * Muestra la vista de análisis y resultados gráficos con ApexCharts para una encuesta específica.
     */
    public static function datosResultados($id): array
    {
        $encuesta = collect(self::getAllEncuestas())->firstWhere('id', $id);
        abort_unless($encuesta, 404);
        $file = storage_path('app/sige_respuestas_encuestas.json');
        $records = is_file($file) ? json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR) : [];
        $envios = collect($records)->filter(fn($r) => (string)($r['encuesta_id'] ?? '') === (string)$id);
        $participantes = $envios->count();
        $preguntas = array_values($encuesta['preguntas'] ?? []);
        $legacy = [
            ['texto'=>'¿Qué tan satisfecho está con la formación técnica/tecnológica recibida en el CEFA?', 'opciones'=>['Excelente','Buena','Regular','Deficiente']],
            ['texto'=>'¿Se encuentra vinculado laboralmente o desarrollando un emprendimiento actualmente?', 'opciones'=>['Si','Independiente','No']],
            ['texto'=>'¿Su empleo actual se relaciona con el programa cursado en el SENA?', 'opciones'=>['Totalmente','Parcialmente','No']],
        ];
        // The current graduate dashboard submits q1, q2, q3 from its fixed form.
        // Never attribute those answers to unrelated custom questions.
        $hasLegacy = $envios->contains(fn($r) => array_key_exists('q1', $r['respuestas'] ?? []));
        $groups = [];
        foreach ($preguntas as $i => $p) {
            $groups[] = [$p, $i, false];
        }
        if ($hasLegacy) {
            foreach ($legacy as $i => $p) $groups[] = [$p, $i, true];
        }
        $preguntasResultados = [];
        foreach ($groups as [$p, $i, $fixed]) {
            $tipo = $p['tipo'] ?? 'opcion_multiple';
            $counts = [];
            foreach (($p['opciones'] ?? []) as $option) {
                if (is_scalar($option)) $counts[(string)$option] = 0;
            }
            $texts = [];
            $n = 0;
            foreach ($envios as $record) {
                $payload = $record['respuestas'] ?? [];
                $nested = $payload['respuestas'] ?? [];
                $answer = $fixed ? ($payload['q'.($i+1)] ?? null) : ($nested[$i] ?? null);
                $values = array_values(array_unique(array_map('strval', array_filter(is_array($answer) ? $answer : [$answer], fn($v) => is_scalar($v) && trim((string)$v) !== ''))));
                if (!$values) continue;
                $n++;
                foreach ($values as $value) {
                    if (in_array($tipo, ['texto_corto','parrafo'], true)) $texts[] = $value;
                    else $counts[$value] = ($counts[$value] ?? 0) + 1;
                }
            }
            $rows = [];
            foreach ($counts as $label => $count) $rows[] = ['respuesta'=>(string)$label,'cantidad'=>$count,'porcentaje'=>$n ? round(100*$count/$n, 1) : 0.0];
            $preguntasResultados[] = ['texto'=>$p['texto'] ?? 'Pregunta '.($i+1),'tipo'=>$tipo,'participantes'=>$n,'respuestas'=>$rows,'respuestas_texto'=>$texts];
        }
        return compact('encuesta','participantes','preguntasResultados');
    }

    public function resultados($id)
    {
        $data = self::datosResultados($id) + ['role' => 'superadmin'];
        if (request()->query('download') === 'pdf') {
            $pdf = new \Dompdf\Dompdf();
            $pdf->loadHtml(view('egresados::superadmin.encuestas.reporte_pdf', $data)->render(), 'UTF-8');
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();
            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="encuesta-' . preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$id) . '.pdf"',
                'Cache-Control' => 'private, no-store',
            ]);
        }
        return view('egresados::superadmin.encuestas.resultados', $data);
    }

    /**
     * Cierra una encuesta activa para finalizar el periodo de recolección de respuestas.
     */
    public function cerrar($id)
    {
        $encuesta = collect(self::getAllEncuestas())->firstWhere('id', $id);
        abort_unless($encuesta, 404);
        $encuesta['status'] = 'CERRADA';
        $encuesta['status_pill'] = 'status-gray';
        self::saveCustomEncuesta($encuesta);

        return redirect()->back()
            ->with('success', "La encuesta {$id} ha sido cerrada exitosamente. Ya no se recibirán más respuestas.");
    }
}
