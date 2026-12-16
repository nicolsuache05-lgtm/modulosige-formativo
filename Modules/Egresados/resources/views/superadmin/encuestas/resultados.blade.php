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

    <!-- ApexCharts CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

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
.sige-charts{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin:16px 0}.sige-chart{border:1px solid #e2e8f0;border-radius:18px;padding:0 16px 16px 16px;background:#ffffff;min-width:0;box-shadow:0 8px 24px rgba(0,19,30,0.06);overflow:hidden;border-bottom:4px solid #39A900}.sige-chart h4{margin:0 -16px 14px -16px;padding:12px 18px;font-size:12.5px;font-weight:800;color:#ffffff;background:linear-gradient(135deg,#00131E 0%,#002336 62%,#14532D 100%);border-bottom:3px solid #39A900;text-transform:uppercase;letter-spacing:0.4px}.sige-ring{width:160px;height:160px;border-radius:50%;margin:20px auto;display:grid;place-items:center;box-shadow:0 6px 18px rgba(0,19,30,0.10)}.sige-ring-inner{width:112px;height:112px;background:white;border-radius:50%;display:grid;place-content:center;text-align:center;color:#001a29;box-shadow:inset 0 2px 6px rgba(0,19,30,0.06)}.sige-ring-inner strong{font-size:26px}.sige-ring-inner small{font-size:10px;color:#5a6e7d}.sige-legend{display:grid;gap:6px;font-size:11px;color:#001a29}.sige-legend-row{display:flex;align-items:center;gap:7px}.sige-legend-row span:nth-child(2){flex:1;overflow-wrap:anywhere}.sige-dot{width:10px;height:10px;border-radius:3px;flex:none}.sige-bars{display:grid;gap:12px;margin-top:18px}.sige-track{height:16px;background:#eef2f6;border-radius:5px;overflow:hidden}.sige-fill{height:100%;border-radius:5px}.sige-bar-label{display:flex;justify-content:space-between;gap:8px;font-size:11px;margin-bottom:5px;color:#001a29}.sige-axis{display:flex;justify-content:space-between;font-size:10px;color:#5a6e7d;margin-top:8px}.sige-zero{font-size:11px;color:#5a6e7d;text-align:center;margin-top:10px}@media(max-width:600px){.sige-charts{grid-template-columns:1fr}}

/* Animaciones de entrada del dashboard; se activan al abrir el modal. */
@keyframes sigeKpiIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
@keyframes sigeBarIn { from { transform:scaleY(0); } to { transform:scaleY(1); } }
@keyframes sigeFillIn { from { transform:scaleX(0); } to { transform:scaleX(1); } }
@keyframes sigeValueIn { from { opacity:0; } to { opacity:1; } }
.sige-enter .survey-kpi { animation:sigeKpiIn .45s ease-out both; }
.sige-enter .survey-kpi:nth-child(2) { animation-delay:.07s; }
.sige-enter .survey-kpi:nth-child(3) { animation-delay:.14s; }
.sige-enter .survey-kpi:nth-child(4) { animation-delay:.21s; }
.sige-enter .sige-chart svg rect { transform-box:fill-box; transform-origin:center bottom; animation:sigeBarIn .9s cubic-bezier(.2,.75,.25,1) both; }
.sige-enter .sige-chart svg text { animation:sigeValueIn .35s .65s both; }
.sige-enter .sige-fill { transform-origin:left center; animation:sigeFillIn .9s ease-out both; }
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
              <section class="sige-chart"><h4>Participación de egresados</h4>
              <div class="sige-ring" style="background:{{ ($respondidos + $pendientes) ? 'conic-gradient(#39A900 0% '.$porcion.'%, #001A29 '.$porcion.'% 100%)' : '#e2e8f0' }}"><div class="sige-ring-inner"><strong>{{ $tasa }}%</strong><small>Tasa de respuesta</small></div></div>
              <p style="text-align:center;font-size:12px"><span style="color:#39A900">● Respondidos: {{ $respondidos }}</span> &nbsp; <span style="color:#001A29">● Pendientes: {{ $pendientes }}</span></p></section>
              <section class="sige-chart"><h4>Actividad de la encuesta</h4><svg viewBox="0 0 320 205" width="100%" role="img" aria-label="Convocados {{ $convocados }}, respondidos {{ $respondidos }}, pendientes {{ $pendientes }}">
              @php $maxActividad = max(1,$convocados,$respondidos,$pendientes); @endphp
              @for($i=0;$i<=4;$i++)<line x1="35" x2="310" y1="{{155-$i*32}}" y2="{{155-$i*32}}" stroke="#e2e8f0"/>@endfor
              @foreach([['Convocados',$convocados,'#001A29'],['Respondidos',$respondidos,'#39A900'],['Pendientes',$pendientes,'#079669']] as $actividad)
              @php $altura=128*$actividad[1]/$maxActividad; $x=65+$loop->index*90; @endphp
              <rect x="{{ $x }}" y="{{155-$altura}}" width="40" height="{{ $altura }}" rx="5" fill="{{ $actividad[2] }}"/><text x="{{ $x+20 }}" y="{{148-$altura}}" text-anchor="middle" font-size="13" font-weight="bold" fill="{{ $actividad[2] }}">{{ $actividad[1] }}</text><text x="{{ $x+20 }}" y="177" text-anchor="middle" font-size="10" fill="#475569">{{ $actividad[0] }}</text>
              @endforeach</svg></section>
          </div>
          <div class="grid grid-cols-1 lg:grid-cols-1 gap-6 items-start">
              @forelse($preguntasResultados as $index => $pregunta)
                  <article class="survey-question bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                      <h3 class="text-base font-bold text-gray-800 mb-2"><span class="survey-number">{{ $loop->iteration }}</span> {{ $pregunta['texto'] }}</h3>
                      <p class="text-[11px] text-gray-400 mb-4">
                          {{ $pregunta['participantes'] }} participantes respondieron · {{ $pregunta['tipo'] }}
                      </p>

                      @if(in_array($pregunta['tipo'], ['texto_corto', 'parrafo'], true))
                          @if(count($pregunta['respuestas_texto']))
                              <ul class="space-y-2">
                                  @foreach($pregunta['respuestas_texto'] as $respuesta)
                                      <li class="rounded-lg bg-gray-50 px-3 py-2 text-sm text-gray-700">{{ $respuesta }}</li>
                                  @endforeach
                              </ul>
                          @else
                              <p class="text-sm text-gray-400">Aún no hay respuestas para esta pregunta.</p>
                          @endif
                      @else
                          <div id="grafica-pregunta-{{ $index }}" class="w-full"></div>
                          <div class="overflow-x-auto mt-3">
                              <table class="w-full text-left text-xs">
                                  <thead><tr class="border-b text-gray-500"><th class="py-2">Respuesta</th><th class="py-2">Cantidad</th><th class="py-2">Porcentaje</th></tr></thead>
                                  <tbody>
                                      @foreach($pregunta['respuestas'] as $respuesta)
                                          <tr class="border-b border-gray-100">
                                              <td class="py-2">{{ $respuesta['respuesta'] }}</td>
                                              <td class="py-2">{{ $respuesta['cantidad'] }}</td>
                                              <td class="py-2">{{ number_format($respuesta['porcentaje'], 1) }}%</td>
                                          </tr>
                                      @endforeach
                                  </tbody>
                              </table>
                          </div>
                      @endif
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

<!-- LIBRERÍA APEXCHARTS Y CONFIGURACIÓN -->
<script>
if (document.body.classList.contains('survey-embedded') && window.parent !== window) {
 document.querySelectorAll('.survey-close,.survey-back').forEach(link => link.addEventListener('click', event => { event.preventDefault(); window.parent.postMessage('sige-close-survey',new URL(document.baseURI).origin); }));
 document.addEventListener('keydown', event => { if(event.key==='Escape') window.parent.postMessage('sige-close-survey',new URL(document.baseURI).origin); });
}

// Start only after the parent dialog is visible, not while its iframe is loading.
let sigeAnimationFrame = 0;
function sigeAnimateResults() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const shell = document.querySelector('.survey-shell');
    if (!shell) return;
    cancelAnimationFrame(sigeAnimationFrame);
    shell.classList.remove('sige-enter');
    void shell.offsetWidth;
    shell.classList.add('sige-enter');
    const rings = [...shell.querySelectorAll('.sige-ring')].map(ring => {
        if (!ring.dataset.sigeFinalBackground) ring.dataset.sigeFinalBackground = ring.style.background;
        return {ring, background:ring.dataset.sigeFinalBackground};
    }).filter(item => item.background.includes('conic-gradient'));
    const start = performance.now();
    function draw(now) {
        const t = Math.min(1, (now-start)/950);
        const progress = 1-Math.pow(1-t,3);
        rings.forEach(({ring,background}) => {
            // Scale every angular stop, then fill the remaining sweep with a neutral track.
            ring.style.background = t === 1 ? background : background.replace(/([\d.]+)%/g, (_,n) => (Number(n)*progress)+'%').replace(/\)$/, ', #e2e8f0 '+(progress*100)+'% 100%)');
        });
        if (t < 1) sigeAnimationFrame = requestAnimationFrame(draw);
    }
    draw(start);
}
window.addEventListener('message', event => {
    if (event.source === window.parent && event.origin === new URL(document.baseURI).origin && event.data === 'sige-animate-results') sigeAnimateResults();
});
if (window.parent === window) window.addEventListener('load', sigeAnimateResults);

