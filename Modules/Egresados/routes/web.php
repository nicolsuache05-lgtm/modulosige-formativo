<?php

use Illuminate\Support\Facades\Route;
use Modules\Egresados\Http\Controllers\EgresadosController;
use Modules\Egresados\Http\Controllers\AuthController;
use Modules\Egresados\Http\Controllers\EncuestasController;
use Modules\Egresados\Http\Controllers\ReportesController;
use Modules\Egresados\Http\Controllers\EventosController;
use Modules\Egresados\Http\Controllers\InstructorController;
use Modules\Egresados\Http\Controllers\InstructorEncuestasController;
use Modules\Egresados\Http\Controllers\NoticiasController;
use Modules\Egresados\Http\Controllers\NotificationController;
use Modules\Egresados\Http\Middleware\CheckEgresadosRole;
use Modules\Egresados\Http\Middleware\PreventBackHistory;
use Modules\Egresados\Http\Middleware\SigeSessionTimeout;

/*
|--------------------------------------------------------------------------
| Web Routes - Módulo de Egresados (SIGE)
|--------------------------------------------------------------------------
| Protección de datos confidenciales, control estricto de roles y redirección segura.
*/

// 1. Portal Público Informativo
Route::get('egresados', [EgresadosController::class, 'welcome'])->name('egresados.welcome');
Route::get('egresados/welcome', [EgresadosController::class, 'welcome'])->name('egresados.landing');
Route::get('egresados/autores', [EgresadosController::class, 'autores'])->name('egresados.autores');
Route::post('egresados/autores/guardar', [EgresadosController::class, 'guardarAutor'])->name('egresados.autores.guardar');

// 2. Autenticación Institucional Segura del Módulo SIGE
Route::get('egresados/login', [AuthController::class, 'showLoginForm'])->name('egresados.login');
Route::post('egresados/login', [AuthController::class, 'login'])->name('egresados.login.post');
Route::match(['get', 'post'], 'egresados/logout', [AuthController::class, 'logout'])->name('egresados.logout');

// Control de Sesión, Inactividad y Límite entre Módulos
Route::get('egresados/session/check', [AuthController::class, 'checkSession'])->name('egresados.session.check');
Route::post('egresados/session/keep-alive', [AuthController::class, 'keepAlive'])->name('egresados.session.keep_alive');
Route::match(['get', 'post'], 'egresados/salir-modulo', [AuthController::class, 'salirModulo'])->name('egresados.salir_modulo');

// Actualización de contraseña inicial obligatoria para primer ingreso
Route::post('egresados/cambiar-password', [AuthController::class, 'cambiarPassword'])->name('egresados.cambiar_password');

// Redirección inteligente al autenticarse en SIGE
Route::get('egresados/home', [AuthController::class, 'showLoginForm'])->name('egresados.home');

// Panel Exclusivo de Autoregistro para Egresados del CEFA (Público)
Route::get('egresados/registro', [EgresadosController::class, 'showRegistro'])->name('egresados.registro');
Route::post('egresados/registro', [EgresadosController::class, 'processRegistro'])->name('egresados.registro.post');
Route::get('egresados/create', [EgresadosController::class, 'create'])->name('egresados.create');
Route::post('egresados/create', [EgresadosController::class, 'store'])->name('egresados.store');
Route::get('egresados/crear', [EgresadosController::class, 'create']);

// Gestión y Validación de Solicitudes de Registro de Egresados (Aprobación y Rechazo Institucional)
Route::match(['get', 'post'], 'egresados/solicitudes/{id}/aprobar', [EgresadosController::class, 'aprobarSolicitudRegistro'])->name('egresados.solicitudes.aprobar');
Route::match(['get', 'post'], 'egresados/solicitudes/{id}/rechazar', [EgresadosController::class, 'rechazarSolicitudRegistro'])->name('egresados.solicitudes.rechazar');

// 3. Servidor de recursos estáticos propios del módulo
Route::get('egresados/assets/images/{filename}', function ($filename) {
    // Sanitizar nombre de archivo para evitar Directory Traversal
    $cleanFilename = basename($filename);
    $path = module_path('Egresados', 'resources/assets/images/' . $cleanFilename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path, [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
    ]);
})->name('egresados.assets.image');


