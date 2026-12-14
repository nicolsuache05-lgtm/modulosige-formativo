<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="view-transition" content="same-origin">
    <title>SIGE · Gestión de Instructores — CEFA La Angostura</title>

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

    <style>
      :root {
     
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

      .topbar-left {
        display: flex;
        align-items: center;
        gap: 14px;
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

      .topbar-right {
        display: flex;
        align-items: center;
        gap: 18px;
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
        transition: background 0.2s ease;
      }
      .user-chip:hover {
        background: rgba(255, 255, 255, 0.14);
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

      /* ---------------- CONTENT ---------------- */
      .content {
        padding: 32px 36px 48px;
        flex: 1;
      }

      .page-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 14px;
      }
      .page-title {
        font-family: 'Poppins', 'Nunito', sans-serif;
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
        font-size: 14px;
        color: var(--ink-soft);
        margin: 0;
      }

      .btn-primary-green {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #39A900 0%, #2e8b00 100%);
        color: #ffffff;
        border: none;
        padding: 10px 20px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(57, 169, 0, 0.28);
        cursor: pointer;
      }
      .btn-primary-green:hover {
        background: linear-gradient(135deg, #2e8b00 0%, #246f00 100%);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(57, 169, 0, 0.38);
      }

      /* ---------------- 5 MÉTRICAS SUPERIORES (SENA ERP) ---------------- */
      .metrics-5-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        margin-bottom: 28px;
      }
      .metric-mini-card {
        background: var(--card);
        border-radius: 16px;
        padding: 18px 20px;
        border: 1px solid var(--line);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 1px 3px rgba(0, 19, 30, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
      }
      .metric-mini-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 19, 30, 0.07);
        border-color: rgba(57, 169, 0, 0.4);
      }
      .metric-mini-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
      }
      .metric-mini-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--ink-soft);
      }
      .metric-mini-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: var(--green-soft);
        color: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13.5px;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(57, 169, 0, 0.12);
      }
      .metric-mini-num {
        font-family: 'Poppins', 'Nunito', sans-serif;
        font-size: 26px;
        font-weight: 700;
        color: var(--forest-deep);
        line-height: 1.1;
        margin: 2px 0 8px;
      }
      .metric-mini-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        width: fit-content;
        background: var(--green-soft);
        color: var(--green-badge-text);
        border: 1px solid var(--green-soft-border);
      }

      /* ---------------- MAIN 2-COLUMN + 1-COLUMN GRID ---------------- */
      .main-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        align-items: start;
      }

      .table-card {
        background: var(--card);
        border-radius: 16px;
        border: 1px solid var(--line);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.02);
        overflow: hidden;
      }

      .table-toolbar {
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #FAFCF9;
      }

      .search-box {
        position: relative;
        flex: 1;
        min-width: 240px;
      }
      .search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--ink-soft);
        font-size: 13px;
      }
      .search-box input {
        width: 100%;
        padding: 9px 14px 9px 36px;
        border: 1px solid var(--line);
        border-radius: 10px;
        font-size: 13px;
        background: #ffffff;
        color: var(--ink);
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        font-family: inherit;
      }
      .search-box input:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(57, 169, 0, 0.12);
      }

      .btn-filter {
        padding: 9px 20px;
        background: linear-gradient(135deg, #39A900 0%, #2e8b00 100%);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(57, 169, 0, 0.2);
        display: inline-flex;
        align-items: center;
        gap: 6px;
      }
      .btn-filter:hover {
        background: linear-gradient(135deg, #2e8b00 0%, #246f00 100%);
        box-shadow: 0 4px 14px rgba(57, 169, 0, 0.3);
      }

      .btn-clean-filter {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 15px;
        background: #f1f5f9;
        color: #475569 !important;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
      }
      .btn-clean-filter:hover {
        background: #e2e8f0;
        color: #0f172a !important;
        border-color: #94a3b8;
      }

      /* Instructores Table */
      .instructores-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
      }
      .instructores-table th {
        background: #FAFCF9;
        color: var(--ink-soft);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 14px 18px;
        border-bottom: 1px solid var(--line);
      }
      .instructores-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--line);
        vertical-align: middle;
      }
      .instructores-table tr.instructor-row {
        cursor: pointer;
        transition: background-color 0.15s ease;
      }
      .instructores-table tr.instructor-row:hover {
        background-color: #F4FAF5;
      }
      .instructores-table tr.instructor-row.selected-row {
        background-color: #EAF7EE;
        box-shadow: inset 4px 0 0 var(--green);
      }

      .avatar-cell {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .avatar-bubble {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--green-soft);
        color: var(--forest);
        font-weight: 700;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid rgba(57, 169, 0, 0.25);
        flex-shrink: 0;
      }
      .name-main {
        font-weight: 700;
        color: var(--ink);
        line-height: 1.25;
      }
      .name-email {
        font-size: 11.5px;
        color: var(--ink-soft);
        margin-top: 2px;
      }

      .badge-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.3px;
      }
      .badge-pill.status-green { background: #EAF7EE; color: #1E7E34; border: 1px solid rgba(40,167,69,0.25); }
      .badge-pill.status-blue { background: #EEF4FF; color: #1D4ED8; border: 1px solid rgba(29,78,216,0.25); }

      .btn-circle-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: var(--ink-soft);
        border: 1px solid var(--line);
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
        font-size: 12px;
      }
      .btn-circle-action:hover {
        background: var(--green-soft);
        color: var(--forest);
        border-color: var(--green);
      }

      /* ---------------- RIGHT STICKY DETAIL PANEL ---------------- */
      .detail-card {
        background: var(--card);
        border-radius: 16px;
        border: 1px solid var(--line);
        padding: 22px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.02);
        position: sticky;
        top: 80px;
        display: flex;
        flex-direction: column;
        gap: 16px;
      }

      .detail-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--line);
      }
      .detail-head-title {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--ink-soft);
        display: flex;
        align-items: center;
        gap: 6px;
      }
      .pulse-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--green);
      }

      .detail-user-hero {
        display: flex;
        align-items: center;
        gap: 14px;
      }
      .detail-avatar-large {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #00131E 0%, #001A29 60%, #39A900 100%);
        border: 2px solid rgba(98, 227, 29, 0.7);
        color: #ffffff;
        font-family: 'Poppins', 'Nunito', sans-serif;
        font-weight: 800;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 14px rgba(0, 19, 30, 0.2);
      }
      .detail-user-name {
        font-family: 'Poppins', 'Nunito', sans-serif;
        font-weight: 700;
        font-size: 16px;
        color: var(--forest-deep);
        line-height: 1.25;
      }
      .detail-user-doc {
        font-size: 12px;
        color: var(--ink-soft);
        margin-top: 2px;
      }
      .detail-user-email {
        font-size: 12px;
        color: var(--green-dark);
        font-weight: 600;
        word-break: break-all;
      }

      .info-box {
        background: #F9FBF9;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 14px;
      }
      .info-box-label {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--ink-soft);
        margin-bottom: 8px;
        display: block;
      }
      .info-row {
        display: flex;
        justify-content: space-between;
        font-size: 12.5px;
        margin-bottom: 6px;
      }
      .info-row:last-child {
        margin-bottom: 0;
      }
      .info-key {
        color: var(--ink-soft);
        font-weight: 500;
      }
      .info-val {
        color: var(--ink);
        font-weight: 700;
        text-align: right;
      }

      .competencias-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 6px;
      }
      .comp-tag {
        font-size: 11px;
        font-weight: 700;
        background: #EAF7EE;
        border: 1px solid #BBF7D0;
        color: #166534;
        padding: 4px 10px;
        border-radius: 8px;
      }

      .btn-cta-detail {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #00131E 0%, #001A29 100%);
        border: 1.5px solid rgba(57, 169, 0, 0.35);
        color: #ffffff;
        padding: 12px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(0, 19, 30, 0.15);
        text-align: center;
      }
      .btn-cta-detail:hover {
        background: linear-gradient(135deg, #39A900 0%, #2e8b00 100%);
        border-color: #39A900;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(57, 169, 0, 0.3);
      }

      .btn-secondary-action {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #EAF7EE;
        color: #166534;
        border: 1.5px solid #BBF7D0;
        padding: 11px 18px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
      }
      .btn-secondary-action:hover {
        background: #dcfce7;
        border-color: #39A900;
        transform: translateY(-1px);
      }

      .pagination-wrap {
        padding: 14px 20px;
        border-top: 1px solid var(--line);
        background: #ffffff;
        display: block;
        width: 100%;
        box-sizing: border-box;
      }

      @media (max-width: 768px) {
        .app { grid-template-columns: 1fr; }
        .sidebar { display: none; }
        .metrics-5-grid { grid-template-columns: repeat(2, 1fr); }
        .main-grid { grid-template-columns: 1fr; }
      }
      @media (max-width: 640px) {
        .metrics-5-grid { grid-template-columns: 1fr; }
        .content { padding: 24px 18px 36px; }
        .topbar { padding: 0 18px; }
      }
    </style>
</head>
<body x-data="{ 
    openModalNuevoInstructor: false, 
    openModalPerfilInstructor: false, 
    openModalAsignarFicha: false, 
    openModalEditarInstructor: false,
    fichaSearch: '',
    fichaId: '',
    fichaDropdownOpen: false,
    tipoSeguimientoSearch: '',
    tipoSeguimientoValue: '',
    tipoSeguimientoDropdownOpen: false,
    tiposSeguimientoLista: [
        { value: 'seguimiento_integral', label: 'Seguimiento Integral al Egresado' },
        { value: 'contacto_permanente', label: 'Contacto y Comunicación Permanente con el Egresado' },
        { value: 'actualizacion_datos', label: 'Actualización y Verificación de Datos del Egresado' },
        { value: 'encuestas_caracterizacion', label: 'Encuestas y Caracterización del Egresado' },
        { value: 'red_encuentros', label: 'Red de Egresados y Encuentros Institucionales' },
        { value: 'acompanamiento_academico', label: 'Acompañamiento y Formación Continua del Egresado' }
    ],
    fichasLista: {{ json_encode(($availableCourses ?? collect())->map(function ($course) {
        return [
            'id' => (string) $course->id,
            'code' => (string) ($course->code ?? ''),
            'program' => (string) ($course->program?->name ?? 'Programa SENA'),
            'label' => trim(($course->code ?? '') . ' - ' . ($course->program?->name ?? 'Programa SENA')),
        ];
    })->values()) }},
    openSuccessModal: {{ session('success') ? 'true' : 'false' }},
    openErrorModal: {{ session('error') ? 'true' : 'false' }}
}" @open-modal-editar-instructor.window="openModalEditarInstructor = true">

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
      <a href="{{ route('egresados.instructores') }}" class="active">
        <i class="fa-solid fa-chalkboard-user"></i>
        <span>Instructores</span>
      </a>
      <a href="{{ route('egresados.superadmin.encuestas.index') }}">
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
    <div class="content">

      <!-- Header de la Página -->
      <div class="page-head">
        <div>
          <h1 class="page-title">Gestión de <span>Instructores</span></h1>
          <p class="page-desc">Consulta, seguimiento y actualización de información de instructores del CEFA.</p>
        </div>

        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
          <!-- Botón Sincronizar con SICEFA -->
          <form autocomplete="off" action="{{ route('egresados.superadmin.sincronizar_instructores') }}" method="POST" style="margin:0;" onsubmit="const btn = this.querySelector('button'); btn.disabled = true; btn.style.opacity = '0.75'; this.querySelector('.sync-icon').classList.add('fa-spin'); this.querySelector('.sync-text').innerText = 'Sincronizando con SICEFA...';">
            @csrf
            <button type="submit" 
                    title="Sincronizar instructores institucionales con SICEFA / SICA" 
                    style="display:inline-flex; align-items:center; justify-content:center; padding:9px 16px; background:#ffffff; color:#00131E; font-size:12px; font-weight:700; border-radius:12px; border:1px solid #cbd5e1; cursor:pointer; transition:all 0.2s ease; box-shadow:0 2px 4px rgba(0,0,0,0.04);">
              <i class="fa-solid fa-arrows-rotate sync-icon" style="color:#39A900; margin-right:8px; font-size:12px;"></i>
              <span class="sync-text">Sincronizar con SICEFA</span>
            </button>
          </form>

          <button type="button" @click="openModalNuevoInstructor = true" class="btn-primary-green" style="border:none; cursor:pointer;">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Nuevo Instructor</span>
          </button>
        </div>
      </div>

      <!-- ============================================== -->
      <!-- 5 MÉTRICAS SUPERIORES (SENA ERP) -->
      <!-- ============================================== -->
      <div class="metrics-5-grid">
        
        <div class="metric-mini-card">
          <div class="metric-mini-top">
            <span class="metric-mini-label">Total Instructores</span>
            <div class="metric-mini-icon">
              <i class="fa-solid fa-chalkboard-user"></i>
            </div>
          </div>
          <div class="metric-mini-num">{{ number_format($totalInstructores) }}</div>
          <div class="metric-mini-pill">
            <span class="w-1.5 h-1.5 rounded-full bg-[#39A900] mr-0.5 animate-pulse"></span>
            <span>Registrados</span>
          </div>
        </div>

        <div class="metric-mini-card">
          <div class="metric-mini-top">
            <span class="metric-mini-label">Activos</span>
            <div class="metric-mini-icon">
              <i class="fa-solid fa-user-check"></i>
            </div>
          </div>
          <div class="metric-mini-num">{{ number_format($activos) }}</div>
          <div class="metric-mini-pill">
            <span class="w-1.5 h-1.5 rounded-full bg-[#39A900] mr-0.5"></span>
            <span>En servicio</span>
          </div>
        </div>

        <div class="metric-mini-card">
          <div class="metric-mini-top">
            <span class="metric-mini-label">Programas</span>
            <div class="metric-mini-icon">
              <i class="fa-solid fa-graduation-cap"></i>
            </div>
          </div>
          <div class="metric-mini-num">{{ number_format($programas) }}</div>
          <div class="metric-mini-pill">
            <i class="fa-solid fa-book-bookmark text-[9px] text-[#39A900]"></i>
            <span>Asignados</span>
          </div>
        </div>

        <div class="metric-mini-card">
          <div class="metric-mini-top">
            <span class="metric-mini-label">Fichas Activas</span>
            <div class="metric-mini-icon">
              <i class="fa-solid fa-layer-group"></i>
            </div>
          </div>
          <div class="metric-mini-num">{{ number_format($fichasActivas) }}</div>
          <div class="metric-mini-pill">
            <i class="fa-solid fa-users text-[9px] text-[#39A900]"></i>
            <span>En desarrollo</span>
          </div>
        </div>

        <div class="metric-mini-card">
          <div class="metric-mini-top">
            <span class="metric-mini-label">Evaluaciones</span>
            <div class="metric-mini-icon">
              <i class="fa-solid fa-clipboard-check"></i>
            </div>
          </div>
          <div class="metric-mini-num">{{ number_format($evaluaciones) }}</div>
          <div class="metric-mini-pill">
            <i class="fa-solid fa-clock text-[9px] text-[#39A900]"></i>
            <span>Pendientes</span>
          </div>
        </div>

      </div>

      <!-- ============================================== -->
      <!-- GRILLA PRINCIPAL: TABLA (2/3) + PANEL DE DETALLE (1/3) -->
      <!-- ============================================== -->
      <div class="main-grid">
        
        <!-- Columna Izquierda: Tabla -->
        <div class="table-card">
          
          <!-- Toolbar -->
          <form autocomplete="off" action="{{ route('egresados.instructores') }}" method="GET" class="table-toolbar">
            <div class="search-box">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar instructor por documento o nombre..." autocomplete="off">
            </div>

            <button type="submit" class="btn-filter" title="Filtrar instructores">
              <i class="fa-solid fa-filter"></i>
              <span>Filtrar</span>
            </button>

            <a href="{{ route('egresados.instructores') }}" class="btn-clean-filter" title="Limpiar y restablecer filtros">
              <i class="fa-solid fa-rotate-left"></i>
              <span>Limpiar</span>
            </a>
          </form>

          <!-- Tabla de Instructores -->
          <div style="overflow-x: auto;">
            <table class="instructores-table">
              <thead>
                <tr>
                  <th>Documento</th>
                  <th>Instructor(a)</th>
                  <th>Programa / Rol</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                @forelse($instructores as $index => $inst)
                  @php
                    $person = $inst->person;
                    $fullName = $person ? ($person->first_name . ' ' . $person->first_last_name . ' ' . ($person->second_last_name ?? '')) : ($inst->name ?? $inst->nickname ?? 'Instructor #' . $inst->id);
                    
                    // Iniciales
                    $words = explode(' ', trim($fullName));
                    $initials = '';
                    foreach(array_slice($words, 0, 2) as $w) {
                        if (!empty($w)) $initials .= mb_strtoupper(mb_substr($w, 0, 1));
                    }

                    // Programa asociado al instructor a través de los cursos del CEFA
                    $instCourse = \Modules\SICA\Entities\Course::with('program')->where('person_id', $person?->id)->first();
                    $instProgramName = $instCourse?->program?->name ?? 'Análisis y Desarrollo de Software (ADSO)';
                    $avatarUrl = \Modules\Egresados\Http\Controllers\EgresadosController::getAvatarUrl($person);

                    // Serializar datos para JavaScript
                    $jsonData = json_encode([
                        'id' => $inst->id,
                        'competencias' => json_decode($competenciasInstructor[$inst->id] ?? '[]', true) ?: [],
                        'name' => $fullName,
                        'initials' => $initials ?: 'IN',
                        'avatar' => $avatarUrl,
                        'document' => $person->document_number ?? '107584578',
                        'document_type' => $person->document_type ?? 'Cédula de ciudadanía',
                        'email' => $inst->email ?? ($person->misena_email ?? 'instructor@sena.edu.co'),
                        'phone' => $person->telephone1 ?? '316 000 0000',
                        'role_slug' => 'egresados.instructor',
                        'program' => $instProgramName,
                        'especialidad' => 'Formación Profesional Integral',
                        'fichas' => 'Fichas activas CEFA',
                        'status' => 'ACTIVO',
                        'status_pill' => 'status-green',
                    ]);
                  @endphp
                  <tr class="instructor-row {{ $index === 0 ? 'selected-row' : '' }}" 
                      id="inst-row-{{ $inst->id }}"
                      data-json="{{ $jsonData }}"
                      onclick="selectInstructor(JSON.parse(this.dataset.json), this.id)">
                    
                    <td style="font-weight:700; color:var(--forest-deep);">
                      {{ $person->document_number ?? '107584578' }}
                    </td>

                    <td>
                      <div class="avatar-cell">
                        <div class="avatar-bubble" style="overflow:hidden;">
                          @if(!empty($avatarUrl))
                            <img src="{{ $avatarUrl }}" alt="{{ $fullName }}" style="width:100%; height:100%; object-fit:cover; border-radius:inherit; display:block;">
                          @else
                            {{ $initials ?: 'IN' }}
                          @endif
                        </div>
                        <div>
                          <div class="name-main">{{ $fullName }}</div>
                          <div class="name-email">{{ $inst->email }}</div>
                        </div>
                      </div>
                    </td>

                    <td>
                      <div style="font-weight:600; color:var(--ink);">{{ $instProgramName }}</div>
                      <div style="font-size:11px; color:var(--ink-soft); font-weight:600;">Instructor de Formación</div>
                    </td>

                    <td>
                      <span class="badge-pill status-green">ACTIVO</span>
                    </td>

                  </tr>
                @empty
                  <tr>
                    <td colspan="4" style="text-align:center; padding:40px 20px; color:var(--ink-soft);">
                      <i class="fa-solid fa-chalkboard-user" style="font-size:32px; color:#cbd5e1; margin-bottom:10px; display:block;"></i>
                      <div style="font-weight:700; font-size:15px; color:var(--ink);">No se encontraron instructores</div>
                      <p style="font-size:12px; margin-top:4px;">Prueba cambiando los términos de búsqueda.</p>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Paginación -->
          @if($instructores->hasPages())
            <div class="pagination-wrap">
              {{ $instructores->withQueryString()->links('egresados::partials.pagination') }}
            </div>
          @endif

        </div>

        <!-- Columna Derecha: Panel de Detalle Rápido (Sticky) -->
        @php
          $firstInst = $instructores->first();
          $firstPerson = $firstInst?->person;
          $firstFullName = $firstPerson ? ($firstPerson->first_name . ' ' . $firstPerson->first_last_name . ' ' . ($firstPerson->second_last_name ?? '')) : ($firstInst?->name ?? 'Martha Montealegre');
          $firstDoc = $firstPerson->document_number ?? '12210254';
          $firstEmail = $firstInst?->email ?? ($firstPerson?->misena_email ?? 'martha@gmail.com');
          $firstInitials = '';
          foreach(array_slice(explode(' ', trim($firstFullName)), 0, 2) as $w) {
              if (!empty($w)) $firstInitials .= mb_strtoupper(mb_substr($w, 0, 1));
          }
          $firstCourse = \Modules\SICA\Entities\Course::with('program')->where('person_id', $firstPerson?->id)->first();
          $firstProgram = $firstCourse?->program?->name ?? 'Gestión de Empresas Agropecuarias';
          $firstAvatarUrl = \Modules\Egresados\Http\Controllers\EgresadosController::getAvatarUrl($firstPerson);
        @endphp
        <div class="detail-card">
          
          <div class="detail-head">
            <span class="detail-head-title">
              <span class="pulse-dot"></span>
              Detalle del Instructor
            </span>
            <span id="detailStatusPill" class="badge-pill status-green">ACTIVO</span>
          </div>

          <!-- Hero del Instructor -->
          <div class="detail-user-hero">
            <div id="detailAvatarLarge" class="detail-avatar-large" style="overflow:hidden;">
              @if(!empty($firstAvatarUrl))
                <img src="{{ $firstAvatarUrl }}" alt="{{ $firstFullName ?? 'Instructor' }}" style="width:100%; height:100%; object-fit:cover; border-radius:inherit; display:block;">
              @else
                {{ $firstInitials ?: 'MM' }}
              @endif
            </div>
            <div style="overflow:hidden;">
              <div id="detailName" class="detail-user-name">{{ $firstFullName }}</div>
              <div id="detailDoc" class="detail-user-doc">Doc: {{ $firstDoc }}</div>
              <div id="detailEmail" class="detail-user-email">{{ $firstEmail }}</div>
            </div>
          </div>

          <!-- Bloque Académico -->
          <div class="info-box">
            <span class="info-box-label">Información Académica</span>
            <div class="info-row">
              <span class="info-key">Programa Asignado:</span>
              <span id="detailProgram" class="info-val">{{ $firstProgram }}</span>
            </div>
            <div class="info-row">
              <span class="info-key">Especialidad:</span>
              <span id="detailEspecialidad" class="info-val">Instructor de Formación</span>
            </div>
            <div class="info-row">
              <span class="info-key">Fichas Asignadas:</span>
              <span id="detailFichas" class="info-val">Fichas Activas</span>
            </div>
          </div>

          <!-- Bloque Competencias -->
          <div class="info-box">
            <span class="info-box-label">Competencias</span>
            <div class="competencias-tags" id="detailCompetencias"></div>
          </div>

          <!-- Botones de Acción -->
          <button type="button" @click="openModalPerfilInstructor = true" class="btn-cta-detail" style="border:none; cursor:pointer; width:100%; text-align:center;">
            <span>Ver Perfil Completo</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
          </button>

          <button type="button" onclick="editarInstructorSeleccionado()" class="btn-cta-detail" style="border:none; cursor:pointer; width:100%; text-align:center; background:#39A900;" @if(!$firstInst) disabled @endif>
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Editar Datos del Instructor</span>
          </button>

          <button type="button" @click="tipoSeguimientoSearch = ''; tipoSeguimientoValue = ''; tipoSeguimientoDropdownOpen = false; openModalAsignarFicha = true" class="btn-secondary-action" style="border:none; cursor:pointer; width:100%;">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Asignar Seguimiento a Fichas</span>
          </button>

        </div>

      </div>

    </div>
  </div>