const SURVEY_RESULTS_DATA = @json($preguntasResultados);

document.addEventListener("DOMContentLoaded", function() {
    SURVEY_RESULTS_DATA.forEach((question, index) => {
        if (['texto_corto', 'parrafo'].includes(question.tipo)) return;
        const container = document.getElementById(`grafica-pregunta-${index}`);
        if (!container) return;

        const items = question.respuestas || [];
        const colors = ['#39A900','#001A29','#079669','#D9A441','#00324D','#62E31D'];
        const counts = items.map(item => Math.max(0, Number(item.cantidad) || 0));
        const total = counts.reduce((a,b)=>a+b,0);
        const el = (tag, cls, text) => { const node=document.createElement(tag); if(cls) node.className=cls; if(text!==undefined) node.textContent=text; return node; };
        const grid=el('div','sige-charts');
        const left=el('section','sige-chart'); left.append(el('h4','','Distribución de respuestas'));
        const ring=el('div','sige-ring'); let pos=0;
        const stops=counts.map((n,i)=>{const start=pos; pos+=total?n/total*100:0; return `${colors[i%colors.length]} ${start}% ${pos}%`;});
        ring.style.background=total ? `conic-gradient(${stops.join(',')})` : '#e2e8f0';
        const inner=el('div','sige-ring-inner'); inner.append(el('strong','',String(total)),el('small','','Respuestas')); ring.append(inner); left.append(ring);
        const legend=el('div','sige-legend');
        const right=el('section','sige-chart'); right.append(el('h4','','Porcentaje por opción'));
        const bars=el('div','sige-bars');
        items.forEach((item,i)=>{const color=colors[i%colors.length]; const pct=Math.max(0,Math.min(100,Number(item.porcentaje)||0)); const row=el('div','sige-legend-row'); const dot=el('span','sige-dot'); dot.style.background=color; row.append(dot,el('span','',String(item.respuesta)),el('strong','',String(counts[i]))); legend.append(row); const bar=el('div'); const label=el('div','sige-bar-label'); label.append(el('span','',String(item.respuesta)),el('strong','',pct.toFixed(1)+'%')); const track=el('div','sige-track'); const fill=el('div','sige-fill'); fill.style.width=pct+'%'; fill.style.background=color; track.append(fill); bar.append(label,track); bars.append(bar);});
        left.append(legend); right.append(bars); const axis=el('div','sige-axis'); ['0%','25%','50%','75%','100%'].forEach(v=>axis.append(el('span','',v))); right.append(axis);
        if(!total) left.append(el('p','sige-zero','Sin respuestas registradas todavía'));
        grid.append(left,right); container.replaceChildren(grid);
    });

    const params = new URLSearchParams(window.location.search);
    if (params.get('download') === 'pdf') {
        setTimeout(() => generarPDF(), 350);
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