// --------------------------------------------------------------------------
// 4. ÁREA SUPERADMINISTRADOR / ADMINISTRADOR DE EGRESADOS (Datos Confidenciales)
// --------------------------------------------------------------------------
Route::middleware([PreventBackHistory::class, SigeSessionTimeout::class, CheckEgresadosRole::class . ':superadmin'])->group(function () {
    // Dashboard general y métricas
    Route::get('egresados/dashboard', [EgresadosController::class, 'dashboard'])->name('egresados.dashboard');
    Route::get('egresados/superadmin/dashboard', [EgresadosController::class, 'dashboard'])->name('egresados.superadmin.dashboard');

    // Directorio y gestión de egresados
    Route::get('egresados/directorio', [EgresadosController::class, 'index'])->name('egresados.index');
    Route::get('egresados/superadmin/directorio', [EgresadosController::class, 'index'])->name('egresados.superadmin.directorio');
    Route::get('egresados/superadmin/exportar', [EgresadosController::class, 'exportarExcel'])->name('egresados.superadmin.exportar');
    Route::get('egresados/superadmin/create', [EgresadosController::class, 'create'])->name('egresados.superadmin.create');
    Route::post('egresados/superadmin/store', [EgresadosController::class, 'store'])->name('egresados.superadmin.store');
    Route::post('egresados/seguimiento/store', [EgresadosController::class, 'storeSeguimiento'])->name('egresados.superadmin.seguimiento.store');
    Route::get('egresados/{id}/seguimientos', [EgresadosController::class, 'historialSeguimientos'])->name('egresados.superadmin.seguimiento.historial')->whereNumber('id');

    // Sincronización SICEFA e Importación Masiva Excel
    Route::post('egresados/superadmin/sincronizar', [EgresadosController::class, 'sincronizarSicefa'])->name('egresados.superadmin.sincronizar');
    Route::post('egresados/superadmin/sincronizar-instructores', [EgresadosController::class, 'sincronizarInstructores'])->name('egresados.superadmin.sincronizar_instructores');
    Route::post('egresados/superadmin/importar', [EgresadosController::class, 'importarExcel'])->name('egresados.superadmin.importar');

    // Gestión de instructores y evaluadores
    Route::get('egresados/instructores', [EgresadosController::class, 'instructoresIndex'])->name('egresados.instructores');
    Route::get('egresados/superadmin/instructores', [EgresadosController::class, 'instructoresIndex'])->name('egresados.superadmin.instructores.index');
    Route::post('egresados/superadmin/instructores/store', [EgresadosController::class, 'instructoresStore'])->name('egresados.superadmin.instructores.store');
    Route::post('egresados/superadmin/instructores/seguimientos', [EgresadosController::class, 'storeInstructorSeguimiento'])->name('egresados.superadmin.instructores.seguimientos.store');
    Route::put('egresados/superadmin/instructores/{id}', [EgresadosController::class, 'instructoresUpdate'])->name('egresados.superadmin.instructores.update')->whereNumber('id');
    Route::put('egresados/instructores/{id}', [EgresadosController::class, 'instructoresUpdate'])->name('egresados.instructores.update')->whereNumber('id');

    // Módulo de Encuestas
    Route::get('egresados/encuestas-superadmin', [EncuestasController::class, 'index'])->name('egresados.encuestas_superadmin');
    Route::get('egresados/encuestas', [EncuestasController::class, 'index'])->name('egresados.encuestas');
    Route::get('egresados/superadmin/encuestas', [EncuestasController::class, 'index'])->name('egresados.superadmin.encuestas.index');
    Route::post('egresados/superadmin/encuestas/store', [EncuestasController::class, 'store'])->name('egresados.superadmin.encuestas.store');
    Route::get('egresados/superadmin/encuestas/{id}/resultados', [EncuestasController::class, 'resultados'])->name('egresados.superadmin.encuestas.resultados');
    Route::get('egresados/encuestas/{id}/resultados', [EncuestasController::class, 'resultados'])->name('egresados.encuestas.resultados');
    Route::put('egresados/superadmin/encuestas/{id}/cerrar', [EncuestasController::class, 'cerrar'])->name('egresados.superadmin.encuestas.cerrar');
    Route::put('egresados/encuestas/{id}/cerrar', [EncuestasController::class, 'cerrar'])->name('egresados.encuestas.cerrar');

    // Módulo de Reportes y Estadísticas
    Route::get('egresados/reportes', [ReportesController::class, 'index'])->name('egresados.reportes');
    Route::get('egresados/superadmin/reportes', [ReportesController::class, 'index'])->name('egresados.superadmin.reportes.index');
    Route::post('egresados/superadmin/reportes/store', [ReportesController::class, 'store'])->name('egresados.superadmin.reportes.store');
    Route::get('egresados/superadmin/reportes/export/{id?}', [ReportesController::class, 'export'])->name('egresados.superadmin.reportes.export');
    Route::get('egresados/superadmin/reportes/{id}/exportar/{formato?}', [ReportesController::class, 'exportar'])->name('egresados.superadmin.reportes.exportar');
    Route::get('egresados/superadmin/reportes/{id}/graficas', [ReportesController::class, 'graficas'])->name('egresados.superadmin.reportes.graficas');
    Route::post('egresados/superadmin/reportes/{id}/enviar', [ReportesController::class, 'enviarCorreo'])->name('egresados.superadmin.reportes.enviar');
    Route::delete('egresados/superadmin/reportes/{id}', [ReportesController::class, 'destroy'])->name('egresados.superadmin.reportes.destroy');

    // Módulo de Eventos y Encuentros
    Route::get('egresados/eventos', [EventosController::class, 'index'])->name('egresados.eventos');
    Route::get('egresados/superadmin/eventos', [EventosController::class, 'index'])->name('egresados.superadmin.eventos.index');
    Route::post('egresados/superadmin/eventos/store', [EventosController::class, 'store'])->name('egresados.superadmin.eventos.store');
    Route::get('egresados/superadmin/eventos/egresados/buscar', [EventosController::class, 'buscarEgresadosInvitacion'])->name('egresados.superadmin.eventos.egresados.buscar');
    Route::get('egresados/superadmin/eventos/{id}', [EventosController::class, 'show'])->name('egresados.superadmin.eventos.show');
    Route::get('egresados/superadmin/eventos/{id}/editar', [EventosController::class, 'edit'])->name('egresados.superadmin.eventos.edit');
    Route::put('egresados/superadmin/eventos/{id}', [EventosController::class, 'update'])->name('egresados.superadmin.eventos.update');
    Route::post('egresados/superadmin/eventos/{id}/invitar', [EventosController::class, 'invitar'])->name('egresados.superadmin.eventos.invitar');
    Route::get('egresados/superadmin/eventos/{id}/exportar', [EventosController::class, 'exportarExcel'])->name('egresados.superadmin.eventos.exportar');
    Route::put('egresados/superadmin/eventos/{id}/cancelar', [EventosController::class, 'cancelar'])->name('egresados.superadmin.eventos.cancelar');

    // Módulo de Noticias y Comunicados (Superadmin)
    Route::get('egresados/noticias', [NoticiasController::class, 'index'])->name('egresados.noticias');
    Route::get('egresados/superadmin/noticias', [NoticiasController::class, 'index'])->name('egresados.superadmin.noticias.index');
    Route::post('egresados/superadmin/noticias/store', [NoticiasController::class, 'store'])->name('egresados.superadmin.noticias.store');
    Route::put('egresados/superadmin/noticias/{id}', [NoticiasController::class, 'update'])->name('egresados.superadmin.noticias.update');
    Route::delete('egresados/superadmin/noticias/{id}', [NoticiasController::class, 'destroy'])->name('egresados.superadmin.noticias.destroy');
    Route::put('egresados/superadmin/noticias/{id}/toggle-status', [NoticiasController::class, 'toggleStatus'])->name('egresados.superadmin.noticias.toggle_status');

    // Rutas dinámicas con parámetro ID de egresado (al final y con restricción numérica)
    Route::get('egresados/{id}/perfil', [EgresadosController::class, 'show'])->name('egresados.superadmin.perfil')->whereNumber('id');
    Route::get('egresados/{id}', [EgresadosController::class, 'show'])->name('egresados.show')->whereNumber('id');
    Route::put('egresados/{id}/update', [EgresadosController::class, 'update'])->name('egresados.superadmin.update')->whereNumber('id');
    Route::put('egresados/{id}', [EgresadosController::class, 'update'])->name('egresados.update')->whereNumber('id');
    Route::post('egresados/{id}/toggle-status', [EgresadosController::class, 'toggleStatus'])->name('egresados.superadmin.toggle_status')->whereNumber('id');
    Route::match(['get', 'post'], 'egresados/{id}/toggle', [EgresadosController::class, 'toggleStatus'])->name('egresados.toggle_status')->whereNumber('id');
});


