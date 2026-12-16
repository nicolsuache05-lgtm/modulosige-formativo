<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>SIGE · Resultados de Encuesta {{ $encuesta['id'] ?? 'ENC-025' }} — CEFA La Angostura</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ route('egresados.assets.image', 'sige-egresado-favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ route('egresados.assets.image', 'sige-egresado-favicon.png') }}">

    <!-- Google Fonts: Poppins & Nunito (Tipografía Institucional SENA Empresa ERP) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script defer src="https://cdn.tailwindcss.com"></script>

    <!-- Highcharts + 3D para gráficas institucionales idénticas al Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/highcharts@11.4.8/highcharts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/highcharts@11.4.8/highcharts-3d.js"></script>

    <!-- html2pdf.js CDN para generación de PDFs de alta fidelidad con gráficas vectoriales -->
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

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
    
      .survey-shell{max-width:1100px;margin:0 auto;background:white;border-radius:24px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 18px 60px #001a2920;display:flex;flex-direction:column;max-height:calc(100dvh - 115px)}
      .survey-head{display:flex;align-items:center;gap:16px;padding:24px 28px;background:linear-gradient(115deg,#00131e,#002336);color:white;border-bottom:2px solid #39a900;flex-shrink:0}.survey-head h1{font-size:21px;font-weight:800;overflow-wrap:anywhere}.survey-kicker{font-size:11px;font-weight:800;color:#83e64b;letter-spacing:.06em}.survey-icon{width:48px;height:48px;border-radius:15px;background:#39a900;display:grid;place-items:center;font-size:22px;flex-shrink:0}.survey-close{padding:12px;color:white}.survey-body{padding:26px;background:#f5f8f7;overflow:auto;min-height:0}.survey-kpi{min-width:0;overflow-wrap:anywhere}.survey-kpi:last-child{background:linear-gradient(125deg,#079669,#318900);color:white}.survey-kpi:last-child h3,.survey-kpi:last-child p{color:white}.survey-question{min-width:0;overflow-wrap:anywhere;break-inside:avoid}.survey-number{display:inline-grid;place-items:center;background:#eaf7e5;color:#267800;border-radius:8px;width:28px;height:28px;margin-right:5px}.survey-note{display:flex;gap:12px;padding:18px;border:1px solid #b9e9d6;background:#ecfaf4;border-radius:16px;color:#08654e;font-size:12px}.survey-note i{font-size:20px}.survey-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 24px;border-top:1px solid #e2e8f0;background:white;flex-shrink:0}.survey-footer>div{flex-wrap:wrap}.survey-back{background:#f1f5f4;border-radius:10px;padding:10px 16px;font-weight:700;font-size:13px}.survey-export .survey-body{overflow:visible}.survey-export{max-height:none}.survey-export .survey-question{break-inside:avoid}@media(max-width:640px){.survey-shell{max-height:calc(100dvh - 90px)}.survey-head,.survey-body{padding:16px}.survey-head h1{font-size:16px}.survey-footer{padding:12px}.survey-icon{display:none}}

html:has(body.survey-embedded),body.survey-embedded{height:100%;margin:0;overflow:hidden;background:white}
.survey-embedded .sidebar,.survey-embedded .topbar{display:none!important}
.survey-embedded .app,.survey-embedded .main,.survey-embedded .content{display:block!important;width:100%;height:100%;min-height:0!important;margin:0!important;padding:0!important;overflow:hidden}
.survey-embedded .survey-shell{width:100%;height:100%;max-width:none;max-height:none;margin:0;border:0;border-radius:0;box-shadow:none}
.survey-embedded .survey-body{flex:1;min-height:0;overflow-y:auto}
.survey-embedded .survey-export .survey-body{overflow:visible;flex:none}
.survey-embedded .survey-export{height:auto}

.survey-embedded .survey-close{display:none!important}
.survey-kpi{padding:16px!important}.survey-body{padding:22px!important}
.sige-charts{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin:16px 0}
.sige-dash-card{padding:0;overflow:hidden;border-radius:18px;border:1px solid #e2e8f0;box-shadow:0 8px 24px rgba(0,19,30,0.06);background:#ffffff;display:flex;flex-direction:column;min-width:0;break-inside:avoid}
.sige-dash-card-head{background:linear-gradient(135deg,#00131E 0%,#002336 62%,#14532D 100%);padding:13px 16px;display:flex;align-items:center;justify-content:space-between;gap:10px;border-bottom:3px solid #39A900}
.sige-dash-card-icon{width:36px;height:36px;border-radius:10px;background:rgba(57,169,0,0.2);border:1px solid rgba(98,227,29,0.45);display:flex;align-items:center;justify-content:center;color:#62E31D;font-size:15px;flex-shrink:0}
.sige-dash-card-title{margin:0;font-size:14px;font-weight:800;color:#ffffff;line-height:1.2}
.sige-dash-card-sub{margin:2px 0 0 0;font-size:10.5px;color:rgba(255,255,255,0.78);font-weight:500}
.sige-dash-card-pill{background:#ffffff;color:#00131E;font-size:10.5px;font-weight:700;padding:4px 11px;border-radius:999px;display:inline-flex;align-items:center;gap:5px;box-shadow:0 2px 8px rgba(0,0,0,0.15);white-space:nowrap}
.sige-dash-card-foot{height:4px;background:linear-gradient(90deg,#00131E 0%,#39A900 50%,#62E31D 100%);margin-top:auto}
.sige-donut-grid{padding:14px 16px;flex:1;display:grid;grid-template-columns:1fr 1.05fr;align-items:center;gap:12px}
.sige-donut-wrap{position:relative;width:100%;height:225px;display:flex;align-items:center;justify-content:center}
.sige-donut-center{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:54px;height:54px;border-radius:999px;background:#ffffff;box-shadow:0 4px 14px rgba(0,19,30,0.12);border:2px solid #f1f5f9;display:flex;align-items:center;justify-content:center;pointer-events:none}
.sige-legend-box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:10px 12px;display:flex;flex-direction:column;gap:8px;max-height:215px;overflow-y:auto}
.sige-q-panel{border:1px solid #e2e8f0;border-radius:16px;padding:12px 14px;background:#ffffff;display:flex;flex-direction:column;justify-content:space-between;min-width:0}
.sige-q-panel-title{font-size:11.5px;font-weight:800;color:#00131E;display:flex;align-items:center;gap:7px;padding-bottom:8px;margin-bottom:6px;border-bottom:1px solid #eef2f6}
.sige-zero{font-size:11px;color:#5a6e7d;text-align:center;margin-top:10px}
@media(max-width:760px){.sige-charts{grid-template-columns:1fr}.sige-donut-grid{grid-template-columns:1fr}}

/* Animaciones de entrada del dashboard; se activan al abrir el modal. */
@keyframes sigeKpiIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
.sige-enter .survey-kpi { animation:sigeKpiIn .45s ease-out both; }
.sige-enter .survey-kpi:nth-child(2) { animation-delay:.07s; }
.sige-enter .survey-kpi:nth-child(3) { animation-delay:.14s; }
.sige-enter .survey-kpi:nth-child(4) { animation-delay:.21s; }
@media (prefers-reduced-motion:reduce), print { .sige-enter * { animation:none!important; } }

</style>
</head>
<body class="{{ request()->boolean('modal') ? 'survey-embedded' : '' }}">

@php
    $isInstructor = ($role ?? 'superadmin') === 'instructor';
    $surveyIndexRoute = $isInstructor ? 'egresados.instructor.encuestas.index' : 'egresados.superadmin.encuestas.index';
@endphp
<div class="app">

  <!-- ============================================== -->
  <!-- 1. SIDEBAR INSTITUCIONAL -->
  <!-- ============================================== -->
  <aside class="sidebar">
    <a href="{{ route($isInstructor ? 'egresados.instructor.dashboard' : 'egresados.dashboard') }}" class="brand">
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
      <a href="{{ route($isInstructor ? 'egresados.instructor.dashboard' : 'egresados.dashboard') }}">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Inicio</span>
      </a>
      <a href="{{ route($isInstructor ? 'egresados.instructor.directorio' : 'egresados.index') }}">
        <i class="fa-solid fa-user-graduate"></i>
        <span>Egresados</span>
      </a>
      @unless($isInstructor)
        <a href="{{ route('egresados.instructores') }}">
          <i class="fa-solid fa-chalkboard-user"></i>
          <span>Instructores</span>
        </a>
      @endunless
      <a href="{{ route($surveyIndexRoute) }}" class="active">
        <i class="fa-solid fa-clipboard-question"></i>
        <span>Encuestas</span>
      </a>
      <a href="{{ route($isInstructor ? 'egresados.instructor.reportes.index' : 'egresados.reportes') }}">
        <i class="fa-solid fa-file-invoice"></i>
        <span>Reportes</span>
      </a>
      <a href="{{ route($isInstructor ? 'egresados.instructor.eventos.index' : 'egresados.eventos') }}">
        <i class="fa-regular fa-calendar-check"></i>
        <span>Eventos</span>
      </a>
      <a href="{{ route($isInstructor ? 'egresados.instructor.noticias.index' : 'egresados.noticias') }}">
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

      <section class="survey-shell" role="dialog" aria-labelledby="survey-heading">
      <header class="survey-head">
        <div class="survey-icon"><i class="fa-solid fa-chart-pie"></i></div>
        <div class="min-w-0 flex-1">
          <p class="survey-kicker">INDICADORES Y ESTADÍSTICAS · SIGE ERP · {{ $encuesta['id'] ?? 'ENC' }}</p>
          <h1 id="survey-heading">{{ $encuesta['full_title'] ?? $encuesta['title'] ?? 'Resultados de encuesta' }}</h1>
          <p class="text-sm text-white/80">Público: {{ $encuesta['target'] ?? 'No especificado' }} · {{ $encuesta['status'] ?? 'ACTIVA' }}</p>
        </div>
        <a class="survey-close" href="{{ route($surveyIndexRoute) }}" aria-label="Cerrar resultados"><i class="fa-solid fa-xmark"></i></a>
      </header>
      <!-- =============== INICIO ÁREA DEL PDF =============== -->
      <!-- Todo lo que esté dentro de este div 'area-imprimir' es lo que saldrá en el reporte PDF -->
      <div id="area-imprimir" class="survey-body space-y-6">

          <!-- Encabezado Institucional Exclusivo para el PDF -->
          <div class="hidden print-header mb-4 p-5 bg-white rounded-2xl border border-gray-200 text-center shadow-xs">
              <div class="flex items-center justify-center gap-3 mb-2">
                  <img src="{{ route('egresados.assets.image', 'sige-egresado-logo-transparent.png') }}" alt="Logo SIGE Egresado CEFA" style="width: 48px; height: 44px; object-fit: contain;">
                  <div class="text-left">
                      <h2 class="text-lg font-bold text-[#001A29] font-editorial leading-tight">SENA Empresa · CEFA La Angostura</h2>
                      <p class="text-[10px] text-gray-500 font-semibold uppercase tracking-wider">Sistema de Gestión de Egresados (SIGE)</p>
                  </div>
              </div>
              <div class="border-t border-gray-100 pt-2.5 mt-2">
                  <h3 class="text-base font-bold text-gray-900">
                      Reporte de Resultados: {{ $encuesta['full_title'] ?? $encuesta['title'] ?? 'Inserción Laboral 2026' }}
                  </h3>
                  <p class="text-xs text-gray-500 mt-0.5">
                      ID: <strong>{{ $encuesta['id'] ?? 'ENC-025' }}</strong> | Público: <strong>{{ $encuesta['target'] ?? 'Egresado ADSO' }}</strong> | Fecha Emisión: {{ date('d/m/Y H:i') }}
                  </p>
              </div>
          </div>

          @php
              $totalRespuestas = collect($preguntasResultados)->sum('participantes');
              $convocados = max(0, (int) ($encuesta['enviadas'] ?? 0));
              $respondidos = max(0, (int) ($encuesta['respondidas'] ?? $participantes));
              $pendientes = max(0, (int) ($encuesta['pendientes'] ?? ($convocados - $respondidos)));
              $tasa = $convocados ? round(100 * $respondidos / $convocados, 1) : 0;
              $porcion = ($respondidos + $pendientes) ? 100 * $respondidos / ($respondidos + $pendientes) : 0;
          @endphp
          <div class="survey-kpis grid grid-cols-2 md:grid-cols-4 gap-4">
              @foreach([['Egresados convocados',$convocados],['Cuestionarios respondidos',$respondidos],['Pendientes',$pendientes],['Tasa de respuesta',$tasa.'%']] as $kpi)
              <div class="survey-kpi bg-white p-5 rounded-2xl border border-gray-100 shadow-sm"><p class="text-xs font-bold text-gray-400 uppercase">{{ $kpi[0] }}</p><h3 class="text-2xl font-black">{{ $kpi[1] }}</h3></div>
              @endforeach
          </div>
          <div class="sige-charts" style="margin-bottom:24px">
              <!-- Card 1: Actividad de la Encuesta (Highcharts 3D Bar) -->
              <section class="sige-dash-card">
                  <div class="sige-dash-card-head">
                      <div style="display:flex; align-items:center; gap:10px;">
                          <div class="sige-dash-card-icon"><i class="fa-solid fa-chart-column"></i></div>
                          <div>
                              <h4 class="sige-dash-card-title">Actividad de la encuesta</h4>
                              <p class="sige-dash-card-sub">Convocados, respondidos y pendientes</p>
                          </div>
                      </div>
                      <span class="sige-dash-card-pill"><i class="fa-solid fa-users" style="color:#39A900;"></i> {{ $convocados }}</span>
                  </div>
                  <div style="padding:14px 16px 12px 16px; flex:1; display:flex; flex-direction:column; justify-content:space-between;">
                      <div id="sigeSurveyResumenBarChart" style="width:100%; height:205px;"></div>
                      <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:6px; margin-top:4px; padding-top:8px; border-top:1px solid #f1f5f9;">
                          <div style="display:flex; flex-direction:column; align-items:center; gap:4px;">
                              <span style="width:28px; height:28px; border-radius:999px; background:#39A900; color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 3px 8px rgba(57,169,0,0.3);"><i class="fa-solid fa-paper-plane"></i></span>
                              <span style="font-size:10.5px; font-weight:700; color:#00131E;">Convocados</span>
                          </div>
                          <div style="display:flex; flex-direction:column; align-items:center; gap:4px;">
                              <span style="width:28px; height:28px; border-radius:999px; background:#002336; color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 3px 8px rgba(0,35,54,0.28);"><i class="fa-solid fa-circle-check"></i></span>
                              <span style="font-size:10.5px; font-weight:700; color:#00131E;">Respondidos</span>
                          </div>
                          <div style="display:flex; flex-direction:column; align-items:center; gap:4px;">
                              <span style="width:28px; height:28px; border-radius:999px; background:#15803D; color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 3px 8px rgba(21,128,61,0.28);"><i class="fa-solid fa-clock"></i></span>
                              <span style="font-size:10.5px; font-weight:700; color:#00131E;">Pendientes</span>
                          </div>
                      </div>
                  </div>
                  <div class="sige-dash-card-foot"></div>
              </section>

              <!-- Card 2: Participación de Egresados (Highcharts Donut + Leyenda Card) -->
              <section class="sige-dash-card">
                  <div class="sige-dash-card-head">
                      <div style="display:flex; align-items:center; gap:10px;">
                          <div class="sige-dash-card-icon"><i class="fa-solid fa-chart-pie"></i></div>
                          <div>
                              <h4 class="sige-dash-card-title">Participación de egresados</h4>
                              <p class="sige-dash-card-sub">Cobertura y efectividad de respuesta</p>
                          </div>
                      </div>
                      <span class="sige-dash-card-pill"><i class="fa-solid fa-chart-line" style="color:#39A900;"></i> {{ $tasa }}%</span>
                  </div>
                  <div class="sige-donut-grid">
                      <div class="sige-donut-wrap">
                          <div id="sigeSurveyResumenDonutChart" style="width:100%; height:225px;"></div>
                          <div class="sige-donut-center">
                              <i class="fa-solid fa-clipboard-check" style="font-size:20px; color:#39A900;"></i>
                          </div>
                      </div>
                      <div id="sigeSurveyResumenLegend" class="sige-legend-box"></div>
                  </div>
                  <div class="sige-dash-card-foot"></div>
              </section>
          </div>
          <div class="grid grid-cols-1 lg:grid-cols-1 gap-6 items-start">
              @forelse($preguntasResultados as $index => $pregunta)
                  <article class="survey-question sige-dash-card">
                      <div class="sige-dash-card-head">
                          <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                              <div class="sige-dash-card-icon" style="font-weight:800;">{{ $loop->iteration }}</div>
                              <div style="min-width:0;">
                                  <h3 class="sige-dash-card-title" style="overflow-wrap:anywhere;">{{ $pregunta['texto'] }}</h3>
                                  <p class="sige-dash-card-sub">{{ $pregunta['participantes'] }} participantes respondieron · {{ $pregunta['tipo'] }}</p>
                              </div>
                          </div>
                          <span class="sige-dash-card-pill"><i class="fa-solid fa-users" style="color:#39A900;"></i> {{ $pregunta['participantes'] }}</span>
                      </div>

                      <div style="padding:16px 18px;">
                      @if(in_array($pregunta['tipo'], ['texto_corto', 'parrafo'], true))
                          @if(count($pregunta['respuestas_texto']))
                              <ul class="space-y-2">
                                  @foreach($pregunta['respuestas_texto'] as $respuesta)
                                      <li class="rounded-xl bg-slate-50 border border-slate-200/80 px-3.5 py-2.5 text-sm text-gray-700 font-medium">{{ $respuesta }}</li>
                                  @endforeach
                              </ul>
                          @else
                              <p class="text-sm text-gray-400">Aún no hay respuestas para esta pregunta.</p>
                          @endif
                      @else
                          <div id="grafica-pregunta-{{ $index }}" class="w-full"></div>
                          <div class="overflow-x-auto mt-3 rounded-xl border border-slate-200/80">
                              <table class="w-full text-left text-xs">
                                  <thead><tr class="bg-slate-50 border-b border-slate-200 text-[#00131E] font-bold"><th class="py-2.5 px-3">Respuesta</th><th class="py-2.5 px-3">Cantidad</th><th class="py-2.5 px-3">Porcentaje</th></tr></thead>
                                  <tbody>
                                      @foreach($pregunta['respuestas'] as $respuesta)
                                          <tr class="border-b border-gray-100 last:border-b-0">
                                              <td class="py-2 px-3 font-medium text-gray-800">{{ $respuesta['respuesta'] }}</td>
                                              <td class="py-2 px-3 font-bold text-[#00131E]">{{ $respuesta['cantidad'] }}</td>
                                              <td class="py-2 px-3 font-bold text-[#39A900]">{{ number_format($respuesta['porcentaje'], 1) }}%</td>
                                          </tr>
                                      @endforeach
                                  </tbody>
                              </table>
                          </div>
                      @endif
                      </div>
                      <div class="sige-dash-card-foot"></div>
                  </article>
              @empty
                  <p class="sige-zero">No hay preguntas individuales disponibles para desglosar las respuestas. Los indicadores superiores corresponden a las estadísticas generales de la encuesta.</p>
              @endforelse
          </div>
          <div class="survey-note"><i class="fa-solid fa-circle-check"></i><div><strong>Resultados registrados en SIGE</strong><p>Los indicadores generales corresponden al detalle de la encuesta. El desglose por pregunta utiliza únicamente las respuestas individuales disponibles. En preguntas de selección múltiple, los porcentajes pueden sumar más del 100%.</p></div></div>
      </div>
      <!-- =============== FIN ÁREA DEL PDF =============== -->
      <footer class="survey-footer" style="justify-content:flex-end"><a class="survey-back" href="{{ route($surveyIndexRoute) }}">Cerrar</a></footer>
      </section>

    </div>
  </div>

</div>

<!-- LIBRERÍA HIGHCHARTS 3D Y CONFIGURACIÓN IDÉNTICA AL DASHBOARD -->
<script>
if (document.body.classList.contains('survey-embedded') && window.parent !== window) {
 document.querySelectorAll('.survey-close,.survey-back').forEach(link => link.addEventListener('click', event => { event.preventDefault(); window.parent.postMessage('sige-close-survey',new URL(document.baseURI).origin); }));
 document.addEventListener('keydown', event => { if(event.key==='Escape') window.parent.postMessage('sige-close-survey',new URL(document.baseURI).origin); });
}

const SURVEY_RESULTS_DATA = @json($preguntasResultados);
const SURVEY_SUMMARY_STATS = {
    convocados: {{ (int) $convocados }},
    respondidos: {{ (int) $respondidos }},
    pendientes: {{ (int) $pendientes }},
    tasa: {{ (float) $tasa }}
};

function sigeRender3dBar(el, categories, values, unitLabel) {
    if (!el || typeof Highcharts === 'undefined') return;
    const erpPalette = ['#39A900', '#002336', '#15803D', '#00324D', '#2d8500', '#62E31D'];
    Highcharts.chart(el, {
        chart: {
            type: 'column',
            backgroundColor: 'transparent',
            height: 205,
            margin: [30, 10, 14, 36],
            style: { fontFamily: 'Poppins, Nunito, sans-serif' },
            options3d: {
                enabled: true,
                alpha: 8,
                beta: 12,
                depth: 38,
                viewDistance: 25
            }
        },
        title: { text: null },
        credits: { enabled: false },
        legend: { enabled: false },
        xAxis: {
            categories: categories,
            labels: { enabled: false },
            lineColor: '#e2e8f0',
            tickLength: 0,
            gridLineColor: 'transparent'
        },
        yAxis: {
            allowDecimals: false,
            title: { text: null },
            labels: {
                style: { color: '#64748b', fontSize: '10px', fontWeight: '600' }
            },
            gridLineColor: 'rgba(0, 19, 30, 0.06)'
        },
        tooltip: {
            outside: true,
            useHTML: true,
            backgroundColor: '#00131E',
            borderColor: '#39A900',
            borderWidth: 1.5,
            borderRadius: 14,
            padding: 10,
            shadow: { color: 'rgba(0, 19, 30, 0.28)', offsetX: 0, offsetY: 6, width: 14 },
            style: { color: '#ffffff', fontSize: '11.5px', fontFamily: 'Poppins, Nunito, sans-serif' },
            headerFormat: '<div style="color:#62E31D; font-weight:800; font-size:11px; margin-bottom:2px; max-width:210px; white-space:normal;">{point.key}</div>',
            pointFormat: `<div style="color:#ffffff; font-weight:600;">${unitLabel}: <b style="color:#ffffff; font-size:12.5px;">{point.y}</b></div>`
        },
        plotOptions: {
            column: {
                depth: 28,
                colorByPoint: true,
                colors: erpPalette,
                borderWidth: 0,
                borderRadius: 6,
                dataLabels: {
                    enabled: true,
                    y: -10,
                    backgroundColor: '#00131E',
                    borderColor: '#39A900',
                    borderWidth: 1,
                    borderRadius: 999,
                    padding: 4,
                    style: {
                        fontSize: '10px',
                        fontWeight: '800',
                        color: '#ffffff',
                        textOutline: 'none'
                    }
                }
            }
        },
        series: [{
            name: unitLabel,
            data: values
        }]
    });
}

function sigeRenderDonutWithLegend(donutEl, legendEl, items, unitSingular, extraBadge) {
    if (!donutEl || typeof Highcharts === 'undefined') return;
    const donutColors = ['#62E31D', '#002336', '#39A900', '#14532D', '#00324D', '#2d8500'];
    const pieData = items.map((item, idx) => ({
        name: String(item.name),
        y: Math.max(0, Number(item.y) || 0),
        pct: item.pct,
        color: item.color || donutColors[idx % donutColors.length]
    }));

    if (legendEl) {
        legendEl.innerHTML = '';
        if (!pieData.length) {
            const empty = document.createElement('div');
            empty.style.cssText = 'font-size:11px; color:#64748b; text-align:center; padding:12px;';
            empty.textContent = 'Sin respuestas registradas todavía';
            legendEl.appendChild(empty);
        } else {
            pieData.forEach(item => {
                const row = document.createElement('div');
                row.style.cssText = 'display:flex; align-items:center; justify-content:space-between; gap:8px; padding:4px 2px;';

                const left = document.createElement('div');
                left.style.cssText = 'display:flex; align-items:center; gap:8px; min-width:0;';

                const dot = document.createElement('span');
                dot.style.cssText = `width:10px; height:10px; border-radius:999px; background:${item.color}; flex-shrink:0;`;

                const label = document.createElement('span');
                label.style.cssText = 'font-size:10.5px; font-weight:700; color:#00131E; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;';
                label.title = item.name;
                label.textContent = item.name;

                const pill = document.createElement('span');
                pill.style.cssText = 'background:#e2e8f0; color:#00131E; font-size:10.5px; font-weight:800; padding:2px 8px; border-radius:999px; flex-shrink:0;';
                pill.textContent = item.pct !== undefined ? `${item.y} (${Number(item.pct).toFixed(1)}%)` : String(item.y);

                left.append(dot, label);
                row.append(left, pill);
                legendEl.appendChild(row);
            });
            if (extraBadge) {
                const extra = document.createElement('div');
                extra.style.cssText = 'margin-top:4px; padding-top:6px; border-top:1px dashed #cbd5e1; display:flex; align-items:center; justify-content:space-between; font-size:10.5px; font-weight:800; color:#166534;';
                extra.innerHTML = `<span>${extraBadge.label}</span><span style="background:#dcfce7; color:#166534; padding:2px 8px; border-radius:999px;">${extraBadge.value}</span>`;
                legendEl.appendChild(extra);
            }
        }
    }

    const total = pieData.reduce((acc, it) => acc + it.y, 0);
    const chartData = total > 0 ? pieData : [{ name: 'Sin respuestas', y: 1, color: '#e2e8f0' }];

    Highcharts.chart(donutEl, {
        chart: {
            type: 'pie',
            backgroundColor: 'transparent',
            height: 225,
            spacing: [4, 4, 4, 4],
            style: { fontFamily: 'Poppins, Nunito, sans-serif' }
        },
        title: { text: null },
        credits: { enabled: false },
        tooltip: {
            outside: true,
            useHTML: true,
            backgroundColor: '#00131E',
            borderColor: '#39A900',
            borderWidth: 1.5,
            borderRadius: 14,
            padding: 10,
            shadow: { color: 'rgba(0, 19, 30, 0.28)', offsetX: 0, offsetY: 6, width: 14 },
            style: { color: '#ffffff', fontSize: '11.5px', fontFamily: 'Poppins, Nunito, sans-serif' },
            headerFormat: '<div style="color:#62E31D; font-weight:800; font-size:10.5px; margin-bottom:2px; max-width:210px; white-space:normal;">{point.key}</div>',
            pointFormat: total > 0
                ? `<div style="color:#ffffff; font-weight:600;"><b style="font-size:12.5px;">{point.y}</b> ${unitSingular} <span style="color:#85df45; font-weight:700;">({point.percentage:.0f}%)</span></div>`
                : '<div style="color:#ffffff; font-weight:600;">Sin respuestas registradas</div>'
        },
        legend: { enabled: false },
        plotOptions: {
            pie: {
                center: ['50%', '50%'],
                size: '92%',
                innerSize: '54%',
                borderWidth: 2,
                borderColor: '#ffffff',
                showInLegend: false,
                dataLabels: {
                    enabled: total > 0,
                    distance: -20,
                    format: '{point.y}',
                    style: {
                        fontSize: '11px',
                        fontWeight: '800',
                        color: '#ffffff',
                        textOutline: '1px rgba(0, 19, 30, 0.55)'
                    }
                }
            }
        },
        series: [{
            name: unitSingular,
            data: chartData
        }]
    });
}

function sigeBuildAllCharts() {
    if (typeof Highcharts === 'undefined') return;

    const barColors = ['#39A900', '#002336', '#15803D', '#00324D', '#2d8500', '#62E31D'];

    sigeRender3dBar(
        document.getElementById('sigeSurveyResumenBarChart'),
        ['Convocados', 'Respondidos', 'Pendientes'],
        [SURVEY_SUMMARY_STATS.convocados, SURVEY_SUMMARY_STATS.respondidos, SURVEY_SUMMARY_STATS.pendientes],
        'Total'
    );

    sigeRenderDonutWithLegend(
        document.getElementById('sigeSurveyResumenDonutChart'),
        document.getElementById('sigeSurveyResumenLegend'),
        [
            { name: 'Respondidos', y: SURVEY_SUMMARY_STATS.respondidos, color: '#39A900' },
            { name: 'Pendientes', y: SURVEY_SUMMARY_STATS.pendientes, color: '#002336' }
        ],
        'egresado(s)',
        { label: 'Tasa de respuesta', value: SURVEY_SUMMARY_STATS.tasa + '%' }
    );

    SURVEY_RESULTS_DATA.forEach((question, index) => {
        if (['texto_corto', 'parrafo'].includes(question.tipo)) return;
        const container = document.getElementById(`grafica-pregunta-${index}`);
        if (!container) return;

        const items = question.respuestas || [];
        const categories = items.map(it => String(it.respuesta));
        const counts = items.map(it => Math.max(0, Number(it.cantidad) || 0));
        const total = counts.reduce((a, b) => a + b, 0);

        const el = (tag, cls, text) => {
            const node = document.createElement(tag);
            if (cls) node.className = cls;
            if (text !== undefined) node.textContent = text;
            return node;
        };

        const grid = el('div', 'sige-charts');
        grid.style.margin = '0';

        // Left: Highcharts 3D Column Panel
        const left = el('section', 'sige-q-panel');
        const leftTitle = el('div', 'sige-q-panel-title');
        leftTitle.innerHTML = '<i class="fa-solid fa-chart-column" style="color:#39A900;"></i><span>Conteo por opción (3D)</span>';
        const barDiv = el('div');
        barDiv.id = `sige-q-bar-${index}`;
        barDiv.style.cssText = 'width:100%; height:205px;';
        const badges = el('div');
        badges.style.cssText = 'display:flex; flex-wrap:wrap; justify-content:center; gap:8px; margin-top:6px; padding-top:8px; border-top:1px solid #f1f5f9;';
        items.forEach((item, i) => {
            const chip = el('div');
            chip.style.cssText = 'display:inline-flex; align-items:center; gap:5px; font-size:10.5px; font-weight:700; color:#00131E;';
            const dot = el('span', '', String(i + 1));
            dot.style.cssText = `width:22px; height:22px; border-radius:999px; background:${barColors[i % barColors.length]}; color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:10px; font-weight:800; box-shadow:0 2px 6px rgba(0,19,30,0.2);`;
            const txt = el('span', '', String(item.respuesta));
            txt.style.cssText = 'max-width:110px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;';
            txt.title = String(item.respuesta);
            chip.append(dot, txt);
            badges.appendChild(chip);
        });
        left.append(leftTitle, barDiv, badges);

        // Right: Highcharts Donut + Center Icon + Legend Card
        const right = el('section', 'sige-q-panel');
        const rightTitle = el('div', 'sige-q-panel-title');
        rightTitle.innerHTML = '<i class="fa-solid fa-chart-pie" style="color:#39A900;"></i><span>Distribución y porcentajes</span>';
        const donutGrid = el('div', 'sige-donut-grid');
        donutGrid.style.padding = '4px 0';
        const donutWrap = el('div', 'sige-donut-wrap');
        const donutDiv = el('div');
        donutDiv.id = `sige-q-donut-${index}`;
        donutDiv.style.cssText = 'width:100%; height:225px;';
        const centerIcon = el('div', 'sige-donut-center');
        centerIcon.innerHTML = '<i class="fa-solid fa-list-check" style="font-size:19px; color:#39A900;"></i>';
        donutWrap.append(donutDiv, centerIcon);

        const legendBox = el('div', 'sige-legend-box');
        donutGrid.append(donutWrap, legendBox);
        right.append(rightTitle, donutGrid);
        if (!total) {
            right.append(el('p', 'sige-zero', 'Sin respuestas registradas todavía'));
        }

        grid.append(left, right);
        container.replaceChildren(grid);

        sigeRender3dBar(barDiv, categories, counts, 'Respuestas');
        sigeRenderDonutWithLegend(
            donutDiv,
            legendBox,
            items.map(it => ({ name: it.respuesta, y: it.cantidad, pct: it.porcentaje })),
            'respuesta(s)'
        );
    });
}

function sigeAnimateResults() {
    const shell = document.querySelector('.survey-shell');
    if (shell && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        shell.classList.remove('sige-enter');
        void shell.offsetWidth;
        shell.classList.add('sige-enter');
    }
    setTimeout(() => {
        sigeBuildAllCharts();
        if (typeof Highcharts !== 'undefined' && Array.isArray(Highcharts.charts)) {
            Highcharts.charts.forEach(c => { if (c) c.reflow(); });
        }
    }, 40);
}
window.addEventListener('message', event => {
    if (event.source === window.parent && event.origin === new URL(document.baseURI).origin && event.data === 'sige-animate-results') sigeAnimateResults();
});

document.addEventListener("DOMContentLoaded", function() {
    sigeBuildAllCharts();
    if (window.parent === window) sigeAnimateResults();

    const params = new URLSearchParams(window.location.search);
    if (params.get('download') === 'pdf') {
        setTimeout(() => generarPDF(), 450);
    }
});

function exportarResultadosExcel() {
    const rows = [['ID Encuesta', 'Título', 'Participantes Totales', 'Pregunta', 'Tipo', 'Respuesta', 'Cantidad', 'Porcentaje (%)']];
    const surveyId = @json($encuesta['id'] ?? 'ENC');
    const surveyTitle = @json($encuesta['full_title'] ?? ($encuesta['title'] ?? 'Encuesta'));
    const totalParticipants = @json($participantes);

    rows.push([surveyId, surveyTitle, totalParticipants, "Resumen general", "Indicador", "Convocados", @json($convocados), ""]);
    rows.push([surveyId, surveyTitle, totalParticipants, "Resumen general", "Indicador", "Respondidos", @json($respondidos), @json($tasa)]);
    rows.push([surveyId, surveyTitle, totalParticipants, "Resumen general", "Indicador", "Pendientes", @json($pendientes), ""]);
    SURVEY_RESULTS_DATA.forEach(question => {
        if (['texto_corto', 'parrafo'].includes(question.tipo)) {
            const textAnswers = Array.isArray(question.respuestas_texto) ? question.respuestas_texto : [];
            if (textAnswers.length === 0) {
                rows.push([surveyId, surveyTitle, totalParticipants, question.texto, question.tipo, 'Sin respuestas', 0, '0.0']);
            } else {
                textAnswers.forEach(ans => {
                    rows.push([surveyId, surveyTitle, totalParticipants, question.texto, question.tipo, ans, 1, '100.0']);
                });
            }
        } else {
            (question.respuestas || []).forEach(item => {
                rows.push([surveyId, surveyTitle, totalParticipants, question.texto, question.tipo, item.respuesta, item.cantidad, Number(item.porcentaje || 0).toFixed(1)]);
            });
        }
    });

    const escapeCsv = value => `"${String(value ?? '').replace(/"/g, '""')}"`;
    const csv = '\uFEFF' + rows.map(row => row.map(escapeCsv).join(';')).join('\r\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `Resultados_${surveyId}.csv`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// FUNCIÓN PARA DESCARGAR EL PDF CON CALIDAD VECTORIAL
function generarPDF() {
    const btn = document.getElementById('btn-descargar-pdf');
    const btnText = document.getElementById('pdf-btn-text');
    const header = document.querySelector('.print-header');
    
    // Cambiar estado visual del botón durante la exportación
    if (btnText) btnText.innerText = 'Generando PDF...';
    if (btn) btn.disabled = true;

    // Mostramos el encabezado institucional solo para el PDF
    if (header) header.classList.remove('hidden');
    document.querySelector('.survey-shell').classList.add('survey-export');

    // Seleccionamos el contenedor que tiene el ID "area-imprimir"
    const elemento = document.getElementById('area-imprimir');
    const surveyId = "{{ $encuesta['id'] ?? 'ENC-025' }}";

    // Configuraciones de altísima calidad para el PDF
    const opciones = {
        margin:       [8, 8, 8, 8], // Margen en milímetros
        filename:     'Reporte_Resultados_' + surveyId + '.pdf',
        image:        { type: 'jpeg', quality: 1.0 }, // Calidad al 100%
        html2canvas:  { scale: 2, useCORS: true, letterRendering: true }, // scale: 2 para que letras y gráficas se vean nítidas
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    // Generar y descargar automáticamente
    html2pdf().set(opciones).from(elemento).save().then(() => {
        if (header) header.classList.add('hidden');
        document.querySelector('.survey-shell').classList.remove('survey-export');
        if (btnText) btnText.innerText = 'Descargar PDF';
        if (btn) btn.disabled = false;
    }).catch(err => {
        console.error('Error generando PDF:', err);
        if (header) header.classList.add('hidden');
        document.querySelector('.survey-shell').classList.remove('survey-export');
        if (btnText) btnText.innerText = 'Descargar PDF';
        if (btn) btn.disabled = false;
        alert('Hubo un inconveniente al generar el PDF. Puedes usar Ctrl+P como alternativa.');
    });
}
</script>

</body>
</html>