</div>

<script>
    // Función interactiva para actualizar el panel lateral reactivo
    let instructorSeleccionadoParaEditar = null;
    function editarInstructorSeleccionado() {
        if (!instructorSeleccionadoParaEditar) {
            const row = document.querySelector('.instructor-row.selected-row') || document.querySelector('.instructor-row');
            if (row) instructorSeleccionadoParaEditar = JSON.parse(row.dataset.json);
        }
        if (instructorSeleccionadoParaEditar && instructorSeleccionadoParaEditar.id) {
            openEditarInstructorModal(instructorSeleccionadoParaEditar);
        }
    }
    function selectInstructor(data, rowId) {
        if (!data) return;
        instructorSeleccionadoParaEditar = data;
        for (const id of ['detailCompetencias','modalCompetencias']) {
            const el = document.getElementById(id); if (!el) continue;
            el.replaceChildren();
            const items = data.competencias || [];
            if (!items.length) { el.textContent = 'Sin competencias registradas'; continue; }
            items.forEach(value => { const tag = document.createElement('span'); tag.className = 'comp-tag'; tag.textContent = value; el.appendChild(tag); });
        }

        // Actualizar fila activa
        document.querySelectorAll('.instructor-row').forEach(row => {
            row.classList.remove('selected-row');
        });
        const activeRow = document.getElementById(rowId);
        if (activeRow) activeRow.classList.add('selected-row');

        // Actualizar datos del panel derecho
        if (window.renderSigeAvatar) {
          window.renderSigeAvatar(document.getElementById('detailAvatarLarge'), data.avatar, data.initials || 'IN', data.name);
        } else {
          document.getElementById('detailAvatarLarge').innerText = data.initials || 'IN';
        }
        document.getElementById('detailName').innerText = data.name || 'Sin nombre';
        document.getElementById('detailDoc').innerText = 'Doc: ' + (data.document || 'N/A');
        document.getElementById('detailEmail').innerText = data.email || 'Sin correo';
        
        document.getElementById('detailProgram').innerText = data.program || 'ADSO';
        document.getElementById('detailEspecialidad').innerText = data.especialidad || 'Desarrollo de Software';
        document.getElementById('detailFichas').innerText = data.fichas || 'Asignadas';
        
        const pill = document.getElementById('detailStatusPill');
        if (pill) {
            pill.innerText = data.status || 'ACTIVO';
            pill.className = 'badge-pill ' + (data.status_pill || 'status-green');
        }

        // Sincronizar datos en Modal de Perfil de Instructor
        const mpName = document.getElementById('modalInstName');
        if (mpName) mpName.innerText = data.name || 'Instructor';
        const mpDoc = document.getElementById('modalInstDoc');
        if (mpDoc) mpDoc.innerText = data.document || 'N/A';
        const mpEmail = document.getElementById('modalInstEmail');
        if (mpEmail) mpEmail.innerText = data.email || 'N/A';
        const mpInit = document.getElementById('modalInstInitials');
        if (mpInit) {
          if (window.renderSigeAvatar) {
            window.renderSigeAvatar(mpInit, data.avatar, data.initials || 'IN', data.name);
          } else {
            mpInit.innerText = data.initials || 'IN';
          }
        }
        const mpProg = document.getElementById('modalInstProgram');
        if (mpProg) mpProg.innerText = data.program || 'ADSO';

        // Sincronizar datos en Modal de Asignar Ficha
        const asgId = document.getElementById('assignInstructorId');
        if (asgId && data.id) asgId.value = data.id;
        const asgName = document.getElementById('assignInstructorNameLabel');
        if (asgName) asgName.innerText = data.name || 'Instructor';
    }

    // Función interactiva para abrir el modal de edición de instructor
    function openEditarInstructorModal(data) {
        if (!data) return;
        const form = document.getElementById('form-editar-instructor');
        if (form && data.id) {
            form.action = '/egresados/superadmin/instructores/' + data.id;
        }
        document.getElementById('edit_inst_competencias').value = (data.competencias || []).join('\n');
        const nameLabel = document.getElementById('edit_inst_name_label');
        if (nameLabel) nameLabel.innerText = data.name || 'Docente';

        const docInput = document.getElementById('edit_inst_doc');
        if (docInput) docInput.value = data.document || '';

        const nameInput = document.getElementById('edit_inst_nombre');
        if (nameInput) nameInput.value = data.name || '';

        const emailInput = document.getElementById('edit_inst_correo');
        if (emailInput) emailInput.value = data.email || '';

        const phoneInput = document.getElementById('edit_inst_telefono');
        if (phoneInput) phoneInput.value = (data.phone && data.phone !== '316 000 0000') ? data.phone : '';

        const progInput = document.getElementById('edit_inst_programa');
        if (progInput) progInput.value = data.program || '';

        const docTypeSelect = document.getElementById('edit_inst_tipo_doc');
        if (docTypeSelect && data.document_type) {
            const dt = String(data.document_type).toUpperCase();
            if (dt.includes('TARJETA') || dt === 'TI') docTypeSelect.value = 'Tarjeta de identidad';
            else if (dt.includes('EXTRANJER') || dt === 'CE') docTypeSelect.value = 'Cédula de extranjería';
            else if (dt.includes('PROTECCIÓN') || dt.includes('PROTECCION') || dt.includes('PEP') || dt.includes('PPT')) docTypeSelect.value = 'Permiso de Protección Temporal';
            else docTypeSelect.value = 'Cédula de ciudadanía';
        }

        window.dispatchEvent(new CustomEvent('open-modal-editar-instructor'));
    }

    // Inicializar seleccionando el primer instructor disponible sin evento click() sintético
    document.addEventListener('DOMContentLoaded', function() {
        const firstRow = document.querySelector('.instructor-row');
        if (firstRow) {
            const rawJson = firstRow.getAttribute('data-json');
            if (rawJson) {
                try {
                    selectInstructor(JSON.parse(rawJson), firstRow.id);
                } catch(e) {
                    firstRow.classList.add('selected-row');
                }
            } else {
                firstRow.classList.add('selected-row');
            }
        }
    });