// --------------------------------------------------------------------------
// 5. ÁREA INSTRUCTOR / EVALUADOR DE SEGUIMIENTO
// --------------------------------------------------------------------------
Route::middleware([PreventBackHistory::class, SigeSessionTimeout::class, CheckEgresadosRole::class . ':instructor'])->group(function () {
    Route::get('egresados/dashboard-instructor', [InstructorController::class, 'dashboard'])->name('egresados.dashboard_instructor');
    Route::get('egresados/instructor', [InstructorController::class, 'dashboard'])->name('egresados.instructor');
    Route::get('egresados/instructor/dashboard', [InstructorController::class, 'dashboard'])->name('egresados.instructor.dashboard');
    Route::get('egresados/instructor/directorio', [InstructorController::class, 'directorio'])->name('egresados.instructor.directorio');
    Route::get('egresados/instructor/directorio/exportar', [InstructorController::class, 'exportarDirectorio'])->name('egresados.instructor.directorio.exportar');
    Route::post('egresados/instructor/store', [EgresadosController::class, 'store'])->name('egresados.instructor.store');
    Route::post('egresados/instructor/seguimiento/store', [EgresadosController::class, 'storeSeguimiento'])->name('egresados.instructor.seguimiento.store');
    Route::get('egresados/instructor/{id}/seguimientos', [EgresadosController::class, 'historialSeguimientos'])->name('egresados.instructor.seguimiento.historial')->whereNumber('id');
    Route::match(['put', 'post'], 'egresados/instructor/{id}/update', [EgresadosController::class, 'update'])->name('egresados.instructor.update')->whereNumber('id');
    Route::post('egresados/instructor/{id}/toggle-status', [EgresadosController::class, 'toggleStatus'])->name('egresados.instructor.toggle_status')->whereNumber('id');
    Route::post('egresados/instructor/sincronizar', [EgresadosController::class, 'sincronizarSicefa'])->name('egresados.instructor.sincronizar');
    Route::post('egresados/instructor/importar', [EgresadosController::class, 'importarExcel'])->name('egresados.instructor.importar');
    
    // Encuestas Instructor
    Route::get('egresados/instructor/encuestas', [InstructorEncuestasController::class, 'index'])->name('egresados.instructor.encuestas.index');
    Route::post('egresados/instructor/encuestas/store', [InstructorEncuestasController::class, 'store'])->name('egresados.instructor.encuestas.store');
    Route::get('egresados/instructor/encuestas/{id}/resultados', [InstructorEncuestasController::class, 'resultados'])->name('egresados.instructor.encuestas.resultados');
    Route::put('egresados/instructor/encuestas/{id}/cerrar', [InstructorEncuestasController::class, 'cerrar'])->name('egresados.instructor.encuestas.cerrar');
    
    // Reportes Instructor
    Route::get('egresados/instructor/reportes', [InstructorController::class, 'reportes'])->name('egresados.instructor.reportes.index');
    Route::post('egresados/instructor/reportes/store', [InstructorController::class, 'storeReporte'])->name('egresados.instructor.reportes.store');
    Route::get('egresados/instructor/reportes/exportar/{id?}', [InstructorController::class, 'exportarReporte'])->name('egresados.instructor.reportes.export');
    Route::get('egresados/instructor/reportes/export/{id?}', [InstructorController::class, 'exportarReporte'])->name('egresados.instructor.reportes.export_alt');
    Route::get('egresados/instructor/reportes/{id}/exportar/{formato?}', [InstructorController::class, 'exportarReporteFormato'])->name('egresados.instructor.reportes.exportar');
    Route::delete('egresados/instructor/reportes/{id}', [InstructorController::class, 'destroyReporte'])->name('egresados.instructor.reportes.destroy');

    // Eventos Instructor
    Route::get('egresados/instructor/eventos', [InstructorController::class, 'eventos'])->name('egresados.instructor.eventos.index');
    Route::get('egresados/instructor/eventos/egresados/buscar', [EventosController::class, 'buscarEgresadosInvitacion'])->name('egresados.instructor.eventos.egresados.buscar');
    Route::post('egresados/instructor/eventos/store', [InstructorController::class, 'storeEvento'])->name('egresados.instructor.eventos.store');
    Route::put('egresados/instructor/eventos/{id}', [InstructorController::class, 'updateEvento'])->name('egresados.instructor.eventos.update');
    Route::post('egresados/instructor/eventos/{id}/invitar', [InstructorController::class, 'invitarEvento'])->name('egresados.instructor.eventos.invitar');
    Route::put('egresados/instructor/eventos/{id}/cancelar', [InstructorController::class, 'cancelarEvento'])->name('egresados.instructor.eventos.cancelar');
    Route::get('egresados/instructor/eventos/{id}/exportar', [InstructorController::class, 'exportarEvento'])->name('egresados.instructor.eventos.exportar');

    // Módulo de Noticias y Comunicados (Instructor)
    Route::get('egresados/instructor/noticias', [NoticiasController::class, 'instructorIndex'])->name('egresados.instructor.noticias.index');
    Route::post('egresados/instructor/noticias/store', [NoticiasController::class, 'instructorStore'])->name('egresados.instructor.noticias.store');
    Route::put('egresados/instructor/noticias/{id}', [NoticiasController::class, 'instructorUpdate'])->name('egresados.instructor.noticias.update');
    Route::delete('egresados/instructor/noticias/{id}', [NoticiasController::class, 'instructorDestroy'])->name('egresados.instructor.noticias.destroy');
    Route::put('egresados/instructor/noticias/{id}/toggle-status', [NoticiasController::class, 'instructorToggleStatus'])->name('egresados.instructor.noticias.toggle_status');

    Route::get('egresados/instructor/{id}/perfil', [EgresadosController::class, 'show'])->name('egresados.instructor.perfil');
});


