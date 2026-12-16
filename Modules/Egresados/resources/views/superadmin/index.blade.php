<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="view-transition" content="same-origin">
    <title>SIGE · Gestión de Egresados — CEFA La Angostura</title>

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
        margin-bottom: 28px;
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
        background: var(--forest);
        color: #ffffff;
        border: none;
        padding: 9px 18px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(1, 56, 25, 0.15);
      }
      .btn-primary-green:hover {
        background: var(--green);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(57, 169, 0, 0.25);
      }

      /* Stat cards */
      .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
      }
      .stat-card {
        background: var(--card);
        border-radius: 16px;
        padding: 22px 22px 20px;
        border: 1px solid var(--line);
        display: flex;
        flex-direction: column;
        gap: 12px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.02);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
      }
      .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(1, 56, 25, 0.06);
        border-color: rgba(57, 169, 0, 0.35);
      }
      .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
      }
      .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
      }
      .stat-icon.amber { background: #FFF8E6; color: #D97706; }
      .stat-icon.red { background: #FEE2E2; color: #DC2626; }
      .stat-icon.green { background: var(--green-soft); color: var(--green); }
      .stat-icon.blue { background: #EEF4FF; color: #2563EB; }

      .stat-label {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--ink-soft);
      }
      .stat-num {
        font-family: 'Poppins', 'Nunito', sans-serif;
        font-size: 30px;
        font-weight: 700;
        color: var(--forest-deep);
        line-height: 1;
        margin: 2px 0 6px;
      }
      .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        width: fit-content;
      }
      .stat-pill.amber { background: #FEF3C7; color: #92400E; }
      .stat-pill.red { background: #FEE2E2; color: #991B1B; }
      .stat-pill.green { background: var(--green-soft); color: var(--green-dark); }
      .stat-pill.blue { background: #DBEAFE; color: #1E40AF; }

      /* ---------------- LOWER 2-COLUMN + 1-COLUMN GRID ---------------- */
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
        overflow: visible;
      }

      .table-toolbar {
        padding: 18px 20px;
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
        min-width: 220px;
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

      .filter-select {
        padding: 9px 12px;
        border: 1px solid var(--line);
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 600;
        background: #ffffff;
        color: var(--ink);
        outline: none;
        font-family: inherit;
      }

      .btn-filter {
        padding: 9px 16px;
        background: var(--forest);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s ease;
      }
      .btn-filter:hover {
        background: var(--green);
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
        font-size: 12.5px;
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

      .btn-export-excel {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        background: linear-gradient(135deg, #39A900 0%, #2e8b00 100%);
        color: #ffffff !important;
        text-decoration: none;
        border: none;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(57, 169, 0, 0.25);
        white-space: nowrap;
      }
      .btn-export-excel:hover {
        background: linear-gradient(135deg, #2e8b00 0%, #246f00 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(57, 169, 0, 0.35);
        color: #ffffff !important;
      }
      .btn-export-excel i {
        font-size: 13.5px;
      }

      /* Table rows */
      .egresados-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
      }
      .egresados-table th {
        background: #FAFCF9;
        color: var(--ink-soft);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 14px 18px;
        border-bottom: 1px solid var(--line);
      }
      .egresados-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--line);
        vertical-align: middle;
      }
      .egresados-table tr.egresado-row {
        cursor: pointer;
        transition: background-color 0.15s ease, border-left 0.15s ease;
      }
      .egresados-table tr.egresado-row:hover {
        background-color: #F4FAF5;
      }
      .egresados-table tr.egresado-row.selected-row {
        background-color: #EAF7EE;
        box-shadow: inset 4px 0 0 var(--green);
      }

      .avatar-cell {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .avatar-bubble {
        width: 34px;
        height: 34px;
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

      /* Status Badges */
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
      .badge-pill.status-amber { background: #FFF8E6; color: #B45309; border: 1px solid rgba(217,119,6,0.25); }
      .badge-pill.status-red { background: #FEE2E2; color: #B91C1C; border: 1px solid rgba(239,68,68,0.25); }

      /* Action Icon Buttons */
      .action-btns {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
      }
      .btn-circle-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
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

      /* ---------------- RIGHT DETAIL PANEL (STICKY) ---------------- */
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
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--forest) 0%, var(--green) 100%);
        color: #ffffff;
        font-family: 'Poppins', 'Nunito', sans-serif;
        font-weight: 700;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(1, 56, 25, 0.15);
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

      .btn-cta-detail {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: linear-gradient(135deg, #00131E 0%, #001A29 100%);
        color: #ffffff;
        border: 1.5px solid rgba(57, 169, 0, 0.35);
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
        background: linear-gradient(135deg, #002336 0%, #00324D 100%);
        border-color: #62E31D;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(0, 19, 30, 0.22);
      }

      .btn-edit-action {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: linear-gradient(135deg, #39A900 0%, #2d8500 100%);
        color: #ffffff;
        border: none;
        padding: 12px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(57, 169, 0, 0.25);
        text-align: center;
      }
      .btn-edit-action:hover {
        background: linear-gradient(135deg, #2d8500 0%, #226300 100%);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(57, 169, 0, 0.35);
      }

      .btn-secondary-action {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: #EAF7EE;
        color: #166534;
        border: 1.5px solid #BBF7D0;
        padding: 11px 18px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
      }
      .btn-secondary-action:hover {
        background: #dcfce7;
        border-color: #39A900;
        transform: translateY(-1px);
      }

      .btn-toggle-danger {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: #FFF1F2;
        color: #BE123C;
        border: 1.5px solid #FECDD3;
        padding: 11px 18px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 3px 10px rgba(190, 18, 60, 0.08);
        text-align: center;
      }
      .btn-toggle-danger:hover {
        background: #FFE4E6;
        border-color: #FB7185;
        transform: translateY(-1px);
      }

      .btn-toggle-activate {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: #ECFDF5;
        color: #047857;
        border: 1.5px solid #A7F3D0;
        padding: 11px 18px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 3px 10px rgba(4, 120, 87, 0.08);
        text-align: center;
      }
      .btn-toggle-activate:hover {
        background: #D1FAE5;
        border-color: #34D399;
        transform: translateY(-1px);
      }

      /* Pagination */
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
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .main-grid { grid-template-columns: 1fr; }
      }
      @media (max-width: 640px) {
        .stats-grid { grid-template-columns: 1fr; }
        .content { padding: 24px 18px 36px; }
        .topbar { padding: 0 18px; }
      }
    </style>
<body x-data="{ 
    openModal: false, 
    openModalSeguimiento: false, 
    openModalImportar: false, 
    openModalEditar: false, 
    openModalPerfilEgresado: false,
    openModalToggleStatus: false,
    toggleModalTitle: '¿Desactivar Egresado?',
    toggleModalMessage: '',
    toggleModalConfirmText: 'Sí, Desactivar',
    toggleModalConfirmIcon: 'fa-solid fa-user-xmark',
    toggleModalIsActive: true,
    openSuccessModal: {{ session('success') ? 'true' : 'false' }},
    openErrorModal: {{ session('error') ? 'true' : 'false' }}
}" @open-toggle-modal.window="
    openModalToggleStatus = true;
    toggleModalTitle = $event.detail.title;
    toggleModalMessage = $event.detail.message;
    toggleModalConfirmText = $event.detail.confirmText;
    toggleModalConfirmIcon = $event.detail.confirmIcon;
    toggleModalIsActive = $event.detail.isActive;
">

<div class="app">

  <!-- ============================================== -->
  <!-- 1. SIDEBAR INSTITUCIONAL (IDÉNTICA AL INICIO) -->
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
      <a href="{{ route('egresados.index') }}" class="active">
        <i class="fa-solid fa-user-graduate"></i>
        <span>Egresados</span>
      </a>
      <a href="{{ route('egresados.instructores') }}">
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
          <h1 class="page-title">Gestión de <span>Egresados</span></h1>
          <p class="page-desc">Consulta, seguimiento y actualización de información de egresados institucionales del CEFA.</p>
        </div>

        <div class="flex items-center gap-3 flex-wrap">
          <!-- Botón Sincronizar con SICEFA -->
          <form action="{{ route('egresados.superadmin.sincronizar') }}" method="POST" class="inline m-0" onsubmit="const btn = this.querySelector('button'); btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); this.querySelector('.sync-icon').classList.add('fa-spin'); this.querySelector('.sync-text').innerText = 'Sincronizando con SICEFA...';">
            @csrf
            <button type="submit" 
                    title="Sincronizar egresados y fichas con el sistema SICEFA / SICA" 
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-emerald-50 text-[#00131E] hover:text-[#166534] text-xs font-bold rounded-xl border border-gray-300 hover:border-[#39A900] transition-all duration-200 shadow-xs hover:shadow-md hover:-translate-y-0.5 cursor-pointer">
              <i class="fa-solid fa-arrows-rotate text-[#39A900] mr-2 text-xs sync-icon"></i>
              <span class="sync-text">Sincronizar con SICEFA</span>
            </button>
          </form>

          <!-- Botón Nuevo Egresado (Verde Principal Institucional SENA) -->
          <button @click="openModal = true" type="button" class="inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-[#39A900] to-[#2e8b00] hover:from-[#2e8b00] hover:to-[#247000] text-white text-xs font-bold rounded-xl transition-all duration-200 shadow-md shadow-[#39A900]/25 hover:shadow-lg hover:-translate-y-0.5 cursor-pointer border-0">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Egresado</span>
          </button>
        </div>
      </div>

      <!-- Tarjetas de Estadísticas Superiores (Estilo Inicio) -->
      <div class="stats-grid">
        
        <!-- Stat 1: Egresados Inactivos -->
        <div class="stat-card">
          <div class="stat-top">
            <span class="stat-label">Egresados Inactivos</span>
            <div class="stat-icon red">
              <i class="fa-solid fa-user-xmark"></i>
            </div>
          </div>
          <div class="stat-num">{{ number_format($totalInactivos ?? 0) }}</div>
          <span class="stat-pill red">
            <i class="fa-solid fa-ban"></i> Desactivados en SIGE
          </span>
        </div>

        <!-- Stat 2: Egresados Activos -->
        <div class="stat-card">
          <div class="stat-top">
            <span class="stat-label">Egresados Activos</span>
            <div class="stat-icon green">
              <i class="fa-solid fa-user-check"></i>
            </div>
          </div>
          <div class="stat-num">{{ number_format($totalActivos ?? $totalEgresados) }}</div>
          <span class="stat-pill green">
            <i class="fa-solid fa-circle-check"></i> Habilitados en SIGE
          </span>
        </div>

        <!-- Stat 3: Total Registrados -->
        <div class="stat-card">
          <div class="stat-top">
            <span class="stat-label">Egresados Registrados</span>
            <div class="stat-icon blue">
              <i class="fa-solid fa-user-graduate"></i>
            </div>
          </div>
          <div class="stat-num">{{ number_format($totalEgresados) }}</div>
          <span class="stat-pill blue">
            <i class="fa-solid fa-users"></i> Base general
          </span>
        </div>

      </div>

      <!-- Grilla Principal: Tabla (2) + Panel de Detalle Rápido (1) -->
      <div class="main-grid">
        
        <!-- Columna Izquierda: Tabla -->
        <div class="table-card">
          
          <!-- Barra de Búsqueda y Filtros -->
          <form action="{{ route('egresados.index') }}" method="GET" class="table-toolbar">
            <div class="search-box">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por documento o nombre..." autocomplete="off">
            </div>

            <div class="relative" style="min-width:245px" x-data="{ expanded:false, selected:'', labels:{'ACTIVOS': 'Egresados Activos', 'INACTIVOS': 'Egresados Inactivos'} }" x-init="selected = $refs.native.value" @click.outside="expanded=false" @keydown.escape="expanded=false; $refs.trigger.focus()">
              <select name="apprentice_status" onchange="this.form.submit()" class="filter-select" x-ref="native" x-show="false">
              <option value="TODOS" hidden {{ !in_array(request('apprentice_status'), ['ACTIVOS', 'INACTIVOS']) ? 'selected' : '' }}>Seleccionar estado</option>
              <option value="ACTIVOS" {{ request('apprentice_status') == 'ACTIVOS' ? 'selected' : '' }}>🟢 Egresados Activos</option>
              <option value="INACTIVOS" {{ request('apprentice_status') == 'INACTIVOS' ? 'selected' : '' }}>🔴 Egresados Inactivos</option>
            </select>
              <button type="button" x-ref="trigger" @click="expanded=!expanded" :aria-expanded="expanded.toString()" aria-controls="sige-directory-filter" class="filter-select w-full flex items-center justify-between gap-3 text-left hover:border-[#39A900] focus:border-[#39A900]">
                <span x-text="labels[selected] || 'Seleccionar estado'"></span><i class="fa-solid fa-chevron-down text-[#39A900] text-xs transition-transform" :class="expanded ? 'rotate-180' : ''"></i>
              </button>
              <div id="sige-directory-filter" x-show="expanded" style="display:none; min-width:100%;" x-transition class="absolute top-full left-0 mt-1 z-30 bg-white border border-gray-100 rounded-xl shadow-xl overflow-hidden">
                <div class="flex items-center justify-between gap-3 px-3 py-2 bg-gray-50 border-b border-gray-100 text-[11px] text-gray-500 font-semibold"><span><i class="fa-solid fa-list-check text-[#39A900] mr-1"></i> Filtros disponibles</span><span>2 opciones</span></div>
                <div class="max-h-72 overflow-y-auto">
<button type="button" @click="selected='ACTIVOS'; $refs.native.value=selected; expanded=false; $refs.native.dispatchEvent(new Event('change', {bubbles:true}))" :aria-pressed="(selected === 'ACTIVOS').toString()" :class="selected === 'ACTIVOS' ? 'bg-emerald-50 font-bold text-emerald-800' : 'text-gray-700'" class="w-full flex items-center gap-2 px-3 py-2.5 text-xs text-left hover:bg-emerald-50 focus:bg-emerald-50 outline-none"><i class="fa-solid fa-circle" style="color:#39A900"></i><span class="flex-1">Egresados Activos</span><i x-show="selected === 'ACTIVOS'" class="fa-solid fa-check text-[#39A900]"></i></button>
<button type="button" @click="selected='INACTIVOS'; $refs.native.value=selected; expanded=false; $refs.native.dispatchEvent(new Event('change', {bubbles:true}))" :aria-pressed="(selected === 'INACTIVOS').toString()" :class="selected === 'INACTIVOS' ? 'bg-emerald-50 font-bold text-emerald-800' : 'text-gray-700'" class="w-full flex items-center gap-2 px-3 py-2.5 text-xs text-left hover:bg-emerald-50 focus:bg-emerald-50 outline-none"><i class="fa-solid fa-circle" style="color:#ef4444"></i><span class="flex-1">Egresados Inactivos</span><i x-show="selected === 'INACTIVOS'" class="fa-solid fa-check text-[#39A900]"></i></button>
</div></div></div>

            <button type="submit" class="btn-filter" title="Filtrar egresados">
              Filtrar
            </button>

            <a href="{{ route('egresados.index') }}" class="btn-clean-filter" title="Limpiar y restablecer filtros">
              <i class="fa-solid fa-rotate-left"></i>
              <span>Limpiar</span>
            </a>

            <a href="{{ route('egresados.superadmin.exportar', request()->query()) }}" class="btn-export-excel" title="Exportar listado a Excel">
              <i class="fa-solid fa-file-excel"></i>
              <span>Exportar Excel</span>
            </a>
          </form>

          <!-- Contenido de Tabla -->
          <div style="overflow-x: auto;">
            <table class="egresados-table">
              <thead>
                <tr>
                  <th>Documento</th>
                  <th>Egresado(a)</th>
                  <th>Programa & Ficha</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                @forelse($egresados as $index => $item)
                  @php
                    $person = $item->person;
                    $course = $item->course;
                    $program = $course ? $course->program : null;
                    $fullName = $person ? ($person->first_name . ' ' . $person->first_last_name . ' ' . ($person->second_last_name ?? '')) : 'Aprendiz #' . $item->id;
                    
                    // Iniciales
                    $words = explode(' ', trim($fullName));
                    $initials = '';
                    foreach(array_slice($words, 0, 2) as $w) {
                        if (!empty($w)) $initials .= mb_strtoupper(mb_substr($w, 0, 1));
                    }

                    // Clases de píldora
                    $st = $item->apprentice_status ?? 'CERTIFICADO';
                    $pillClass = 'status-green';
                    if(in_array($st, ['EN FORMACIÓN', 'INDUCCIÓN'])) $pillClass = 'status-blue';
                    elseif(in_array($st, ['CANCELADO', 'RETIRO VOLUNTARIO'])) $pillClass = 'status-red';
                    elseif($st === 'CONDICIONADO') $pillClass = 'status-amber';

                    // Extraer valores limpios para campos de edición
                    $docRaw = ($person && $person->document_number) ? (string)$person->document_number : '';
                    $emailRaw = ($person && ($person->personal_email || $person->misena_email)) ? ($person->personal_email ?: $person->misena_email) : '';
                    $phoneRaw = ($person && ($person->telephone1 || $person->telephone2)) ? (string)($person->telephone1 ?: $person->telephone2) : '';
                    $progRaw = ($program && $program->name) ? $program->name : '';
                    $codeRaw = ($course && $course->code) ? (string)$course->code : '';
                    $isApprenticeActive = !$item->trashed() && !in_array($st, ['CANCELADO', 'RETIRO VOLUNTARIO']);
                    $avatarUrl = \Modules\Egresados\Http\Controllers\EgresadosController::getAvatarUrl($person);

                    // Serializar datos para JavaScript
                    $jsonData = json_encode([
                        'id' => $item->id,
                        'name' => $fullName,
                        'initials' => $initials ?: 'EG',
                        'avatar' => $avatarUrl,
                        'document' => $docRaw ?: 'N/A',
                        'document_raw' => $docRaw,
                        'document_type' => $person->document_type ?? 'Cédula de ciudadanía',
                        'email' => $emailRaw ?: 'No registra correo',
                        'email_raw' => $emailRaw,
                        'phone' => $phoneRaw ?: 'No registra teléfono',
                        'phone_raw' => $phoneRaw,
                        'program' => $progRaw ?: 'Programa de Formación CEFA',
                        'program_raw' => $progRaw,
                        'code' => $codeRaw ?: 'N/A',
                        'code_raw' => $codeRaw,
                        'status' => $st,
                        'is_active' => $isApprenticeActive,
                        'pill_class' => $pillClass,
                        'show_url' => route('egresados.show', $item->id),
                    ]);
                  @endphp
                  <tr class="egresado-row {{ $index === 0 ? 'selected-row' : '' }}" 
                      id="row-{{ $item->id }}"
                      data-json="{{ $jsonData }}"
                      onclick="selectEgresadoFromElement(this)">
                    
                    <td style="font-weight:700; color:var(--forest-deep);">
                      {{ $person->document_number ?? 'N/A' }}
                    </td>

                    <td>
                      <div class="avatar-cell">
                        <div class="avatar-bubble" style="overflow:hidden;">
                          @if(!empty($avatarUrl))
                            <img src="{{ $avatarUrl }}" alt="{{ $fullName }}" style="width:100%; height:100%; object-fit:cover; border-radius:inherit; display:block;">
                          @else
                            {{ $initials ?: 'EG' }}
                          @endif
                        </div>
                        <div>
                          <div class="name-main">{{ $fullName }}</div>
                          <div class="name-email">{{ $person->misena_email ?? $person->personal_email ?? 'Sin correo' }}</div>
                        </div>
                      </div>
                    </td>

                    <td>
                      <div style="font-weight:600; color:var(--ink);">{{ $program ? Str::limit($program->name, 26) : 'ADSO' }}</div>
                      <div style="font-size:11px; color:var(--ink-soft); font-weight:600;">Ficha: {{ $course->code ?? 'N/A' }}</div>
                    </td>

                    <td>
                      <div style="display:flex; flex-direction:column; gap:4px; align-items:flex-start;">
                        <span class="badge-pill {{ $pillClass }}">{{ $st }}</span>
                        @if($isApprenticeActive)
                          <span style="display:inline-flex; align-items:center; gap:4px; font-size:10px; font-weight:700; color:#166534; background:#dcfce7; padding:2px 7px; border-radius:9999px;">
                            <span style="width:5px; height:5px; border-radius:50%; background:#22c55e;"></span> Activo
                          </span>
                        @else
                          <span style="display:inline-flex; align-items:center; gap:4px; font-size:10px; font-weight:700; color:#991b1b; background:#fee2e2; padding:2px 7px; border-radius:9999px;">
                            <span style="width:5px; height:5px; border-radius:50%; background:#ef4444;"></span> Inactivo
                          </span>
                        @endif
                      </div>
                    </td>

                  </tr>
                @empty
                  <tr>
                    <td colspan="4" style="text-align:center; padding:40px 20px; color:var(--ink-soft);">
                      <i class="fa-solid fa-user-slash" style="font-size:32px; color:#cbd5e1; margin-bottom:10px; display:block;"></i>
                      <div style="font-weight:700; font-size:15px; color:var(--ink);">No se encontraron egresados</div>
                      <p style="font-size:12px; margin-top:4px;">Prueba cambiando los términos de búsqueda o filtros.</p>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Paginación -->
          @if($egresados->hasPages())
            <div class="pagination-wrap">
              {{ $egresados->withQueryString()->links('egresados::partials.pagination') }}
            </div>
          @endif

        </div>

        <!-- Columna Derecha: Panel de Detalle Rápido (Sticky) -->
        <div class="detail-card">
          
          <div class="detail-head">
            <span class="detail-head-title">
              <span class="pulse-dot"></span>
              Detalle del Egresado
            </span>
            <div style="display:flex; gap:6px; align-items:center;">
              <span id="detailActivePill" class="badge-pill status-green">Activo</span>
              <span id="detailStatusPill" class="badge-pill status-green">CERTIFICADO</span>
            </div>
          </div>

          <!-- Hero del Usuario Seleccionado -->
          <div class="detail-user-hero">
            <div id="detailAvatarLarge" class="detail-avatar-large">EG</div>
            <div style="overflow:hidden;">
              <div id="detailName" class="detail-user-name">Selecciona un egresado</div>
              <div id="detailDoc" class="detail-user-doc">Doc: ---</div>
              <div id="detailEmail" class="detail-user-email">correo@sena.edu.co</div>
            </div>
          </div>

          <!-- Bloque Académico -->
          <div class="info-box">
            <span class="info-box-label">Información Académica</span>
            <div class="info-row">
              <span class="info-key">Programa:</span>
              <span id="detailProgram" class="info-val">ADSO</span>
            </div>
            <div class="info-row">
              <span class="info-key">Código Ficha:</span>
              <span id="detailCode" class="info-val">3345643</span>
            </div>
            <div class="info-row">
              <span class="info-key">Centro Formación:</span>
              <span class="info-val">CEFA La Angostura</span>
            </div>
          </div>

          <!-- Bloque Laboral & Contacto -->
          <div class="info-box">
            <span class="info-box-label">Información de Contacto</span>
            <div class="info-row">
              <span class="info-key">Teléfono:</span>
              <span id="detailPhone" class="info-val">300 000 0000</span>
            </div>
            <div class="info-row">
              <span class="info-key">Tipo Documento:</span>
              <span id="detailDocType" class="info-val">Cédula</span>
            </div>
            <div class="info-row">
              <span class="info-key">Estado Ocupacional:</span>
              <span id="detailStatusText" class="info-val" style="color:var(--green-dark);">CERTIFICADO</span>
            </div>
          </div>

          <!-- Botones de Acción -->
          <div style="display:flex; flex-direction:column; gap:10px; margin-top:4px;">
            <button type="button" 
                id="detailFullBtn" 
                @click="openModalPerfilEgresado = true; if(window.currentSelectedEgresado) { populateModalPerfilEgresado(window.currentSelectedEgresado); loadSeguimientosEgresado(window.currentSelectedEgresado.id); }"
                class="btn-cta-detail cursor-pointer">
              <span>Ver Perfil Completo</span>
              <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>

            <button type="button" 
                @click="openEditarModal(); openModalEditar = true;" 
                class="btn-edit-action cursor-pointer">
              <i class="fa-solid fa-pen-to-square"></i>
              <span>Editar Datos</span>
            </button>

            <button type="button" @click="openModalSeguimiento = true" class="btn-secondary-action cursor-pointer">
              <i class="fa-solid fa-notes-medical"></i>
              <span>Registrar Seguimiento</span>
            </button>

            <!-- Botón Activar / Desactivar Egresado en Panel -->
            <form id="detailToggleForm" action="" method="POST" style="margin:0;" onsubmit="event.preventDefault(); openConfirmToggleModal();">
              @csrf
              <button type="submit" id="detailToggleBtn" class="btn-toggle-danger cursor-pointer">
                <i id="detailToggleIcon" class="fa-solid fa-user-xmark"></i>
                <span id="detailToggleText">Desactivar Egresado</span>
              </button>
            </form>
          </div>

        </div>

      </div>

    </div>
  </div>

</div>

<script>
    // Función interactiva para actualizar el panel de detalles reactivo
    function selectEgresado(data, rowId) {
        if (!data) return;
        window.currentSelectedEgresado = data;

        // Actualizar fila activa
        document.querySelectorAll('.egresado-row').forEach(row => {
            row.classList.remove('selected-row');
        });
        const activeRow = document.getElementById(rowId);
        if (activeRow) activeRow.classList.add('selected-row');

        // Actualizar datos del panel derecho
        if (window.renderSigeAvatar) {
          window.renderSigeAvatar(document.getElementById('detailAvatarLarge'), data.avatar, data.initials || 'EG', data.name);
        } else {
          document.getElementById('detailAvatarLarge').innerText = data.initials || 'EG';
        }
        document.getElementById('detailName').innerText = data.name || 'Sin nombre';
        document.getElementById('detailDoc').innerText = 'Doc: ' + (data.document || 'N/A');
        document.getElementById('detailEmail').innerText = data.email || 'Sin correo';
        
        document.getElementById('detailProgram').innerText = data.program || 'Sin programa';
        document.getElementById('detailCode').innerText = data.code || 'N/A';
        
        document.getElementById('detailPhone').innerText = data.phone || 'Sin teléfono';
        document.getElementById('detailDocType').innerText = data.document_type || 'Cédula';
        document.getElementById('detailStatusText').innerText = data.status || 'N/A';
        
        const pill = document.getElementById('detailStatusPill');
        if (pill) {
            pill.innerText = data.status || 'ESTADO';
            pill.className = 'badge-pill ' + (data.pill_class || 'status-green');
        }

        const activePill = document.getElementById('detailActivePill');
        if (activePill) {
            if (data.is_active) {
                activePill.innerText = '🟢 Activo';
                activePill.className = 'badge-pill status-green';
            } else {
                activePill.innerText = '🔴 Inactivo';
                activePill.className = 'badge-pill status-red';
            }
        }

        const toggleForm = document.getElementById('detailToggleForm');
        const toggleBtn = document.getElementById('detailToggleBtn');
        const toggleIcon = document.getElementById('detailToggleIcon');
        const toggleText = document.getElementById('detailToggleText');

        if (toggleForm && data.id) {
            toggleForm.action = '{{ url("egresados") }}/' + data.id + '/toggle-status';
            toggleForm.onsubmit = function(e) {
                if (e) e.preventDefault();
                openConfirmToggleModal(data);
                return false;
            };
            if (data.is_active) {
                toggleBtn.className = 'btn-toggle-danger cursor-pointer';
                toggleIcon.className = 'fa-solid fa-user-xmark';
                toggleText.innerText = 'Desactivar Egresado';
            } else {
                toggleBtn.className = 'btn-toggle-activate cursor-pointer';
                toggleIcon.className = 'fa-solid fa-user-check';
                toggleText.innerText = 'Activar Egresado';
            }
        }

        // Sincronizar ID y Nombre en el modal de seguimiento
        const segInput = document.getElementById('seguimiento_egresado_id');
        if (segInput && data.id) {
            segInput.value = data.id;
        }
        const segLabel = document.getElementById('seguimiento_egresado_name_label');
        if (segLabel && data.name) {
            segLabel.innerText = data.name;
        }
        const segDoc = document.getElementById('seguimiento_egresado_doc_label');
        if (segDoc && data.doc) {
            segDoc.innerHTML = '<i class="fa-regular fa-id-card mr-1 text-[#39A900]"></i> ' + data.doc;
        }
        const segFicha = document.getElementById('seguimiento_egresado_ficha_label');
        if (segFicha && data.ficha) {
            segFicha.innerText = 'Ficha: ' + data.ficha;
        }

        // Sincronizar automáticamente la ventana flotante de perfil y el modal de edición
        if (typeof populateModalPerfilEgresado === 'function') {
            populateModalPerfilEgresado(data);
        }
        if (typeof populateModalEditar === 'function') {
            populateModalEditar(data);
        }
    }

    // Decodificador seguro de JSON tolerante a entidades HTML
    function parseJsonSafe(raw) {
        if (!raw) return null;
        try {
            return JSON.parse(raw);
        } catch(e1) {
            try {
                const doc = new DOMParser().parseFromString(raw, 'text/html');
                const decoded = doc.body.textContent;
                return JSON.parse(decoded);
            } catch(e2) {
                console.error('Error parseando json de egresado:', e2, raw);
                return null;
            }
        }
    }

    // Selector a partir del elemento <tr> en el DOM
    function selectEgresadoFromElement(el) {
        if (!el) return;
        const raw = el.getAttribute('data-json');
        const data = parseJsonSafe(raw);
        if (data) {
            selectEgresado(data, el.id);
        }
    }

    // Apertura reactiva y garantizada del modal de edición
    function openEditarModal(data) {
        if (!data) {
            data = window.currentSelectedEgresado;
        }
        if (!data) {
            const row = document.querySelector('.egresado-row.selected-row') || document.querySelector('.egresado-row');
            if (row) {
                const raw = row.getAttribute('data-json');
                data = parseJsonSafe(raw);
            }
        }
        if (data) {
            window.currentSelectedEgresado = data;
            if (typeof populateModalEditar === 'function') {
                populateModalEditar(data);
            }
        }
    }

    // Seleccionar automáticamente el primer egresado al cargar
    document.addEventListener('DOMContentLoaded', function() {
        const firstRow = document.querySelector('.egresado-row');
        if (firstRow) {
            selectEgresadoFromElement(firstRow);
        }
    });
</script>

<!-- Modales y Drawer Lateral de Superadmin -->
@include('egresados::superadmin.partials._modal_crear')
@include('egresados::superadmin.partials._modal_seguimiento')
@include('egresados::superadmin.partials._modal_editar')
@include('egresados::superadmin.partials._modal_importar')
@include('egresados::superadmin.partials._modal_perfil_egresado')
@include('egresados::superadmin.partials._modal_confirmar_toggle')
@include('egresados::superadmin.partials._modal_alertas')

</body>
</html>