</script>

<!-- ============================================== -->
<!-- MODAL 1: PERFIL COMPLETO DEL INSTRUCTOR -->
<!-- ============================================== -->
<div x-show="openModalPerfilInstructor" 
     style="display: none;"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6" x-cloak>
    
    <div @click.away="openModalPerfilInstructor = false" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-gray-100 flex flex-col max-h-[92vh] overflow-hidden">
        
        <div class="flex items-center justify-between border-b-2 border-[#39A900] px-6 sm:px-8 py-5 bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002336] text-white">
            <div class="flex items-center gap-4">
                <div id="modalInstInitials" class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#39A900] to-[#2e8b00] text-white flex items-center justify-center font-bold text-lg shadow-md shadow-black/20">
                    CM
                </div>
                <div>
                    <div class="text-[10px] font-extrabold text-[#62E31D] uppercase tracking-wider">EXPEDIENTE DOCENTE · SIGE</div>
                    <h3 id="modalInstName" class="text-xl font-bold text-white tracking-tight">Carla Moreno</h3>
                    <p class="text-xs text-white/70 mt-0.5">Centro de Formación Agroindustrial La Angostura — CEFA</p>
                </div>
            </div>
            <button @click="openModalPerfilInstructor = false" type="button" class="text-white/70 hover:text-white p-2 rounded-xl hover:bg-white/10 transition cursor-pointer" title="Cerrar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="px-6 sm:px-8 py-6 overflow-y-auto space-y-6">
            <!-- Datos de Contacto -->
            <div>
                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3 pb-1 border-b border-gray-100">Información de Contacto</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-gray-400 font-bold uppercase block">Documento de Identidad</span>
                        <p id="modalInstDoc" class="text-sm font-bold text-gray-800 mt-0.5">107584578</p>
                    </div>
                    <div class="bg-gray-50 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-gray-400 font-bold uppercase block">Correo Institucional</span>
                        <p id="modalInstEmail" class="text-sm font-bold text-gray-800 mt-0.5">CMoreno@gmail.com</p>
                    </div>
                </div>
            </div>

            <!-- Asignación Académica -->
            <div>
                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3 pb-1 border-b border-gray-100">Asignación Académica y Fichas</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-emerald-50/60 border border-emerald-100 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-emerald-700 font-bold uppercase block">Programa Principal</span>
                        <p id="modalInstProgram" class="text-sm font-bold text-emerald-900 mt-0.5">ADSO (Desarrollo de Software)</p>
                    </div>
                    <div class="bg-emerald-50/60 border border-emerald-100 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-emerald-700 font-bold uppercase block">Fichas Activas</span>
                        <p class="text-sm font-bold text-emerald-900 mt-0.5">6 Fichas en seguimiento</p>
                    </div>
                </div>
            </div>

            <!-- Competencias -->
            <div>
                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2.5 pb-1 border-b border-gray-100">Competencias e Instrucción</h4>
                <div class="competencias-tags" id="modalCompetencias"></div>
            </div>
        </div>

        <div class="border-t border-gray-100 px-6 sm:px-8 py-4 flex items-center justify-end bg-gray-50/70">
            <button type="button" @click="openModalPerfilInstructor = false" class="px-6 py-2.5 bg-gradient-to-r from-[#001A29] to-[#39A900] hover:from-[#00131E] hover:to-[#2e8b00] text-white text-xs font-bold rounded-xl shadow-md transition cursor-pointer">
                Cerrar Expediente
            </button>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL 2: ASIGNAR SEGUIMIENTO A EGRESADOS -->