// --------------------------------------------------------------------------
// 6. PORTAL PERSONAL DEL EGRESADO (Protección de Datos Privados)
// --------------------------------------------------------------------------
Route::middleware([PreventBackHistory::class, SigeSessionTimeout::class, CheckEgresadosRole::class . ':egresado'])->group(function () {
    Route::get('egresados/dashboard-egresado', [EgresadosController::class, 'dashboardEgresado'])->name('egresados.dashboard_egresado');
    Route::get('egresados/encuestas-egresado', [EgresadosController::class, 'encuestasEgresado'])->name('egresados.encuestas_egresado');
    Route::get('egresados/oportunidades-egresado', [EgresadosController::class, 'oportunidadesEgresado'])->name('egresados.oportunidades_egresado');
    Route::post('egresados/eventos/{id?}/responder', [EgresadosController::class, 'responderEvento'])->name('egresados.eventos.responder');
    Route::post('egresados/encuestas/{id?}/responder', [EgresadosController::class, 'responderEncuesta'])->name('egresados.encuestas.responder');
    Route::post('egresados/perfil/actualizar', [EgresadosController::class, 'actualizarPerfilEgresado'])->name('egresados.perfil.actualizar');
});

// 7. GESTIÓN DE NOTIFICACIONES EN TIEMPO REAL
Route::middleware([PreventBackHistory::class, SigeSessionTimeout::class])
    ->post('egresados/notificaciones/marcar-leidas', [NotificationController::class, 'markAllRead'])
    ->name('egresados.notificaciones.marcar_leidas');
