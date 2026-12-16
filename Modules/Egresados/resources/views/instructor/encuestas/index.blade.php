@php
    $senaLogoPath = base_path('Modules/Egresados/resources/assets/images/sige-egresado-logo-transparent.png');
    $senaLogoBase64 = file_exists($senaLogoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($senaLogoPath)) : '';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="view-transition" content="same-origin">
    <title>SIGE · Gestión de Encuestas — Instructor CEFA</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ route('egresados.assets.image', 'sige-egresado-favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ route('egresados.assets.image', 'sige-egresado-favicon.png') }}">

    <!-- Google Fonts: Poppins & Nunito (Tipografía Institucional SENA Empresa ERP) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS & Alpine.js CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- html2pdf.js CDN para exportación a PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <!-- Highcharts + 3D para gráficas institucionales -->
    <script src="https://cdn.jsdelivr.net/npm/highcharts@11.4.8/highcharts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/highcharts@11.4.8/highcharts-3d.js"></script>

    <style>
      :root {
        /* ========================================================
           PALETA INSTITUCIONAL SENA EMPRESA ERP
           ======================================================== */
        --sena-green: #39A900;
        --sena-green-hover: #2d8500;
        --sena-neon: #62E31D;
        --sena-dark: #00131E;
        --sena-navy: #001A29;
        --sena-navy-light: #002336;
        --sena-light-navy: #00324D;

        --forest-deep: #00131E;
        --forest: #001A29;
        --forest-dark: #000F17;
        --forest-card: #002336;
        --green: #39A900;
        --green-dark: #2a7c00;
        --green-active: #39A900;
        --green-light: #62E31D;
        --green-soft: #EAF7EE;
        --green-soft-border: #BBF7D0;
        --green-badge: #dcfce7;
        --green-badge-text: #166534;
        --moss: #62E31D;
        --bg: #F4F7F6;
        --card: #FFFFFF;
        --ink: #00131E;
        --ink-soft: #5A6E7D;
        --ink-muted: #8B9FA9;
        --line: #E2E8F0;
        --line-subtle: #EEF2F6;
        --gold: #D9A441;
        --shadow-sm: 0 1px 3px rgba(0, 19, 30, 0.05);
        --shadow-md: 0 4px 14px rgba(0, 19, 30, 0.07);
        --shadow-lg: 0 10px 28px rgba(0, 19, 30, 0.12);
        --transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
      }

      @view-transition {
        navigation: auto;
      }

      * { box-sizing: border-box; }
      html, body { margin: 0; padding: 0; }

      body {
        font-family: 'Poppins', 'Nunito', sans-serif !important;
        background: var(--bg);
        color: var(--ink);
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
      }

      body, button, input, select, textarea, .sidebar, .topbar, .font-editorial, h1, h2, h3, h4, h5, h6 {
        font-family: 'Poppins', 'Nunito', sans-serif !important;
      }

      .app {
        display: grid;
        grid-template-columns: 260px 1fr;
        min-height: 100vh;
      }

      /* ---------------- SIDEBAR INSTITUCIONAL ---------------- */
      .sidebar {
        view-transition-name: sige-sidebar;
        background: linear-gradient(180deg, var(--sena-navy) 0%, var(--sena-dark) 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        padding: 22px 16px;
        border-right: 1px solid rgba(255, 255, 255, 0.08);
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
      }
      .sidebar::-webkit-scrollbar {
        display: none;
      }

      .brand {
        view-transition-name: sige-brand;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 4px 8px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        margin-bottom: 16px;
        text-decoration: none;
        color: #ffffff;
      }

      .brand-badge {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        padding: 2px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        border: 2px solid rgba(98, 227, 29, 0.6);
      }
      .brand-badge img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 7px;
      }

      .brand-name {
        font-family: 'Poppins', 'Nunito', sans-serif;
        font-weight: 800;
        font-size: 16px;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 6px;
      }
      .brand-tag {
        font-family: 'Poppins', 'Nunito', sans-serif;
        font-size: 9px;
        font-weight: 800;
        background: var(--green);
        color: #ffffff;
        padding: 2px 7px;
        border-radius: 999px;
      }
      .brand-sub {
        font-size: 10.5px;
        color: #62E31D;
        font-weight: 600;
        letter-spacing: 0.3px;
        text-transform: uppercase;
      }

      .nav-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: rgba(255, 255, 255, 0.45);
        padding: 8px 12px 6px;
        margin-top: 6px;
      }

      nav a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border-radius: 12px;
        color: rgba(255, 255, 255, 0.82);
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        margin-bottom: 4px;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
      }
      nav a i, nav a svg {
        width: 18px;
        font-size: 15px;
        text-align: center;
        flex-shrink: 0;
      }
      nav a:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
      }
      nav a.active {
        background: linear-gradient(135deg, var(--sena-green) 0%, #2e8b00 100%);
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 4px 14px rgba(57, 169, 0, 0.35);
      }
      nav a.active i, nav a.active svg {
        color: #ffffff;
      }
      nav a .badge {
        margin-left: auto;
        font-size: 10px;
        font-weight: 700;
        background: rgba(255, 255, 255, 0.15);
        padding: 2px 7px;
        border-radius: 999px;
      }
      nav a.active .badge {
        background: rgba(0, 0, 0, 0.25);
        color: #ffffff;
      }

      /* ---------------- MAIN VIEWPORT ---------------- */
      .main {
        display: flex;
        flex-direction: column;
        min-width: 0;
      }

      .topbar {
        background: linear-gradient(135deg, var(--sena-dark) 0%, var(--sena-navy) 100%);
        border-bottom: 2px solid var(--sena-green);
        box-shadow: 0 4px 14px rgba(0, 19, 30, 0.15);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 36px;
        height: 64px;
        position: sticky;
        top: 0;
        z-index: 50;
      }

      .portal-link-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 999px;
        text-decoration: none;
        transition: all 0.2s ease;
      }
      .portal-link-btn:hover {
        background: var(--green);
        border-color: var(--green);
        color: #ffffff;
      }

      .user-chip {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
      }
      .user-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: var(--green);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', 'Nunito', sans-serif;
        font-weight: 700;
        font-size: 12px;
      }

      .content {
        padding: 32px 36px 48px;
        flex: 1;
      }

      .page-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 14px;
      }
      .page-title {
        font-family: 'Poppins', 'Nunito', sans-serif !important;
        font-weight: 700;
        font-size: 28px;
        margin: 0 0 6px;
        color: var(--forest-deep);
        letter-spacing: -0.5px;
      }
      .page-title span {
        color: var(--green);
      }
      .page-desc {
        font-size: 14.5px;
        color: var(--ink-soft);
        margin: 0;
      }

      @media (max-width: 768px) {
        .app { grid-template-columns: 1fr; }
        .sidebar { display: none; }
        .content { padding: 20px 16px 36px; }
      }
      [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="{ 
    openModal: {{ $errors->any() && old('titulo') !== null ? 'true' : 'false' }}, 
    openModalResultados: false,
    openSuccessModal: {{ session('success') ? 'true' : 'false' }},
    openErrorModal: {{ session('error') ? 'true' : 'false' }}
}">

