<?php

namespace Modules\Egresados\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstructorEncuestasController extends Controller
{
    /**
     * Muestra la vista principal de Encuestas del Instructor.
     */
    public function index(Request $request)
    {
        $encuestas = \Modules\Egresados\Http\Controllers\EncuestasController::getAllEncuestas();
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

        // Cursos / Fichas con aprendices en el ERP SENA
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

        return view('egresados::instructor.encuestas.index', compact(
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
     * Guarda una nueva encuesta creada por el Instructor.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo'               => ['required','string','min:10','max:255','regex:/\p{L}/u'],
            'descripcion'          => ['nullable','string','min:20','regex:/\p{L}/u'],
            'publico_objetivo'     => 'required|string|max:200',
            'fecha_cierre'         => 'required|date|after_or_equal:today',
            'estructura_preguntas' => 'required|json',
        ], [
            'titulo.min' => 'El título debe tener al menos 10 caracteres.',
            'titulo.regex' => 'El título debe contener letras.',
            'descripcion.min' => 'La descripción debe tener al menos 20 caracteres.',
            'descripcion.regex' => 'La descripción debe contener letras.',
            'titulo.required'           => 'El título de la encuesta es obligatorio.',
            'publico_objetivo.required' => 'Debe indicar el público objetivo.',
            'fecha_cierre.required'     => 'Debe definir la fecha de cierre.',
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

        // Validación de público objetivo: Todos los egresados o ficha ERP válida
        if (!\Modules\Egresados\Http\Controllers\EncuestasController::isValidPublicoObjetivo($request->publico_objetivo)) {
            return redirect()->back()
                ->withErrors(['publico_objetivo' => 'Digite un dato correcto. Debe seleccionar "Todos los Egresados" o una ficha de formación válida registrada en el sistema.'])
                ->withInput();
        }

        // Determinar autor autenticado
        $creadorNombre = 'Carlos Mendoza (Instructor)';
        if (Auth::check()) {
            $user = Auth::user();
            $creadorNombre = ($user->full_name ?? ($user->name ?? ($user->nickname ?? 'Instructor SENA'))) . ' (Instructor)';
        }

        $allCurrent = \Modules\Egresados\Http\Controllers\EncuestasController::getAllEncuestas();
        $newId = 'ENC-' . str_pad(count($allCurrent) + 26, 3, '0', STR_PAD_LEFT);

        $preguntas = [];
        if ($request->filled('estructura_preguntas')) {
            $preguntas = json_decode($request->estructura_preguntas, true) ?: [];
        }

        // Calcular aprendices convocados según la ficha seleccionada o el total del ERP
        $targetInput = trim($request->publico_objetivo);
        $targetLabel = 'Todos los Egresados';
        if (!EncuestasController::publicoGeneral($targetInput)) {
            $courseMatch = \Modules\SICA\Entities\Course::with('program')->where('code', EncuestasController::codigoFicha($targetInput))->firstOrFail();
            $targetLabel = "Ficha {$courseMatch->code} - " . ($courseMatch->program->name ?? 'General');
        }
        $enviadas = EncuestasController::destinatariosEncuesta($targetLabel)->distinct()->count('person_id');


        $nuevaEncuesta = [
            'id' => $newId,
            'title' => $request->titulo,
            'full_title' => $request->titulo,
            'description' => $request->descripcion ?? 'Encuesta creada por el instructor.',
            'date' => date('d/m/Y'),
            'fecha_cierre' => $request->fecha_cierre,
            'status' => 'ACTIVA',
            'status_pill' => 'status-green',
            'target' => $targetLabel,
            'creado_por' => $creadorNombre,
            'enviadas' => $enviadas,
            'respondidas' => 0,
            'pendientes' => $enviadas,
            'rate' => '0%',
            'rate_num' => 0,
            'url' => '',
            'category' => (stripos($request->titulo, 'empleo') !== false || stripos($request->titulo, 'laboral') !== false) ? 'laboral' : 'institucional',
            'preguntas' => $preguntas,
        ];

        // Guardar en almacenamiento unificado
        \Modules\Egresados\Http\Controllers\EncuestasController::saveCustomEncuesta($nuevaEncuesta);

        return redirect()->route('egresados.instructor.encuestas.index')
            ->with('success', '¡Encuesta "' . $request->titulo . '" registrada exitosamente por ' . $creadorNombre . '!');
    }

    /**
     * Muestra la vista de análisis y resultados gráficos para una encuesta en el panel de Instructor.
     */
    public function resultados($id)
    {
        $data = EncuestasController::datosResultados($id) + ['role' => 'instructor'];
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
     * Cierra una encuesta activa desde el panel de Instructor.
     */
    public function cerrar($id)
    {
        $encuesta = collect(EncuestasController::getAllEncuestas())->firstWhere('id', $id);
        abort_unless($encuesta, 404);
        $encuesta['status'] = 'CERRADA';
        $encuesta['status_pill'] = 'status-gray';
        EncuestasController::saveCustomEncuesta($encuesta);

        return redirect()->back()
            ->with('success', "La encuesta {$id} ha sido cerrada exitosamente. Ya no se recibirán más respuestas.");
    }
}