<!-- ============================================== -->
<div x-show="openModalAsignarFicha" 
     style="display: none;"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6" x-cloak>
    
    <div @click.away="openModalAsignarFicha = false" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-gray-100 flex flex-col overflow-hidden">
        
        <!-- Encabezado del Modal con Identidad SENA ERP -->
        <div class="flex items-center justify-between border-b-2 border-[#39A900] px-6 sm:px-8 py-5 bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002336] text-white">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#39A900] to-[#2e8b00] text-white flex items-center justify-center font-bold text-lg shadow-md shadow-black/20 flex-shrink-0">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <div class="text-[10px] font-extrabold text-[#62E31D] uppercase tracking-wider">GESTIÓN DE INSTRUCTORES · SIGE</div>
                    <h3 class="text-lg sm:text-xl font-bold text-white tracking-tight">Asignar Seguimiento a Fichas</h3>
                    <p class="text-xs text-white/70 mt-0.5">Instructor asignado: <strong id="assignInstructorNameLabel" class="text-[#62E31D] font-bold">Carla Moreno</strong></p>
                </div>
            </div>
            <button @click="openModalAsignarFicha = false" type="button" class="text-white/70 hover:text-white p-2 rounded-xl hover:bg-white/10 transition cursor-pointer" title="Cerrar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Cuerpo del Formulario con Estilos ERP -->
        <div class="px-6 sm:px-8 py-6 overflow-y-auto space-y-5">
            <form autocomplete="off" id="form-asignar-ficha"
                  action="{{ route('egresados.superadmin.instructores.seguimientos.store') }}"
                  method="POST"
                  @submit.prevent="
                    const form = $el;
                    const submitButton = document.querySelector('button[form=&quot;form-asignar-ficha&quot;]');
                    if (!fichaId) {
                        fichaDropdownOpen = true;
                        if (typeof window.showErrorAlert === 'function') {
                            window.showErrorAlert('Seleccione una ficha', 'Escriba el código o el nombre del programa y seleccione una ficha de la lista.');
                        }
                        return;
                    }
                    if (!tipoSeguimientoSearch.trim() || !tipoSeguimientoValue) {
                        tipoSeguimientoDropdownOpen = true;
                        if (typeof window.showErrorAlert === 'function') {
                            window.showErrorAlert('Seleccione el tipo de seguimiento', 'Escriba o seleccione un tipo de seguimiento de la lista.');
                        }
                        return;
                    }
                    form.elements.namedItem('tipo_seguimiento').value = tipoSeguimientoValue;
                    if (submitButton) submitButton.disabled = true;
                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: new FormData(form)
                        });
                        const result = await response.json().catch(() => ({}));
                        const validationMessage = Object.values(result.errors || {}).flat()[0];
                        if (!response.ok || !result.success) {
                            throw new Error(validationMessage || result.message || 'No se pudo guardar la asignación.');
                        }

                        const fichaNombre = fichaSearch || 'la ficha seleccionada';
                        const instructor = document.getElementById('assignInstructorNameLabel')?.innerText?.trim() || 'el instructor';
                        openModalAsignarFicha = false;
                        form.reset();
                        fichaSearch = '';
                        fichaId = '';
                        fichaDropdownOpen = false;
                        tipoSeguimientoSearch = '';
                        tipoSeguimientoValue = '';
                        tipoSeguimientoDropdownOpen = false;
                        const observationsCounter = document.getElementById('observacionesSeguimientoCounter');
                        if (observationsCounter) observationsCounter.textContent = '0 / 4000';
                        const payload = {
                            title: '¡Seguimiento asignado!',
                            message: 'Se asignó ' + fichaNombre + ' a ' + instructor + '.',
                            badge: 'El instructor ya puede verlo en Inicio > Seguimientos asignados.'
                        };
                        if (typeof window.showSuccessAlert === 'function') {
                            window.showSuccessAlert(payload.title, payload.message, payload.badge);
                        } else {
                            window.dispatchEvent(new CustomEvent('open-success-modal', { detail: payload }));
                        }
                    } catch (error) {
                        const message = error.message || 'No se pudo guardar la asignación.';
                        if (typeof window.showErrorAlert === 'function') {
                            window.showErrorAlert('No se pudo asignar el seguimiento', message);
                        } else {
                            window.dispatchEvent(new CustomEvent('open-error-modal', { detail: { title: 'No se pudo asignar el seguimiento', message } }));
                        }
                    } finally {
                        if (submitButton) submitButton.disabled = false;
                    }
                  "
                  class="space-y-4">
                @csrf
                <input type="hidden" name="instructor_id" id="assignInstructorId" value="{{ $instructores->first()?->id ?? '' }}">

                <div>
                    <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-layer-group text-[#39A900]"></i>
                        <span>Ficha de Formación (Egresados)</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="hidden" name="course_id" x-model="fichaId">
                    <div class="relative" @click.away="fichaDropdownOpen = false">
                        <div class="relative">
                            <input type="text"
                                   x-model="fichaSearch"
                                   @focus="fichaDropdownOpen = true"
                                   @click="fichaDropdownOpen = true"
                                   @input="fichaId = ''; fichaDropdownOpen = true"
                                   @keydown.escape.stop="fichaDropdownOpen = false"
                                   autocomplete="off"
                                   placeholder="Escriba el número de ficha o el programa..."
                                   class="w-full px-3.5 pr-10 py-2.5 text-sm bg-gray-50/50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-medium text-gray-800 placeholder:text-gray-400 transition"
                                   :class="fichaDropdownOpen ? 'border-[#39A900]' : ''">
                            <button type="button"
                                    @click.prevent="fichaDropdownOpen = !fichaDropdownOpen"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center justify-center text-gray-400 hover:text-[#39A900] transition cursor-pointer"
                                    title="Mostrar fichas disponibles"
                                    aria-label="Mostrar fichas disponibles">
                                <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="fichaDropdownOpen ? 'rotate-180 text-[#39A900]' : ''"></i>
                            </button>
                        </div>

                        <div x-show="fichaDropdownOpen"
                             x-cloak
                             x-transition
                             class="absolute left-0 right-0 mt-1.5 z-50 max-h-52 overflow-y-auto bg-white border border-gray-200 rounded-xl shadow-xl">
                            <div class="sticky top-0 z-10 bg-gray-50 px-3.5 py-2 flex items-center justify-between gap-2 text-xs font-bold text-gray-500 border-b border-gray-100">
                                <span><i class="fa-solid fa-list-check text-[#39A900] mr-1.5"></i> Fichas disponibles</span>
                                <span x-text="fichasLista.filter(ficha => { const query = (fichaSearch || '').trim().toLowerCase(); return !query || fichasLista.some(o => o.id === fichaId && o.label === fichaSearch) || ficha.label.toLowerCase().includes(query) || ficha.code.toLowerCase().includes(query) || ficha.program.toLowerCase().includes(query); }).length + ' opciones'"></span>
                            </div>
                            <template x-for="item in fichasLista.filter(ficha => {
                                const query = (fichaSearch || '').trim().toLowerCase();
                                if (!query || fichasLista.some(o => o.id === fichaId && o.label === fichaSearch)) return true;
                                return ficha.label.toLowerCase().includes(query)
                                    || ficha.code.toLowerCase().includes(query)
                                    || ficha.program.toLowerCase().includes(query);
                            })" :key="item.id">
                                <button type="button"
                                        @click="fichaSearch = item.label; fichaId = item.id; fichaDropdownOpen = false"
                                        class="w-full px-3.5 py-2.5 text-left text-sm text-gray-700 hover:bg-[#39A900]/10 hover:text-[#00131E] border-b border-gray-100 last:border-b-0 transition cursor-pointer"
                                        :class="fichaId === item.id ? 'bg-emerald-50 text-emerald-800 font-bold' : ''">
                                    <span class="flex items-center gap-2">
                                        <i class="fa-solid fa-id-card text-[#39A900] shrink-0"></i>
                                        <span class="flex-1 min-w-0"><span class="font-bold" x-text="item.code"></span><span> — </span><span x-text="item.program"></span></span>
                                        <i x-show="fichaId === item.id" class="fa-solid fa-check text-[#39A900] shrink-0"></i>
                                    </span>
                                </button>
                            </template>
                            <div x-show="fichasLista.filter(ficha => {
                                const query = (fichaSearch || '').trim().toLowerCase();
                                if (!query || fichasLista.some(o => o.id === fichaId && o.label === fichaSearch)) return true;
                                return ficha.label.toLowerCase().includes(query)
                                    || ficha.code.toLowerCase().includes(query)
                                    || ficha.program.toLowerCase().includes(query);
                            }).length === 0"
                                 class="px-3.5 py-4 text-sm text-gray-500 text-center">
                                No se encontraron fichas
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-list-check text-[#39A900]"></i>
                        <span>Tipo de Seguimiento a la Ficha</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="hidden" name="tipo_seguimiento" x-model="tipoSeguimientoValue">
                    <div class="relative" @click.away="tipoSeguimientoDropdownOpen = false">
                        <div class="relative">
                            <input type="text"
                                   x-model="tipoSeguimientoSearch"
                                   @focus="tipoSeguimientoDropdownOpen = true"
                                   @click="tipoSeguimientoDropdownOpen = true"
                                   @input="tipoSeguimientoValue = tiposSeguimientoLista.find(t => t.label.toLowerCase() === $event.target.value.trim().toLowerCase())?.value || $event.target.value.trim(); tipoSeguimientoDropdownOpen = true"
                                   @keydown.escape.stop="tipoSeguimientoDropdownOpen = false"
                                   maxlength="100"
                                   autocomplete="off"
                                   required
                                   placeholder="Escriba el tipo de seguimiento..."
                                   class="w-full px-3.5 pr-10 py-2.5 text-sm bg-gray-50/50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-medium text-gray-800 placeholder:text-gray-400 transition"
                                   :class="tipoSeguimientoDropdownOpen ? 'border-[#39A900]' : ''">
                            <button type="button"
                                    @click.prevent="tipoSeguimientoDropdownOpen = !tipoSeguimientoDropdownOpen"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center justify-center text-gray-400 hover:text-[#39A900] transition cursor-pointer"
                                    title="Mostrar tipos de seguimiento"
                                    aria-label="Mostrar tipos de seguimiento">
                                <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="tipoSeguimientoDropdownOpen ? 'rotate-180 text-[#39A900]' : ''"></i>
                            </button>
                        </div>

                        <div x-show="tipoSeguimientoDropdownOpen"
                             x-cloak
                             x-transition
                             class="absolute left-0 right-0 mt-1.5 z-50 max-h-52 overflow-y-auto bg-white border border-gray-200 rounded-xl shadow-xl">
                            <div class="sticky top-0 z-10 bg-gray-50 px-3.5 py-2 flex items-center justify-between text-xs font-bold text-gray-500 border-b border-gray-100">
                                <span><i class="fa-solid fa-list-check text-[#39A900] mr-1.5"></i> Tipos de seguimiento disponibles</span>
                                <span x-text="tiposSeguimientoLista.filter(t => !tipoSeguimientoSearch.trim() || tiposSeguimientoLista.some(o => o.label === tipoSeguimientoSearch && o.value === tipoSeguimientoValue) || t.label.toLowerCase().includes(tipoSeguimientoSearch.trim().toLowerCase())).length + ' opciones'"></span>
                            </div>
                            <template x-for="item in tiposSeguimientoLista.filter(tipo => {
                                const query = (tipoSeguimientoSearch || '').trim().toLowerCase();
                                return !query || tiposSeguimientoLista.some(o => o.label === tipoSeguimientoSearch && o.value === tipoSeguimientoValue) || tipo.label.toLowerCase().includes(query);
                            })" :key="item.value">
                                <button type="button"
                                        @click="tipoSeguimientoSearch = item.label; tipoSeguimientoValue = item.value; tipoSeguimientoDropdownOpen = false"
                                        class="w-full px-3.5 py-2.5 text-left text-sm text-gray-700 hover:bg-[#39A900]/10 hover:text-[#00131E] border-b border-gray-100 last:border-b-0 transition cursor-pointer"
                                        :class="tipoSeguimientoValue === item.value ? 'bg-emerald-50 text-emerald-800 font-bold' : ''">
                                    <span class="flex items-center gap-2"><i class="fa-solid fa-list-check text-[#39A900]"></i><span class="flex-1" x-text="item.label"></span><i x-show="tipoSeguimientoValue === item.value" class="fa-solid fa-check text-[#39A900]"></i></span>
                                </button>
                            </template>
                            <div x-show="tiposSeguimientoLista.filter(tipo => {
                                const query = (tipoSeguimientoSearch || '').trim().toLowerCase();
                                return !query || tiposSeguimientoLista.some(o => o.label === tipoSeguimientoSearch && o.value === tipoSeguimientoValue) || tipo.label.toLowerCase().includes(query);
                            }).length === 0"
                                 class="px-3.5 py-4 text-sm text-gray-500 text-center">
                                Se utilizará el tipo de seguimiento que escribiste.
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-comment-dots text-[#39A900]"></i>
                        <span>Observaciones del Seguimiento a la Ficha</span>
                    </label>
                    <textarea autocomplete="off" id="observacionesSeguimiento"
                              name="observaciones"
                              rows="3"
                              maxlength="4000"
                              spellcheck="true"
                              aria-label="Observaciones del seguimiento a la ficha"
                              oninput="document.getElementById('observacionesSeguimientoCounter').textContent = this.value.length + ' / 4000'"
                              placeholder="Escriba aquí los objetivos del acompañamiento a la ficha, canales de contacto o acuerdos de seguimiento..."
                              class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none resize-y font-medium text-gray-800 placeholder:text-gray-400 transition"></textarea>
                    <div class="mt-1 flex justify-end">
                        <span id="observacionesSeguimientoCounter" class="text-[10px] font-semibold text-gray-400">0 / 4000</span>
                    </div>
                </div>
            </form>
        </div>

        <!-- Pie del Modal con Botones Institucionales ERP -->
        <div class="border-t border-gray-100 px-6 sm:px-8 py-4 flex items-center justify-end gap-3 bg-gray-50/70 rounded-b-3xl">
            <button type="button" @click="openModalAsignarFicha = false" class="px-5 py-2.5 bg-white border border-gray-200 hover:bg-gray-100 text-gray-700 text-xs font-bold rounded-xl transition cursor-pointer shadow-sm">
                Cancelar
            </button>
            <button type="submit" form="form-asignar-ficha" class="px-6 py-2.5 bg-gradient-to-r from-[#001A29] to-[#39A900] hover:from-[#00131E] hover:to-[#2e8b00] text-white text-xs font-bold rounded-xl shadow-md shadow-emerald-950/20 transition cursor-pointer flex items-center gap-2">
                <i class="fa-solid fa-graduation-cap text-xs"></i>
                <span>Guardar Asignación</span>
            </button>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL 3: REGISTRAR NUEVO INSTRUCTOR -->
<!-- ============================================== -->
<div x-show="openModalNuevoInstructor" 
     style="display: none;"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6" x-cloak>
    
    <!-- Contenedor del Formulario Estilo Card Premium -->
    <div @click.away="openModalNuevoInstructor = false" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-gray-100 flex flex-col max-h-[92vh] overflow-hidden">
        
        <!-- Encabezado del Modal con Identidad SENA ERP -->
        <div class="flex items-center justify-between border-b-2 border-[#39A900] px-6 sm:px-8 py-5 bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002336] text-white">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#39A900] to-[#2e8b00] text-white flex items-center justify-center text-lg shadow-md shadow-black/20 flex-shrink-0">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <div>
                    <div class="text-[10.5px] font-extrabold text-[#62E31D] uppercase tracking-wider">GESTIÓN DE INSTRUCTORES · SIGE</div>
                    <h3 class="text-xl font-bold text-white tracking-tight">Registrar instructor</h3>
                    <p class="text-xs text-white/70 mt-0.5">Vincular nuevo docente a la plataforma de egresados CEFA La Angostura.</p>
                </div>
            </div>
            <button @click="openModalNuevoInstructor = false" type="button" class="text-white/70 hover:text-white p-2 rounded-xl hover:bg-white/10 transition cursor-pointer" title="Cerrar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Cuerpo del Formulario (Con scroll suave) -->
        <div class="px-6 sm:px-8 py-6 overflow-y-auto space-y-6">
            <form autocomplete="off" id="form-crear-instructor" action="{{ route('egresados.superadmin.instructores.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="rol" value="instructor_egresados">
                
                <!-- 1. Datos personales -->
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="w-7 h-7 rounded-full bg-gradient-to-br from-[#39A900] to-[#2e8b00] text-white flex items-center justify-center text-xs font-bold shadow-xs">1</span>
                        <h4 class="text-sm font-bold text-[#00131E]">Datos personales</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nombres <span class="text-red-500">*</span></label>
                            <input autocomplete="off" type="text" name="nombres" required placeholder="Ej. Carlos Alberto" class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Apellidos <span class="text-red-500">*</span></label>
                            <input autocomplete="off" type="text" name="apellidos" required placeholder="Ej. Mendoza Castro" class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-medium">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Tipo Doc. <span class="text-red-500">*</span></label>
                            <select autocomplete="off" name="tipo_documento" required class="w-full px-3 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-medium">
                                <option value="Cédula de ciudadanía">Cédula de Ciudadanía (CC)</option>
                                <option value="Tarjeta de identidad">Tarjeta de Identidad (TI)</option>
                                <option value="Cédula de extranjería">Cédula de Extranjería (CE)</option>
                                <option value="Permiso de Protección Temporal">Permiso Protección Temporal (PPT/PEP)</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">DNI / Cédula <span class="text-red-500">*</span></label>
                            <input autocomplete="off" type="text" name="documento" required pattern="[0-9]{5,15}" inputmode="numeric" title="Ingrese entre 5 y 15 dígitos numéricos sin puntos ni espacios" placeholder="Ej. 107584578" class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-medium">
                        </div>
                    </div>
                </div>

                <!-- 2. Información de contacto -->
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <span class="w-7 h-7 rounded-full bg-gradient-to-br from-[#39A900] to-[#2e8b00] text-white flex items-center justify-center text-xs font-bold shadow-xs">2</span>
                        <h4 class="text-sm font-bold text-[#00131E]">Información de contacto</h4>
                    </div>
                    <p class="text-[11px] text-gray-500 mb-3.5">Datos únicos de contacto: el correo institucional y teléfono deben pertenecer exclusivamente al instructor.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Correo Electrónico Institucional <span class="text-red-500">*</span></label>
                            <input autocomplete="off" type="email" name="correo" required placeholder="instructor@sena.edu.co" class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Teléfono / Celular</label>
                            <input autocomplete="off" type="tel" name="telefono" pattern="[0-9]{7,15}" inputmode="numeric" title="Ingrese entre 7 y 15 dígitos numéricos sin caracteres especiales" placeholder="Ej. 3161234567" class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-medium">
                        </div>
                    </div>
                </div>

                <!-- 3. Información académica y vinculación -->
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="w-7 h-7 rounded-full bg-gradient-to-br from-[#39A900] to-[#2e8b00] text-white flex items-center justify-center text-xs font-bold shadow-xs">3</span>
                        <h4 class="text-sm font-bold text-[#00131E]">Información académica y vinculación</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Programa de Formación <span class="text-red-500">*</span></label>
                            @include('egresados::partials._select_combobox', [
                                'name' => 'programa',
                                'placeholder' => 'Escribe o selecciona el programa...',
                                'headerLabel' => 'Programas de Formación',
                                'icon' => 'fa-graduation-cap',
                                'required' => true,
                                'items' => \Modules\SICA\Entities\Program::orderBy('name')->pluck('name')->map(fn($n) => trim($n))->filter()->unique()->sort()->values()->all()
                            ])
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Centro de Formación</label>
                            <input autocomplete="off" type="text" name="centro_formacion" value="CEFA La Angostura" readonly class="w-full px-3.5 py-2.5 text-sm bg-gray-50 text-gray-500 border border-gray-200 rounded-xl cursor-not-allowed font-medium">
                        </div>
                    </div>
                </div>



            <div class="space-y-2"><label for="crear_inst_competencias" class="block text-sm font-bold text-[#00131E]">Competencias del instructor</label><textarea autocomplete="off" id="crear_inst_competencias" name="competencias" rows="4" maxlength="4000" placeholder="Ej. Programación&#10;Bases de datos" class="w-full px-3.5 py-2.5 text-sm border border-gray-200 rounded-xl focus:border-[#39A900] outline-none"></textarea><p class="text-xs text-gray-500">Escribe una competencia por línea. Puedes agregar o eliminar las que necesites.</p></div>
            </form>
        </div>

        <!-- Pie del Modal con Botones Institucionales ERP -->
        <div class="border-t border-gray-100 px-6 sm:px-8 py-4 flex flex-col sm:flex-row items-center justify-end gap-3 bg-[#f8faf9]">
            <button type="button" @click="openModalNuevoInstructor = false" class="w-full sm:w-auto px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition cursor-pointer text-center">
                Cancelar
            </button>
            <button type="submit" form="form-crear-instructor" class="w-full sm:w-auto px-7 py-2.5 bg-gradient-to-r from-[#39A900] to-[#2e8b00] hover:from-[#2e8b00] hover:to-[#247000] text-white text-xs font-bold rounded-xl transition shadow-md hover:shadow-lg shadow-[#39A900]/25 cursor-pointer flex items-center justify-center gap-2">
                <i class="fa-solid fa-chalkboard-user"></i>
                <span>Registrar instructor</span>
            </button>
        </div>

    </div>
</div>

<!-- ============================================== -->
<!-- MODAL 4: EDITAR INSTRUCTOR (ESTILO INSTITUCIONAL ERP) -->
<!-- ============================================== -->
<div x-show="openModalEditarInstructor" 
     style="display: none;"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-start justify-center p-3 sm:p-4 pt-4 sm:pt-6" x-cloak>
    
    <div @click.away="openModalEditarInstructor = false" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-gray-100 flex flex-col max-h-[94vh] overflow-hidden">
        
        <!-- Encabezado del Modal con Identidad SENA ERP -->
        <div class="flex items-center justify-between border-b-2 border-[#39A900] px-6 sm:px-8 py-5 bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002336] text-white">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#39A900] to-[#2e8b00] text-white flex items-center justify-center font-bold text-lg shadow-md shadow-black/20 flex-shrink-0">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div>
                    <div class="text-[10px] font-extrabold text-[#62E31D] uppercase tracking-wider">GESTIÓN DE INSTRUCTORES · SIGE ERP</div>
                    <h3 class="text-lg sm:text-xl font-bold text-white tracking-tight">Editar Datos del Instructor</h3>
                    <p class="text-xs text-white/70 mt-0.5">Modificando expediente de: <strong id="edit_inst_name_label" class="text-[#62E31D] font-bold">Docente</strong></p>
                </div>
            </div>
            <button @click="openModalEditarInstructor = false" type="button" class="text-white/70 hover:text-white p-2 rounded-xl hover:bg-white/10 transition cursor-pointer" title="Cerrar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Cuerpo del Formulario con Estilos ERP -->
        <div class="px-6 sm:px-8 py-6 overflow-y-auto space-y-4">
            <form autocomplete="off" id="form-editar-instructor" action="/egresados/superadmin/instructores/1" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-id-card text-[#39A900]"></i>
                            <span>Tipo Doc.</span>
                        </label>
                        <select autocomplete="off" name="tipo_documento" id="edit_inst_tipo_doc" class="w-full px-3.5 py-2.5 text-sm bg-gray-50/50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-medium text-gray-800 transition">
                            <option value="Cédula de ciudadanía">CC - Cédula</option>
                            <option value="Tarjeta de identidad">TI - Tarjeta</option>
                            <option value="Cédula de extranjería">CE - Extranjería</option>
                            <option value="Permiso de Protección Temporal">PPT / PEP</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-fingerprint text-[#39A900]"></i>
                            <span>Número de Documento</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <input autocomplete="off" type="text" name="documento" id="edit_inst_doc" required pattern="[0-9]{5,15}" inputmode="numeric" title="Ingrese entre 5 y 15 dígitos numéricos sin puntos ni espacios" placeholder="Ej. 107584578" class="w-full px-3.5 py-2.5 text-sm bg-gray-50/50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-semibold text-gray-800 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-user text-[#39A900]"></i>
                        <span>Nombre Completo</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <input autocomplete="off" type="text" name="nombre" id="edit_inst_nombre" required placeholder="Nombres y Apellidos" class="w-full px-3.5 py-2.5 text-sm bg-gray-50/50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-semibold text-gray-800 transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-envelope text-[#39A900]"></i>
                            <span>Correo Electrónico</span>
                            <span class="text-red-500">*</span>
                        </label>
                        <input autocomplete="off" type="email" name="correo" id="edit_inst_correo" required placeholder="instructor@sena.edu.co" class="w-full px-3.5 py-2.5 text-sm bg-gray-50/50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-medium text-gray-800 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-phone text-[#39A900]"></i>
                            <span>Teléfono / Celular</span>
                        </label>
                        <input autocomplete="off" type="tel" name="telefono" id="edit_inst_telefono" pattern="[0-9]{7,15}" inputmode="numeric" title="Ingrese entre 7 y 15 dígitos numéricos sin caracteres especiales" placeholder="Ej. 3161234567" class="w-full px-3.5 py-2.5 text-sm bg-gray-50/50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-medium text-gray-800 transition">
                    </div>
                </div>

                <input type="hidden" name="rol" value="instructor_egresados">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-graduation-cap text-[#39A900]"></i>
                            <span>Programa Vinculado</span>
                        </label>
                        @php
                            $editInstProgramas = \Modules\SICA\Entities\Program::orderBy('name')->pluck('name')->map(fn($n) => trim($n))->filter()->unique()->sort()->values()->all();
                        @endphp
                        <div x-data="{
                                open: false,
                                val: '',
                                items: {{ json_encode($editInstProgramas) }},
                                get filtered() {
                                    const q = (this.val || '').trim().toLowerCase();
                                    if (!q) return this.items;
                                    return this.items.filter(i => i.toLowerCase().includes(q));
                                },
                                pick(item) {
                                    this.val = item;
                                    document.getElementById('edit_inst_programa').value = item;
                                    this.open = false;
                                }
                            }"
                            x-init="setInterval(() => { const el = document.getElementById('edit_inst_programa'); if (el && document.activeElement !== el && el.value !== val) val = el.value; }, 250)"
                            class="relative" @click.away="open = false">
                            <div class="relative flex items-center">
                                <input autocomplete="off" type="text"
                                       name="programa"
                                       id="edit_inst_programa"
                                       x-model="val"
                                       @focus="open = true"
                                       @click="open = true"
                                       @input="open = true"
                                       placeholder="Escribe o selecciona el programa..."
                                       class="w-full pl-3.5 pr-9 py-2.5 text-sm bg-gray-50/50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-medium text-gray-800 transition">
                                <button type="button" @click.prevent="open = !open" class="absolute right-0 top-0 bottom-0 px-3 flex items-center justify-center text-gray-400 hover:text-[#39A900] transition cursor-pointer">
                                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="open ? 'rotate-180 text-[#39A900]' : ''"></i>
                                </button>
                            </div>
                            <div x-show="open" style="display: none;"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 -translate-y-1 scale-98"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave-end="opacity-0 -translate-y-1 scale-98"
                                 class="absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-50 overflow-hidden max-h-56 flex flex-col">
                                <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 flex items-center justify-between text-[11px] text-gray-500 font-semibold">
                                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-graduation-cap text-[#39A900]"></i> Programas de Formación</span>
                                    <span class="text-[10px] text-gray-400" x-text="filtered.length"></span>
                                </div>
                                <div class="overflow-y-auto divide-y divide-gray-50 max-h-44">
                                    <template x-for="item in filtered" :key="item">
                                        <button type="button" @click="pick(item)"
                                                class="w-full text-left px-3.5 py-2 hover:bg-emerald-50/60 transition flex items-center gap-2 cursor-pointer"
                                                :class="val === item ? 'bg-emerald-50 font-bold text-[#166534]' : 'text-gray-700'">
                                            <i class="fa-solid fa-graduation-cap text-[11px]" :class="val === item ? 'text-[#39A900]' : 'text-gray-400'"></i>
                                            <span class="text-xs truncate" x-text="item"></span>
                                        </button>
                                    </template>
                                    <div x-show="filtered.length === 0" class="p-3 text-center text-xs text-gray-400">
                                        No se encontró ningún programa.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-building-columns text-[#39A900]"></i>
                            <span>Centro de Formación</span>
                        </label>
                        <input autocomplete="off" type="text" value="CEFA La Angostura" readonly class="w-full px-3.5 py-2.5 text-sm bg-gray-100 text-gray-500 border border-gray-200 rounded-xl cursor-not-allowed font-medium">
                    </div>
                </div>
            <div class="space-y-2"><label for="edit_inst_competencias" class="block text-sm font-bold text-[#00131E]">Competencias del instructor</label><textarea autocomplete="off" id="edit_inst_competencias" name="competencias" rows="4" maxlength="4000" placeholder="Ej. Programación&#10;Bases de datos" class="w-full px-3.5 py-2.5 text-sm border border-gray-200 rounded-xl focus:border-[#39A900] outline-none"></textarea><p class="text-xs text-gray-500">Escribe una competencia por línea. Puedes agregar o eliminar las que necesites.</p></div>
            </form>
        </div>

        <!-- Pie del Modal con Botones Institucionales ERP -->
        <div class="border-t border-gray-100 px-6 sm:px-8 py-4 flex items-center justify-end gap-3 bg-gray-50/70 rounded-b-3xl">
            <button type="button" @click="openModalEditarInstructor = false" class="px-5 py-2.5 bg-white border border-gray-200 hover:bg-gray-100 text-gray-700 text-xs font-bold rounded-xl transition cursor-pointer shadow-sm">
                Cancelar
            </button>
            <button type="submit" form="form-editar-instructor" class="px-6 py-2.5 bg-gradient-to-r from-[#001A29] to-[#39A900] hover:from-[#00131E] hover:to-[#2e8b00] text-white text-xs font-bold rounded-xl shadow-md shadow-emerald-950/20 transition cursor-pointer flex items-center gap-2 transform hover:-translate-y-0.5">
                <i class="fa-solid fa-floppy-disk text-xs"></i>
                <span>Guardar Cambios</span>
            </button>
        </div>
    </div>
</div>
    </div>
</div>

<!-- Modal de Alertas y Notificaciones -->
@include('egresados::superadmin.partials._modal_alertas')

</body>
</html>