<div class="app">

  <!-- ============================================== -->
  <!-- 1. SIDEBAR INSTITUCIONAL INSTRUCTOR -->
  <!-- ============================================== -->
  <aside class="sidebar">
    <a href="{{ route('egresados.welcome') }}" class="brand">
      @include('egresados::partials._sidebar_brand_logo')
      <div>
        <div class="brand-name">
          <span>SIGE</span>
        </div>
        <div class="brand-sub">GESTIÓN DE EGRESADOS</div>
      </div>
    </a>

    <div class="nav-label">General</div>
    <nav>
      <a href="{{ route('egresados.instructor.dashboard') }}">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Inicio</span>
      </a>
      <a href="{{ route('egresados.instructor.directorio') }}">
        <i class="fa-solid fa-user-graduate"></i>
        <span>Egresados</span>
      </a>
      <a href="{{ route('egresados.instructor.encuestas.index') }}" class="active">
        <i class="fa-solid fa-clipboard-question"></i>
        <span>Encuestas</span>
      </a>
      <a href="{{ route('egresados.instructor.reportes.index') }}">
        <i class="fa-solid fa-file-invoice"></i>
        <span>Reportes</span>
      </a>
      <a href="{{ route('egresados.instructor.eventos.index') }}">
        <i class="fa-regular fa-calendar-check"></i>
        <span>Eventos</span>
      </a>
      <a href="{{ route('egresados.instructor.noticias.index') }}">
        <i class="fa-solid fa-newspaper"></i>
        <span>Noticias</span>
      </a>
    </nav>
  </aside>

  <!-- ============================================== -->
  <!-- 2. MAIN VIEWPORT -->
  <!-- ============================================== -->
  <div class="main">
    
    <!-- Topbar -->
    <div class="topbar">
      <div class="topbar-left"></div>

      @include('egresados::superadmin.partials._topbar_right')
    </div>

    <!-- Main Content -->
    <div class="content space-y-6">

