<!doctype html>
<html lang="es" translate="no" class="notranslate">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google" content="notranslate">
    <title>@yield('title', config('app.name'))</title>

    <style>
        :root{
            --topbar-h: 54px;
            --sidebar-w: 240px;
            --sidebar-w-collapsed: 64px;

            --c-bg: #f4f6f8;
            --c-surface: #ffffff;
            --c-border: #d9e1e7;
            --c-text: #1f2937;
            --c-muted: #6b7280;
            --c-primary: #2f7ea6;
            --c-primary-2: #2a6f93;
            --c-focus: rgba(47, 126, 166, .25);

            --c-sla-ok: #16a34a;
            --c-sla-warn: #f59e0b;
            --c-sla-bad: #dc2626;

            --c-topbar: #ffffff;
            --c-topbar-border: #d9e1e7;
            --c-sidebar: #ffffff;
        }

        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, sans-serif;
            color:var(--c-text);
            background:var(--c-bg);
        }

        a{color:inherit;text-decoration:none}
        button,input{font:inherit}

        .app{
            min-height:100vh;
            display:grid;
            grid-template-columns: var(--sidebar-w) 1fr;
            grid-template-rows: var(--topbar-h) 1fr;
            grid-template-areas:
                "sidebar topbar"
                "sidebar main";
        }

        .topbar{
            grid-area: topbar;
            height: var(--topbar-h);
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 14px;
            background: var(--c-topbar);
            color: var(--c-text);
            border-bottom: 1px solid var(--c-topbar-border);
        }

        .topbar-left{display:flex;align-items:center;gap:10px;min-width: 0;}
        .topbar-title{
            font-weight:600;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        .icon-btn{
            border:0;
            background: transparent;
            color: var(--c-text);
            height:34px;
            width:34px;
            border-radius:6px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }
        .icon-btn:hover{background:#eef4f7}
        .icon-btn:focus{outline:3px solid var(--c-focus);outline-offset:2px}

        .topbar-right{display:flex;align-items:center;gap:10px}
        .pill{
            background:#fff;
            border:1px solid var(--c-border);
            padding:6px 10px;
            border-radius:999px;
            font-size: 13px;
            white-space:nowrap;
        }

        .global-search{
            display:flex;
            align-items:center;
            gap:8px;
            min-width: 240px;
            max-width: 520px;
            flex: 1 1 360px;
        }
        .global-search input{
            width: 100%;
            border:1px solid var(--c-border);
            background:#fff;
            padding: 9px 12px;
            border-radius: 999px;
            transition: border-color .12s ease;
        }
        .global-search input::placeholder{color: var(--c-muted)}
        .global-search input:focus{
            outline: 3px solid var(--c-focus);
            outline-offset: 2px;
            border-color: rgba(47, 126, 166, .45);
        }

        .sidebar{
            grid-area: sidebar;
            background: var(--c-sidebar);
            border-right: 1px solid var(--c-border);
            padding: 10px 8px;
            overflow:auto;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:10px;
            padding: 10px 10px;
            margin-bottom: 8px;
        }
        .brand-mark{
            height:34px;width:34px;
            border-radius: 50%;
            background: var(--c-primary);
            display:inline-flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            font-weight:700;
            letter-spacing:.5px;
        }
        .brand-name{font-weight:700}
        .brand-sub{font-size:12px;color:var(--c-muted)}

        .nav{
            display:flex;
            flex-direction:column;
            gap:4px;
            padding: 0 6px;
        }

        .nav-item{
            display:flex;
            align-items:center;
            gap:10px;
            padding: 10px 10px;
            border-radius: 8px;
            color: var(--c-text);
            font-size: 14px;
        }
        .nav-item:hover{background:#eef4f7}
        .nav-item.active{
            background: rgba(47, 126, 166, .12);
            border: 1px solid rgba(47, 126, 166, .22);
        }
        .nav-item.disabled{
            opacity: .55;
            cursor: default;
        }
        .nav-item.disabled:hover{background:transparent}

        .nav-icon{
            height:18px;width:18px;
            border-radius: 4px;
            background: rgba(47, 126, 166, .18);
            border:1px solid rgba(47, 126, 166, .22);
            flex:0 0 auto;
        }
        .nav-label{white-space:nowrap}

        .main{
            grid-area: main;
            padding: 0;
            overflow:auto;
        }

        .page{
            padding: 18px;
        }

        .split-3{
            display:grid;
            grid-template-columns: 280px 1fr 420px;
            gap: 12px;
            align-items: stretch;
            min-height: calc(100vh - var(--topbar-h));
            padding: 12px;
        }
        .col{
            background: var(--c-surface);
            border: 1px solid var(--c-border);
            border-radius: 10px;
            overflow:hidden;
            min-width: 0;
        }
        .col-head{
            padding: 12px;
            border-bottom: 1px solid var(--c-border);
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap: 10px;
            background: #fbfcfd;
        }
        .col-body{padding: 12px;}
        .list{padding: 0; margin: 0; list-style: none;}
        .list-item{
            padding: 10px 12px;
            border-bottom: 1px solid var(--c-border);
            cursor: pointer;
        }
        .list-item:hover{background:#f6f9fb}
        .list-item.active{background: rgba(47, 126, 166, .10)}

        .key{font-weight:800; font-size: 12px; letter-spacing: .2px; color: var(--c-muted)}
        .summary{font-weight:700; margin-top: 2px;}
        .meta{display:flex; gap:10px; flex-wrap:wrap; margin-top: 6px; font-size: 12px; color: var(--c-muted)}
        .chip{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding: 4px 10px;
            border-radius: 999px;
            border:1px solid var(--c-border);
            background: #fff;
            font-weight: 700;
            font-size: 12px;
        }
        .chip.primary{border-color: rgba(47, 126, 166, .35); background: rgba(47, 126, 166, .08)}
        .chip.bad{border-style: dashed}
        .chip.good{border-style: solid}

        .chip.sla-ok{border-color: rgba(22, 163, 74, .35); background: rgba(22, 163, 74, .10); color: #14532d}
        .chip.sla-warn{border-color: rgba(245, 158, 11, .35); background: rgba(245, 158, 11, .12); color: #7c2d12}
        .chip.sla-bad{border-color: rgba(220, 38, 38, .35); background: rgba(220, 38, 38, .10); color: #7f1d1d}

        .field{
            display:flex;
            flex-direction:column;
            gap:6px;
            margin-bottom: 10px;
        }
        .field label{font-size: 12px; color: var(--c-muted); font-weight: 700;}
        .field select,.field textarea,.field input{
            border:1px solid var(--c-border);
            border-radius: 8px;
            padding: 8px 10px;
            background: #fff;
        }
        .field input[type="search"]{
            border-radius: 999px;
            padding: 9px 12px;
        }
        .field textarea{min-height: 90px; resize: vertical;}

        @media (max-width: 1200px){
            .split-3{grid-template-columns: 260px 1fr 360px;}
        }

        .panel{
            background: var(--c-surface);
            border: 1px solid var(--c-border);
            border-radius: 10px;
            overflow:hidden;
        }

        .page-head{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-bottom: 12px;
        }
        .h1{font-size: 28px;font-weight:700;letter-spacing:.2px}

        .toolbar{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            padding: 12px;
            border-bottom: 1px solid var(--c-border);
            background: #fbfcfd;
        }

        .btn{
            border:1px solid var(--c-border);
            background: var(--c-surface);
            padding: 8px 12px;
            border-radius: 8px;
            font-weight:600;
            color: var(--c-text);
        }
        .btn.primary{
            border-color: rgba(47, 126, 166, .35);
            background: var(--c-primary);
            color:#fff;
        }
        .btn:focus,.input:focus{outline:3px solid var(--c-focus);outline-offset:2px}

        .input{
            border:1px solid var(--c-border);
            background: #fff;
            padding: 8px 10px;
            border-radius: 8px;
            min-width: 240px;
        }

        .dropdown{position: relative;}
        .dropdown-btn{
            display:inline-flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            border:1px solid var(--c-border);
            background:#fff;
            border-radius: 999px;
            padding: 9px 12px;
            min-width: 240px;
            cursor: pointer;
        }
        .dropdown-btn:focus{outline:3px solid var(--c-focus);outline-offset:2px}
        .dropdown-btn .dd-label{white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width: 220px;}
        .dropdown-btn .dd-caret{color: var(--c-muted); font-weight:900;}
        .dropdown-menu{
            position:absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 320px;
            max-height: 260px;
            overflow:auto;
            background: var(--c-surface);
            border: 1px solid var(--c-border);
            border-radius: 12px;
            box-shadow: 0 12px 26px rgba(15, 23, 42, .10);
            padding: 6px;
            z-index: 60;
        }
        .dropdown-item{
            width:100%;
            text-align:left;
            border:0;
            background: transparent;
            padding: 10px 10px;
            border-radius: 10px;
            cursor:pointer;
            color: var(--c-text);
            font-weight: 600;
        }
        .dropdown-item:hover{background:#f6f9fb}
        .dropdown-item[aria-selected="true"]{
            background: rgba(47, 126, 166, .12);
            border: 1px solid rgba(47, 126, 166, .22);
        }

        table{width:100%;border-collapse:collapse;font-size: 13px}
        thead th{
            text-align:left;
            font-weight:700;
            padding: 10px 10px;
            background: var(--c-primary-2);
            color:#fff;
            border-bottom: 1px solid rgba(255,255,255,.15);
            white-space:nowrap;
        }
        tbody td{
            padding: 10px 10px;
            border-bottom: 1px solid var(--c-border);
            vertical-align: top;
        }
        tbody tr:nth-child(even){background:#fafbfc}

        .table-wrap{overflow:auto}

        .muted{color:var(--c-muted)}
        .badge{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding: 3px 8px;
            border-radius:999px;
            border:1px solid var(--c-border);
            background:#fff;
            font-weight:600;
            font-size:12px;
        }
        .badge.open{border-color: rgba(47,126,166,.35)}

        .sidebar-overlay{display:none}

        /* Collapsed sidebar */
        body.sidebar-collapsed .app{grid-template-columns: var(--sidebar-w-collapsed) 1fr;}
        body.sidebar-collapsed .brand-name,
        body.sidebar-collapsed .brand-sub,
        body.sidebar-collapsed .nav-label{display:none}

        /* Mobile */
        @media (max-width: 960px){
            .app{grid-template-columns: 1fr; grid-template-areas: "topbar" "main";}
            .split-3{grid-template-columns: 1fr;}
            .sidebar{
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: var(--sidebar-w);
                z-index: 50;
                transform: translateX(-100%);
                transition: transform .18s ease;
            }
            body.sidebar-open .sidebar{transform: translateX(0)}
            .sidebar-overlay{
                display:none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.35);
                z-index: 40;
            }
            body.sidebar-open .sidebar-overlay{display:block}
        }

    </style>
</head>
<body>
<div class="sidebar-overlay" data-sidebar-overlay></div>
<div class="app">
    <aside class="sidebar" aria-label="Menú">
        <div class="brand">
            <div class="brand-mark">M</div>
            <div>
                <div class="brand-name">{{ config('app.name') }}</div>
                <div class="brand-sub">Monitoreo de casos</div>
            </div>
        </div>

        @php
            $current = request()->route()?->getName();
            $isActive = fn (string $name) => $current === $name;
        @endphp

        <nav class="nav">
            <a class="nav-item {{ $isActive('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">
                <span class="nav-icon"></span>
                <span class="nav-label">Inicio</span>
            </a>

            <a class="nav-item {{ $isActive('casos.index') ? 'active' : '' }}" href="{{ route('casos.index') }}">
                <span class="nav-icon"></span>
                <span class="nav-label">Casos</span>
            </a>

            <a class="nav-item {{ $isActive('analisis.datos') ? 'active' : '' }}" href="{{ route('analisis.datos') }}">
                <span class="nav-icon"></span>
                <span class="nav-label">Análisis de datos</span>
            </a>
            <a class="nav-item {{ $isActive('reportes.gerencia') ? 'active' : '' }}" href="{{ route('reportes.gerencia') }}">
                <span class="nav-icon"></span>
                <span class="nav-label">Reporte gerencia</span>
            </a>
            <a class="nav-item {{ $isActive('analisis.casos') ? 'active' : '' }}" href="{{ route('analisis.casos') }}">
                <span class="nav-icon"></span>
                <span class="nav-label">Análisis casos</span>
            </a>

            <a class="nav-item {{ $isActive('alertas.index') ? 'active' : '' }}" href="{{ route('alertas.index') }}">
                <span class="nav-icon"></span>
                <span class="nav-label">Alertas</span>
            </a>
        </nav>
    </aside>

    <header class="topbar">
        <div class="topbar-left">
            <button class="icon-btn" type="button" data-sidebar-toggle aria-label="Abrir/cerrar menú">
                ☰
            </button>
            <div class="topbar-title">@yield('topbar', 'Casos')</div>
        </div>
        <div class="topbar-right">
            <div class="global-search" aria-label="Búsqueda">
                <input type="search" placeholder="Buscar casos…" />
            </div>
            <div class="pill">{{ auth()->user()->name ?? 'Usuario' }}</div>
        </div>
    </header>

    <main class="main">
        @yield('content')
    </main>
</div>

<script>
(function () {
    const body = document.body;
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const overlay = document.querySelector('[data-sidebar-overlay]');

    function isMobile() {
        return window.matchMedia('(max-width: 960px)').matches;
    }

    function openMobileSidebar() {
        body.classList.add('sidebar-open');
    }

    function closeMobileSidebar() {
        body.classList.remove('sidebar-open');
    }

    toggle?.addEventListener('click', function () {
        if (isMobile()) {
            if (body.classList.contains('sidebar-open')) closeMobileSidebar();
            else openMobileSidebar();
            return;
        }

        body.classList.toggle('sidebar-collapsed');
    });

    overlay?.addEventListener('click', closeMobileSidebar);

    window.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeMobileSidebar();
    });
})();
</script>
</body>
</html>
