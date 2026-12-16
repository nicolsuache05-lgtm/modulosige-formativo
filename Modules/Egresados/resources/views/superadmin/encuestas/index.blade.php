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
    <title>SIGE · Gestión de Encuestas — CEFA La Angostura</title>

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
        height: 64px;
        padding: 0 36px;
        position: sticky;
        top: 0;
        z-index: 50;
      }
        box-shadow: 0 4px 14px rgba(0, 19, 30, 0.15);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 36px;
        position: sticky;
        top: 0;
        z-index: 20;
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

      @media (max-width: 768px) {
        .app { grid-template-columns: 1fr; }
        .sidebar { display: none; }
      }
      @media (max-width: 640px) {
        .content { padding: 20px 16px 36px; }
        .topbar { padding: 0 16px; }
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
  <!-- 1. SIDEBAR INSTITUCIONAL -->
  <!-- ============================================== -->
  <aside class="sidebar">
    <a href="{{ route('egresados.dashboard') }}" class="brand">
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
      <a href="{{ route('egresados.dashboard') }}">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Inicio</span>
      </a>
      <a href="{{ route('egresados.index') }}">
        <i class="fa-solid fa-user-graduate"></i>
        <span>Egresados</span>
      </a>
      <a href="{{ route('egresados.instructores') }}">
        <i class="fa-solid fa-chalkboard-user"></i>
        <span>Instructores</span>
      </a>
      <a href="{{ route('egresados.superadmin.encuestas.index') }}" class="active">
        <i class="fa-solid fa-clipboard-question"></i>
        <span>Encuestas</span>
      </a>
      <a href="{{ route('egresados.reportes') }}">
        <i class="fa-solid fa-file-invoice"></i>
        <span>Reportes</span>
      </a>
      <a href="{{ route('egresados.eventos') }}">
        <i class="fa-regular fa-calendar-check"></i>
        <span>Eventos</span>
      </a>
      <a href="{{ route('egresados.noticias') }}">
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



      <!-- Encabezado y botón Crear Encuesta -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
              <h1 class="text-2xl sm:text-3xl font-bold font-editorial text-gray-900 tracking-tight">
                  Gestión de <span class="text-[#39A900]">Encuestas</span>
              </h1>
              <p class="text-xs sm:text-sm text-gray-500 mt-1">Creación, seguimiento y análisis de encuestas institucionales del CEFA.</p>
          </div>
          <div class="flex items-center gap-3">
              <button @click="openModal = true" 
                      type="button" 
                      class="inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-[#39A900] to-[#2e8b00] hover:from-[#2e8b00] hover:to-[#247000] text-white text-xs sm:text-sm font-bold rounded-full transition shadow-md shadow-[#39A900]/25 hover:shadow-lg hover:-translate-y-0.5 cursor-pointer">
                  <i class="fa-solid fa-plus mr-2 text-xs"></i>
                  <span>Crear Encuesta</span>
              </button>
          </div>
      </div>

      <!-- 1. Estadísticas Superiores -->
      @include('egresados::superadmin.encuestas.partials._estadisticas')

      <!-- 1.5 Gráficas Institucionales SIGE (mismo diseño del Dashboard) -->
      @include('egresados::partials._encuestas_dashboard_charts')

      <!-- Layout de la Grilla (Tabla 2/3 + Detalle 1/3) -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
          <!-- 2. Tabla de Encuestas -->
          @include('egresados::superadmin.encuestas.partials._tabla')
          
          <!-- 3. Detalle lateral reactivo -->
          @include('egresados::superadmin.encuestas.partials._detalle')
      </div>

      <!-- 4. Modal para Crear Encuesta -->
      @include('egresados::superadmin.encuestas.partials._modal_crear')

    </div>
  </div>

</div>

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

<!-- Modal de Alertas y Notificaciones Institucionales -->
@include('egresados::superadmin.partials._modal_alertas')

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
            closeForm.action = "{{ url('egresados/superadmin/encuestas') }}/" + data.id + "/cerrar";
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
        const btn = document.getElementById('btnDescargarResumenPDF');
        const btnText = document.getElementById('btnDescargarResumenText');

        const data = currentEncuestaData || {};
        const surveyId = (data.id || document.getElementById('detailSurveyMeta')?.innerText?.match(/ENC[_\-0-9]+/)?.[0] || 'ENC-025').trim();
        const surveyTitle = (data.full_title || data.title || document.getElementById('detailSurveyTitle')?.innerText || 'Encuesta Institucional').trim();
        const surveyDesc = (data.description || document.getElementById('detailSurveyDesc')?.innerText || 'Instrumento para el diagnóstico, seguimiento a la inserción laboral y pertinencia de las competencias adquiridas en el Centro Agroindustrial La Angostura.').trim();
        const surveyDate = (data.date || document.getElementById('detailSurveyDate')?.innerText || new Date().toLocaleDateString('es-CO')).trim();
        const surveyTarget = (data.target || document.getElementById('detailSurveyTarget')?.innerText || 'Comunidad de Egresados CEFA').trim();
        const surveyStatus = (data.status || document.getElementById('detailStatusBadge')?.innerText || 'ACTIVA').trim();
        const surveyCreator = (data.creado_por || 'Coordinación Académica y Seguimiento a Egresados').trim();

        const envVal = (data.enviadas || document.getElementById('detailEnviadas')?.innerText || '0').toString().trim();
        const respVal = (data.respondidas || document.getElementById('detailRespondidas')?.innerText || '0').toString().trim();
        const pendVal = (data.pendientes || document.getElementById('detailPendientes')?.innerText || '0').toString().trim();
        const rateVal = (data.rate || document.getElementById('detailRate')?.innerText || '0%').toString().trim();

        const numEnv = Math.max(1, parseInt(envVal) || 1);
        const numResp = parseInt(respVal) || 0;
        const numPend = Math.max(0, parseInt(pendVal) || (numEnv - numResp));
        const numRate = parseInt(rateVal) || (numEnv > 0 ? Math.round((numResp / numEnv) * 100) : 0);

        if (btnText) btnText.innerText = 'Generando Reporte...';
        if (btn) btn.disabled = true;

        const senaLogo = "{{ $senaLogoBase64 ?: route('egresados.assets.image', 'sige-egresado-logo-transparent.png') }}";

        // Generador de Gráfica Donut en Canvas 2D (Respondidas vs Pendientes)
        function makeSurveyDonutPng(resp, pend) {
            try {
                const cv = document.createElement('canvas');
                cv.width = 360; cv.height = 180;
                const ctx = cv.getContext('2d');
                ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, 360, 180);
                const tot = Math.max(1, resp + pend);
                const pct = Math.round((resp / tot) * 100);
                const ang = (resp / tot) * 2 * Math.PI;
                // Anillo ámbar (Pendientes)
                ctx.beginPath(); ctx.arc(95, 90, 68, 0, 2 * Math.PI); ctx.fillStyle = '#F59E0B'; ctx.fill();
                // Segmento verde (Respondidas)
                ctx.beginPath(); ctx.moveTo(95, 90); ctx.arc(95, 90, 68, -0.5 * Math.PI, -0.5 * Math.PI + ang); ctx.fillStyle = '#39A900'; ctx.fill();
                // Hueco central
                ctx.beginPath(); ctx.arc(95, 90, 42, 0, 2 * Math.PI); ctx.fillStyle = '#ffffff'; ctx.fill();
                ctx.fillStyle = '#001A29'; ctx.font = 'bold 20px Arial'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.fillText(pct + '%', 95, 90);
                // Leyendas
                ctx.fillStyle = '#39A900'; ctx.fillRect(195, 62, 14, 14);
                ctx.fillStyle = '#1e293b'; ctx.font = 'bold 12px Arial'; ctx.textAlign = 'left';
                ctx.fillText('Respondidas: ' + resp + ' (' + pct + '%)', 218, 74);
                ctx.fillStyle = '#F59E0B'; ctx.fillRect(195, 102, 14, 14);
                ctx.fillStyle = '#1e293b';
                ctx.fillText('En Trámite: ' + pend + ' (' + (100 - pct) + '%)', 218, 114);
                return cv.toDataURL('image/png');
            } catch(e) { return ''; }
        }

        // Generador de Gráfica de Barras en Canvas 2D (Lograda vs Meta CEFA)
        function makeSurveyBarPng(rate) {
            try {
                const cv = document.createElement('canvas');
                cv.width = 360; cv.height = 180;
                const ctx = cv.getContext('2d');
                ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, 360, 180);
                ctx.strokeStyle = '#cbd5e1'; ctx.lineWidth = 1.5;
                ctx.beginPath(); ctx.moveTo(35, 145); ctx.lineTo(330, 145); ctx.stroke();
                const r = Math.min(100, Math.max(0, rate));
                const h1 = Math.round((r / 100) * 100);
                const h2 = Math.round((75 / 100) * 100);
                // Barra 1: Lograda
                ctx.fillStyle = '#39A900'; ctx.fillRect(75, 145 - h1, 65, h1);
                ctx.fillStyle = '#166534'; ctx.font = 'bold 14px Arial'; ctx.textAlign = 'center';
                ctx.fillText(r + '%', 107, Math.max(22, 138 - h1));
                ctx.fillStyle = '#334155'; ctx.font = 'bold 11px Arial'; ctx.fillText('Lograda', 107, 162);
                // Barra 2: Meta CEFA (75%)
                ctx.fillStyle = '#002336'; ctx.fillRect(205, 145 - h2, 65, h2);
                ctx.fillStyle = '#002336'; ctx.font = 'bold 14px Arial';
                ctx.fillText('75%', 237, 138 - h2);
                ctx.fillStyle = '#334155'; ctx.font = 'bold 11px Arial'; ctx.fillText('Meta CEFA', 237, 162);
                return cv.toDataURL('image/png');
            } catch(e) { return ''; }
        }

        const chart1Img = makeSurveyDonutPng(numResp, numPend);
        const chart2Img = makeSurveyBarPng(numRate);

        const container = document.createElement('div');
        container.style.padding = '4px 14px';
        container.style.fontFamily = "'Segoe UI', Arial, Helvetica, sans-serif";
        container.style.color = '#1e293b';
        container.style.backgroundColor = '#ffffff';
        container.style.lineHeight = '1.35';

        container.innerHTML = `
            <!-- Encabezado Institucional SENA ERP -->
            <div style="background: #001A29; border-bottom: 3.5px solid #39A900; border-radius: 6px 6px 0 0; padding: 10px 14px; color: #ffffff;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="width: 42px; vertical-align: middle;">
                            <img src="${senaLogo}" style="width: 44px; height: 40px; object-fit: contain;">
                        </td>
                        <td style="vertical-align: middle; padding-left: 10px;">
                            <div style="font-size: 7.5px; font-weight: bold; color: #62E31D; text-transform: uppercase; letter-spacing: 0.8px;">SERVICIO NACIONAL DE APRENDIZAJE · SENA EMPRESA</div>
                            <div style="font-size: 13px; font-weight: bold; color: #ffffff; margin-top: 1px;">Centro de Formación Agroindustrial La Angostura — CEFA</div>
                            <div style="font-size: 9px; color: #cbd5e1;">Sistema Institucional de Gestión y Seguimiento a Egresados (SIGE ERP)</div>
                        </td>
                        <td style="text-align: right; vertical-align: middle;">
                            <span style="background: #39A900; color: #ffffff; padding: 3px 8px; font-size: 8.5px; font-weight: bold; border-radius: 4px; text-transform: uppercase;">INFORME OFICIAL</span>
                            <div style="font-size: 8.5px; color: #94a3b8; margin-top: 2px;">Emisión: ${new Date().toLocaleDateString('es-CO')}</div>
                            <div style="font-size: 8.5px; color: #62E31D; font-weight: bold;">Cód: ${surveyId}</div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Franja de Identificación -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: none; padding: 7px 14px; margin-bottom: 8px; border-radius: 0 0 6px 6px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 10px;">
                    <tr>
                        <td style="color: #001A29; font-weight: bold;">
                            <span style="color: #39A900; margin-right: 4px;">●</span> Encuesta: <span style="color: #0f172a;">${surveyTitle}</span>
                        </td>
                        <td style="text-align: right; color: #64748b;">
                            Población: <strong style="color: #001A29;">${surveyTarget}</strong> &nbsp;|&nbsp; 
                            Estado: <strong style="color: ${surveyStatus === 'ACTIVA' ? '#166534' : '#475569'};">${surveyStatus}</strong>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Tarjetas de Métricas KPI Rápidas -->
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 8px;">
                <tr>
                    <td style="width: 25%; padding: 0 3px 0 0;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #001A29; border-radius: 5px; padding: 6px 8px; text-align: center;">
                            <div style="font-size: 7.5px; font-weight: bold; color: #64748b; text-transform: uppercase;">Convocados</div>
                            <div style="font-size: 14px; font-weight: 900; color: #001A29; margin-top: 1px;">${envVal}</div>
                        </div>
                    </td>
                    <td style="width: 25%; padding: 0 3px;">
                        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-top: 3px solid #39A900; border-radius: 5px; padding: 6px 8px; text-align: center;">
                            <div style="font-size: 7.5px; font-weight: bold; color: #166534; text-transform: uppercase;">Respondidas</div>
                            <div style="font-size: 14px; font-weight: 900; color: #166534; margin-top: 1px;">${respVal}</div>
                        </div>
                    </td>
                    <td style="width: 25%; padding: 0 3px;">
                        <div style="background: #fffbeb; border: 1px solid #fde68a; border-top: 3px solid #f59e0b; border-radius: 5px; padding: 6px 8px; text-align: center;">
                            <div style="font-size: 7.5px; font-weight: bold; color: #b45309; text-transform: uppercase;">En Trámite</div>
                            <div style="font-size: 14px; font-weight: 900; color: #b45309; margin-top: 1px;">${pendVal}</div>
                        </div>
                    </td>
                    <td style="width: 25%; padding: 0 0 0 3px;">
                        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-top: 3px solid #059669; border-radius: 5px; padding: 6px 8px; text-align: center;">
                            <div style="font-size: 7.5px; font-weight: bold; color: #047857; text-transform: uppercase;">Tasa Respuesta</div>
                            <div style="font-size: 14px; font-weight: 900; color: #047857; margin-top: 1px;">${rateVal}</div>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Ficha Técnica -->
            <div style="border: 1px solid #e2e8f0; border-radius: 6px; padding: 7px 10px; margin-bottom: 8px; background: #ffffff;">
                <div style="font-size: 9.5px; font-weight: bold; color: #001A29; text-transform: uppercase; border-bottom: 1px solid #edf2f7; padding-bottom: 3px; margin-bottom: 5px;">
                    Ficha Técnica y Datos de Emisión
                </div>
                <table style="width: 100%; border-collapse: collapse; font-size: 9px; background: #f8fafc; border-radius: 4px;">
                    <tr>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; width: 33%;"><strong>Código:</strong> ${surveyId}</td>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; width: 33%;"><strong>Fecha Publicación:</strong> ${surveyDate}</td>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; width: 34%;"><strong>Población:</strong> ${surveyTarget}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 4px 8px; border: 1px solid #e2e8f0;"><strong>Responsable:</strong> ${surveyCreator}</td>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0;"><strong>Ámbito:</strong> Regional Huila — CEFA</td>
                    </tr>
                </table>
            </div>

            <!-- Objetivo y Alcance -->
            <div style="border: 1px solid #e2e8f0; border-left: 3.5px solid #39A900; border-radius: 5px; padding: 6px 10px; margin-bottom: 8px; background: #ffffff;">
                <div style="font-size: 9px; font-weight: bold; color: #001A29; text-transform: uppercase; margin-bottom: 2px;">
                    Objetivo y Alcance del Instrumento
                </div>
                <p style="font-size: 8.5px; color: #334155; margin: 0; line-height: 1.35; text-align: justify;">
                    ${surveyDesc} Permite recolectar evidencias fácticas sobre la pertinencia formativa, inserción laboral y efectividad de las competencias orientadas en el Centro Agroindustrial La Angostura.
                </p>
            </div>

            <!-- Consolidado de Participación -->
            <div style="font-size: 9.5px; font-weight: bold; color: #001A29; text-transform: uppercase; margin-bottom: 4px;">
                Consolidado de Participación y Efectividad
            </div>
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 8px; font-size: 9.5px;">
                <thead>
                    <tr style="background: #001A29; color: #ffffff;">
                        <th style="padding: 5px 8px; text-align: left; border: 1px solid #001A29;">Indicador de Recolección</th>
                        <th style="padding: 5px 8px; text-align: center; border: 1px solid #001A29; width: 80px;">Muestra</th>
                        <th style="padding: 5px 8px; text-align: left; border: 1px solid #001A29;">Detalle Operativo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; font-weight: bold;">Egresados Convocados (Enviadas)</td>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; text-align: center; font-weight: bold; font-size: 11px; color: #001A29;">${envVal}</td>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; color: #64748b; font-size: 8.5px;">Cuestionarios enviados y convocatorias oficiales notificadas</td>
                    </tr>
                    <tr style="background: #f8fafc;">
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; font-weight: bold;">Cuestionarios Completados (Respondidas)</td>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; text-align: center; font-weight: bold; font-size: 11px; color: #39A900;">${respVal}</td>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; color: #64748b; font-size: 8.5px;">Respuestas válidas procesadas y consolidadas en base de datos</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; font-weight: bold;">Cuestionarios en Trámite (Pendientes)</td>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; text-align: center; font-weight: bold; font-size: 11px; color: #d97706;">${pendVal}</td>
                        <td style="padding: 4px 8px; border: 1px solid #e2e8f0; color: #64748b; font-size: 8.5px;">Egresados en proceso de diligenciamiento dentro del cronograma</td>
                    </tr>
                    <tr style="background: #f0fdf4;">
                        <td style="padding: 4px 8px; border: 1px solid #bbf7d0; font-weight: bold; color: #166534;">Tasa Global de Respuesta</td>
                        <td style="padding: 4px 8px; border: 1px solid #bbf7d0; text-align: center; font-weight: 900; font-size: 12px; color: #15803d;">${rateVal}</td>
                        <td style="padding: 4px 8px; border: 1px solid #bbf7d0; color: #166534; font-size: 8.5px; font-weight: bold;">Nivel de representatividad estadística alcanzado en el instrumento</td>
                    </tr>
                </tbody>
            </table>

            <!-- Visualización Gráfica -->
            <div style="border: 1px solid #e2e8f0; border-radius: 6px; padding: 6px 10px; margin-bottom: 8px; background: #ffffff;">
                <div style="font-size: 9px; font-weight: bold; color: #001A29; text-transform: uppercase; border-bottom: 1px solid #edf2f7; padding-bottom: 3px; margin-bottom: 5px; display: flex; justify-content: space-between;">
                    <span>Visualización Gráfica del Instrumento (SIGE ERP)</span>
                    <span style="color: #39A900; font-size: 8.5px; font-weight: bold;">CEFA · Regional Huila</span>
                </div>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="width: 50%; padding: 2px 6px; vertical-align: top; text-align: center; border-right: 1px dashed #e2e8f0;">
                            <div style="font-size: 8.5px; font-weight: bold; color: #334155; margin-bottom: 3px;">
                                Distribución de Respuesta (%)
                            </div>
                            <img src="${chart1Img}" style="max-width: 90%; max-height: 95px; object-fit: contain; margin: 0 auto; display: block;">
                        </td>
                        <td style="width: 50%; padding: 2px 6px; vertical-align: top; text-align: center;">
                            <div style="font-size: 8.5px; font-weight: bold; color: #334155; margin-bottom: 3px;">
                                Participación vs Meta CEFA (75%)
                            </div>
                            <img src="${chart2Img}" style="max-width: 90%; max-height: 95px; object-fit: contain; margin: 0 auto; display: block;">
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Ejes y Conclusión en 2 columnas -->
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 8px;">
                <tr>
                    <td style="width: 50%; vertical-align: top; padding-right: 4px;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 5px; padding: 5px 8px; font-size: 8px; color: #334155;">
                            <div style="font-size: 8.5px; font-weight: bold; color: #001A29; text-transform: uppercase; margin-bottom: 2px;">Dimensiones Evaluadas</div>
                            <div>• Vinculación Laboral y Salarios</div>
                            <div>• Pertinencia Curricular CEFA</div>
                            <div>• Calidad Formación SENA</div>
                        </div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding-left: 4px;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 5px; padding: 5px 8px; font-size: 8px; color: #334155;">
                            <div style="font-size: 8.5px; font-weight: bold; color: #001A29; text-transform: uppercase; margin-bottom: 2px;">Conclusión Institucional</div>
                            <p style="margin: 0; line-height: 1.3;">La muestra recolectada valida la trazabilidad ocupacional y aporta datos para los comités de pertinencia y acreditación institucional.</p>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Habeas Data -->
            <div style="background: #f0faf3; border: 1px solid #bbf7d0; border-radius: 4px; padding: 4px 8px; font-size: 8px; color: #166534; margin-bottom: 10px; line-height: 1.3;">
                <strong>Tratamiento de Información (Ley 1581 de 2012):</strong> Reserva estadística con fines académicos y de caracterización institucional del SENA.
            </div>

            <!-- Firmas -->
            <table style="width: 100%; border-collapse: collapse; margin-top: 8px; margin-bottom: 6px;">
                <tr>
                    <td style="width: 46%; text-align: center; vertical-align: top;">
                        <div style="border-top: 1px solid #94a3b8; width: 80%; margin: 0 auto; padding-top: 3px;">
                            <div style="font-size: 9px; font-weight: bold; color: #001A29;">Coordinación Académica</div>
                            <div style="font-size: 7.5px; color: #64748b;">CEFA La Angostura — SENA</div>
                        </div>
                    </td>
                    <td style="width: 8%;"></td>
                    <td style="width: 46%; text-align: center; vertical-align: top;">
                        <div style="border-top: 1px solid #94a3b8; width: 80%; margin: 0 auto; padding-top: 3px;">
                            <div style="font-size: 9px; font-weight: bold; color: #001A29;">Líder de Seguimiento a Egresados</div>
                            <div style="font-size: 7.5px; color: #64748b;">Sistema Institucional SIGE ERP</div>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Footer -->
            <div style="border-top: 1px solid #cbd5e1; padding-top: 4px; text-align: center; font-size: 7.5px; color: #64748b; margin-top: 4px;">
                SISTEMA DE GESTIÓN DE EGRESADOS (SIGE) • SENA EMPRESA CEFA • LA ANGOSTURA — {{ date('Y') }}
            </div>
        `;

        const prevScrollX = window.scrollX || window.pageXOffset || 0;
        const prevScrollY = window.scrollY || window.pageYOffset || 0;

        // Desplazar instantáneamente arriba para que la captura se inicie en el borde superior de la hoja
        document.documentElement.style.scrollBehavior = 'auto';
        document.body.style.scrollBehavior = 'auto';
        window.scrollTo(0, 0);

        const opt = {
            margin:       [3, 5, 5, 5],
            filename:     'Reporte_Institucional_' + surveyId + '.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2, scrollY: 0, scrollX: 0 },
            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        setTimeout(() => {
            html2pdf().set(opt).from(container).save().then(() => {
                window.scrollTo(prevScrollX, prevScrollY);
                if (btnText) btnText.innerText = 'Descargar Reporte (PDF)';
                if (btn) btn.disabled = false;
            }).catch(err => {
                window.scrollTo(prevScrollX, prevScrollY);
                console.error('Error generando reporte escrito:', err);
                if (btnText) btnText.innerText = 'Descargar Reporte (PDF)';
                if (btn) btn.disabled = false;
                alert('Ocurrió un error al generar el reporte.');
            });
        }, 50);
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
            const route = @json(route('egresados.superadmin.encuestas.resultados', ['id' => '__SURVEY_ID__'], false));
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