<style>
#sigeValidationDialog { position:fixed; inset:0; margin:auto; width:min(504px,92vw); max-height:90vh; padding:0; border:1px solid #dce4e7; border-radius:26px; background:white; color:#001A29; box-shadow:0 24px 80px #00131e55; overflow:auto; }
#sigeValidationDialog::backdrop { background:rgba(0,19,30,.55); backdrop-filter:blur(4px); }
#sigeValidationDialog .sv-head { display:flex; align-items:center; gap:14px; padding:23px; background:#032332; color:white; border-bottom:2px solid #39A900; }
#sigeValidationDialog .sv-icon { display:grid; place-items:center; width:45px; height:45px; flex-shrink:0; border-radius:14px; background:linear-gradient(135deg,#f6a500,#e34b22); color:white; }
#sigeValidationDialog .sv-body { padding:26px; }
#sigeValidationDialog .sv-warning { display:flex; gap:14px; padding:18px; background:#fffbeb; border:1px solid #f5dfa0; border-radius:18px; }
#sigeValidationDialog .sv-footer { display:flex; justify-content:flex-end; padding:18px 26px; background:#f8fafb; border-top:1px solid #edf0f1; }
</style>
<dialog id="sigeValidationDialog" aria-labelledby="sigeValidationTitle">
 <form method="dialog">
 <div class="sv-head">
  <span class="sv-icon"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
  <div style="flex:1"><div style="color:#85df45;font-size:11px;font-weight:800">VALIDACIÓN DE ENCUESTA · SIGE ERP</div><h2 id="sigeValidationTitle" style="font-size:18px;font-weight:800;margin:4px 0 0">Verifica los datos ingresados</h2></div>
  <button aria-label="Cerrar alerta" style="color:#c3d3dc;background:none;border:0;font-size:24px;cursor:pointer">&times;</button>
 </div>
 <div class="sv-body"><div class="sv-warning"><i class="fa-solid fa-triangle-exclamation" style="color:#b87512;margin-top:4px" aria-hidden="true"></i><div style="font-size:14px;line-height:1.6"><strong>Corrige los siguientes datos</strong>
 <div id="sigeValidationMessages">
 @foreach($errors->all() as $error)
 <p style="margin:6px 0 0;color:#475569">{{ $error }}</p>
 @endforeach
 </div></div></div></div>
 <div class="sv-footer"><button autofocus style="background:#39A900;color:white;border:0;border-radius:13px;padding:12px 28px;font-weight:800;cursor:pointer">Aceptar</button></div>
 </form>
</dialog>
@if($errors->any())
<script>document.getElementById('sigeValidationDialog').showModal();</script>
@endif



      <!-- Encabezado y botón Crear Encuesta -->
      <div class="page-head">
          <div>
              <h1 class="page-title">
                  Gestión de <span>Encuestas</span>
              </h1>
              <p class="page-desc">Creación, seguimiento y análisis de encuestas institucionales del CEFA.</p>
          </div>
          <div class="flex items-center gap-3">
              <button @click="openModal = true" 
                      type="button" 
                      class="inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-[#39A900] to-[#2e8b00] hover:from-[#2e8b00] hover:to-[#247000] text-white text-xs sm:text-sm font-bold rounded-xl transition shadow-md shadow-[#39A900]/25 hover:shadow-lg hover:-translate-y-0.5 cursor-pointer">
                  <i class="fa-solid fa-plus mr-2 text-xs"></i>
                  <span>Crear Encuesta</span>
              </button>
          </div>
      </div>

      <!-- 1. Estadísticas Superiores -->
      @include('egresados::instructor.encuestas.partials._estadisticas')

      <!-- 1.5 Gráficas Institucionales SIGE (mismo diseño del Dashboard) -->
      @include('egresados::partials._encuestas_dashboard_charts')

      <!-- Layout de la Grilla (Tabla 2/3 + Detalle 1/3) -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
          <!-- 2. Tabla de Encuestas -->
          @include('egresados::instructor.encuestas.partials._tabla')
          
          <!-- 3. Detalle lateral reactivo -->
          @include('egresados::instructor.encuestas.partials._detalle')
      </div>

      <!-- 4. Modal para Crear Encuesta -->
      @include('egresados::instructor.encuestas.partials._modal_crear')

      <!-- 5. Modal de Resultados Completos y Estadísticas -->
      <style>
#sigeSurveyDialog { position:fixed; inset:0; margin:auto; padding:0; width:min(900px,94vw); height:min(850px,92dvh); max-width:none; max-height:none; border:1px solid #e2e8f0; border-radius:24px; overflow:hidden; background:white; box-shadow:0 24px 80px #00131e55; }
#sigeSurveyDialog::backdrop { background:rgba(17,24,39,.60); backdrop-filter:blur(4px); }
#sigeSurveyFrame { display:block; width:100%; height:100%; border:0; }
</style>
<dialog id="sigeSurveyDialog" aria-label="Resultados de encuesta" onclick="if(event.target===this)this.close()" onclose="const f=document.getElementById('sigeSurveyFrame'); f.onload=null; f.removeAttribute('srcdoc'); f.src='about:blank';">
<iframe id="sigeSurveyFrame" title="Indicadores y estadísticas de encuesta" src="about:blank"></iframe>
</dialog>
<script>
window.addEventListener('message', function(event) {
 const dialog=document.getElementById('sigeSurveyDialog');
 if(event.origin===location.origin && event.source===document.getElementById('sigeSurveyFrame').contentWindow && event.data==='sige-close-survey' && dialog.open) dialog.close();
});
</script>



    </div>
  </div>

</div>

<!-- Modal de Alertas y Notificaciones Institucionales -->
@include('egresados::superadmin.partials._modal_alertas')

<!-- Script interactivo de Encuestas -->
<script>
    let currentEncuestaData = null;

    // Función interactiva para actualizar el panel de detalles reactivo
    function selectEncuesta(data, rowId) {
        if (!data) return;

        // Actualizar fila activa en la tabla con colores del SENA ERP
        document.querySelectorAll('.encuesta-row').forEach(row => {
            row.classList.remove('selected-row', 'bg-[#EAF7EE]', 'border-l-4', 'border-[#39A900]', 'bg-emerald-50/60', 'border-emerald-600');
        });
        const activeRow = document.getElementById(rowId);
        if (activeRow) {
            activeRow.classList.add('selected-row', 'bg-[#EAF7EE]', 'border-l-4', 'border-[#39A900]');
        }

        // Actualizar datos del panel lateral
        document.getElementById('detailSurveyTitle').innerText = data.full_title || data.title || 'Encuesta Institucional';
        document.getElementById('detailSurveyDesc').innerText = data.description || 'Encuesta de seguimiento institucional para la comunidad de egresados del CEFA.';
        document.getElementById('detailSurveyMeta').innerText = data.id || 'ENC-000';
        document.getElementById('detailSurveyDate').innerText = data.date || 'N/A';
        document.getElementById('detailSurveyTarget').innerText = data.target || 'Público general';

        document.getElementById('detailEnviadas').innerText = data.enviadas || 0;
        document.getElementById('detailRespondidas').innerText = data.respondidas || 0;
        document.getElementById('detailPendientes').innerText = data.pendientes || 0;
        document.getElementById('detailRate').innerText = data.rate || '0%';

        const progressBar = document.getElementById('detailProgressBar');
        if (progressBar) {
            progressBar.style.width = (data.rate_num || parseInt(data.rate) || 0) + '%';
        }

        const badge = document.getElementById('detailStatusBadge');
        if (badge) {
            badge.innerText = data.status || 'ACTIVA';
            if (data.status === 'ACTIVA') {
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-[#dcfce7] text-[#166534] border border-[#bbf7d0] uppercase';
            } else if (data.status === 'CERRADA') {
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-gray-100 text-gray-600 border border-gray-200 uppercase';
            } else {
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200 uppercase';
            }
        }

        currentEncuestaData = data;

        // Actualizar formulario y modal de cierre
        const closeForm = document.getElementById('formCerrarEncuesta');
        if (closeForm && data.id) {
            closeForm.action = "{{ url('egresados/instructor/encuestas') }}/" + data.id + "/cerrar";
        }

        const modalSurveyId = document.getElementById('modalSurveyId');
        if (modalSurveyId && data.id) {
            modalSurveyId.innerText = data.id;
        }

        const closeBtn = document.getElementById('btnCerrarEncuestaTrigger');
        if (closeBtn) {
            if (data.status === 'CERRADA') {
                closeBtn.disabled = true;
                closeBtn.classList.add('opacity-50', 'cursor-not-allowed');
                closeBtn.innerHTML = '<i class="fa-solid fa-lock text-xs"></i> <span>Encuesta Ya Cerrada</span>';
            } else {
                closeBtn.disabled = false;
                closeBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                closeBtn.innerHTML = '<i class="fa-solid fa-ban text-xs"></i> <span>Cerrar Encuesta</span>';
            }
        }
    }

    // Limpiar filtros de encuestas
    function clearSurveysFilter() {
        if (document.getElementById('surveySearchInput')) document.getElementById('surveySearchInput').value = '';
        if (document.getElementById('surveyStatusFilter')) document.getElementById('surveyStatusFilter').value = '';
        if (document.getElementById('surveyTargetFilter')) document.getElementById('surveyTargetFilter').value = '';
        filterSurveysTable();
    }

    // Filtrado interactivo en tabla
    function filterSurveysTable() {
        const query = (document.getElementById('surveySearchInput')?.value || '').toLowerCase();
        const statusFilter = (document.getElementById('surveyStatusFilter')?.value || '').trim().toLowerCase();
        const targetFilter = (document.getElementById('surveyTargetFilter')?.value || '').trim().toLowerCase();
        window.filterRecordTable('encuestasTable', function(row) {
            const id = (row.getAttribute('data-id') || '').toLowerCase();
            const title = (row.getAttribute('data-title') || '').toLowerCase();
            const target = (row.getAttribute('data-target') || '').toLowerCase();
            const status = (row.getAttribute('data-status') || '').toLowerCase();

            const matchesQuery = !query || id.includes(query) || title.includes(query) || target.includes(query);
            const matchesStatus = !statusFilter || status.includes(statusFilter);
            const matchesTarget = !targetFilter || target.includes(targetFilter);

            return matchesQuery && matchesStatus && matchesTarget;
        });
    }

    // Inicializar seleccionando la primera encuesta disponible al cargar
    document.addEventListener('DOMContentLoaded', function() {
        const firstRow = document.querySelector('.encuesta-row');
        if (firstRow) {
            firstRow.click();
        }
    });

    // Función para descargar el reporte ejecutivo escrito de la encuesta en PDF (1 Página exacta, Formato Oficial ERP)
    function descargarResumenPDF() {
        const data = currentEncuestaData;
        if (!data || !data.id) return;
        const route = @json(route('egresados.instructor.encuestas.resultados', ['id' => '__SURVEY_ID__'], false));
        window.location.href = route.replace('__SURVEY_ID__', encodeURIComponent(data.id)) + '?download=pdf';
    }

    // Variables de gráficas de ApexCharts en Modal de Resultados
    let chartDonaModal = null;
    let chartBarrasModal = null;
    let chartPertinenciaModal = null;

    // Abrir vista oficial de resultados reales en base de datos
    let sigeResultsRequest = 0;
    async function abrirResultadosModal(customData) {
        const requestId = ++sigeResultsRequest;
        const dialog = document.getElementById('sigeSurveyDialog');
        const frame = document.getElementById('sigeSurveyFrame');
        try {
            const row = document.querySelector('.encuesta-row.selected-row') || document.querySelector('.encuesta-row');
            const data = customData || currentEncuestaData || (row && JSON.parse(row.dataset.survey));
            if (!data || !data.id) throw new Error('Selecciona una encuesta para ver sus resultados.');
            const route = @json(route('egresados.instructor.encuestas.resultados', ['id' => '__SURVEY_ID__'], false));
            const url = new URL(route.replace('__SURVEY_ID__', encodeURIComponent(data.id)), window.location.origin);
            url.searchParams.set('modal', '1');
            if (dialog.open) dialog.close();
            const response = await fetch(url.href, {credentials:'same-origin', headers:{Accept:'text/html'}, cache:'no-store'});
            if (requestId !== sigeResultsRequest) return;
            if (!response.ok) throw new Error('No se pudieron cargar los resultados (HTTP ' + response.status + ').');
            const html = await response.text();
            if (requestId !== sigeResultsRequest) return;
            const parsed = new DOMParser().parseFromString(html, 'text/html');
            if (!parsed.querySelector('.survey-shell')) throw new Error('No se recibió la vista de resultados.');
            const base = parsed.createElement('base');
            base.href = url.href;
            parsed.head.prepend(base);
            frame.onload = function () {
                if (requestId !== sigeResultsRequest) return;
                if (!frame.contentDocument?.querySelector('.survey-shell')) return;
                frame.onload = null;
                if (!dialog.open) dialog.showModal();
                frame.contentWindow.postMessage('sige-animate-results', window.location.origin);
            };
            frame.srcdoc = '<!DOCTYPE html>' + parsed.documentElement.outerHTML;
        } catch (error) {
            if (requestId !== sigeResultsRequest) return;
            console.error('SIGE: error al abrir resultados', error);
            alert(error.message);
        }
    }
    window.abrirResultadosModal = abrirResultadosModal;

    function renderizarGraficasModal() {
        // Las gráficas reales se renderizan en la vista dedicada de resultados con ApexCharts.
    }

    // Exportar el contenido del reporte a PDF en EXACTAMENTE 1 PÁGINA (Sin páginas en blanco)
    function descargarModalResultadosPDF() {
        const elemento = document.getElementById('modal-area-imprimir');
        if (!elemento) return;
        const btn = document.getElementById('btn-modal-pdf');
        const btnText = document.getElementById('btn-modal-pdf-text');
        const surveyId = (document.getElementById('modalResId')?.innerText || 'ENC-025').trim();

        if (btnText) btnText.innerText = 'Generando PDF...';
        if (btn) btn.disabled = true;

        // 1. Mostrar encabezado oficial para PDF
        const printHeader = document.getElementById('modalPrintHeader');
        if (printHeader) printHeader.classList.remove('hidden');

        // 2. Elementos del modal a acomodar temporalmente
        const modalBox = elemento.closest('.bg-white.rounded-3xl');
        const modalBackdrop = elemento.closest('.fixed.inset-0');
        const modalHeader = modalBox ? modalBox.querySelector('.border-b-2') : null;

        const prevModalScroll = elemento.scrollTop;
        const prevWindowScroll = window.scrollY;

        // Ajustes para captura al ras exacta sin huecos ni desbordes
        if (modalHeader) modalHeader.style.display = 'none';
        if (modalBackdrop) {
            modalBackdrop.style.paddingTop = '0px';
            modalBackdrop.style.alignItems = 'flex-start';
        }
        if (modalBox) {
            modalBox.style.marginTop = '0px';
            modalBox.style.borderRadius = '0px';
            modalBox.style.maxHeight = 'none';
        }
        elemento.scrollTop = 0;
        window.scrollTo(0, 0);

        const opciones = {
            margin:       [4, 4, 4, 4],
            filename:     'Reporte_Resultados_' + surveyId + '.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { 
                scale: 2, 
                useCORS: true, 
                logging: false,
                letterRendering: true,
                scrollY: 0,
                scrollX: 0
            },
            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' },
            pagebreak:    { mode: 'avoid-all' }
        };

        const restoreModal = () => {
            if (printHeader) printHeader.classList.add('hidden');
            if (modalHeader) modalHeader.style.display = '';
            if (modalBackdrop) {
                modalBackdrop.style.paddingTop = '';
                modalBackdrop.style.alignItems = '';
            }
            if (modalBox) {
                modalBox.style.marginTop = '';
                modalBox.style.borderRadius = '';
                modalBox.style.maxHeight = '';
            }
            elemento.scrollTop = prevModalScroll;
            window.scrollTo(0, prevWindowScroll);
            if (btnText) btnText.innerText = 'Descargar Reporte (PDF)';
            if (btn) btn.disabled = false;
        };

        setTimeout(() => {
            html2pdf().set(opciones).from(elemento).save().then(() => {
                restoreModal();
            }).catch(err => {
                console.error('Error generando PDF resultados:', err);
                restoreModal();
                alert('Ocurrió un error al generar el PDF de resultados.');
            });
        }, 150);
    }
</script>

@include('egresados::partials._record_pagination')
</body>
</html>
