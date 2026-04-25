<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion Patrimoine Mobilier') — MINEPAT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-w: 260px;
            --green-dark: #004d2c;
            --green-mid:  #006b3c;
            --green-light:#00923f;
            --red:        #ce1126;
            --gold:       #fcd116;
            --text:       #1a2332;
            --muted:      #6b7a8f;
            --border:     #e2e8f0;
            --bg:         #f5f7fa;
            --white:      #ffffff;
            --radius:     10px;
            --shadow:     0 2px 12px rgba(0,0,0,.08);
        }
        * { box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--text); margin: 0; }

        /* SIDEBAR */
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-w);
            background: var(--green-dark); color: #fff; display: flex; flex-direction: column;
            z-index: 1000; transition: transform .3s;
        }
        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-brand h5 { font-weight: 700; font-size: .9rem; margin: 0; line-height: 1.4; }
        .sidebar-brand small { color: var(--gold); font-size: .7rem; font-family: 'JetBrains Mono', monospace; }
        .sidebar-badge {
            display: inline-block; background: var(--red); color: #fff;
            font-size: .6rem; padding: 2px 6px; border-radius: 20px; margin-bottom: 4px;
        }
        .sidebar-nav { flex: 1; overflow-y: auto; padding: 12px 0; }
        .nav-section { padding: 6px 20px 2px; font-size: .65rem; letter-spacing: .08em;
            text-transform: uppercase; color: rgba(255,255,255,.4); font-weight: 600; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 10px; padding: 10px 20px;
            color: rgba(255,255,255,.8); text-decoration: none; font-size: .87rem;
            transition: all .2s; border-left: 3px solid transparent;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,.08); color: #fff;
            border-left-color: var(--gold);
        }
        .sidebar-nav a i { font-size: 1rem; width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 14px 20px; border-top: 1px solid rgba(255,255,255,.1);
            font-size: .8rem; color: rgba(255,255,255,.6);
        }
        .sidebar-footer strong { color: #fff; display: block; }

        /* MAIN */
        .main-wrap { margin-left: var(--sidebar-w); min-height: 100vh; }
        .topbar {
            background: var(--white); border-bottom: 1px solid var(--border);
            padding: 12px 28px; display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100; box-shadow: var(--shadow);
        }
        .topbar-title { font-weight: 600; font-size: 1.05rem; color: var(--text); }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .role-badge {
            font-size: .72rem; font-weight: 600; padding: 3px 10px; border-radius: 20px;
            background: var(--green-light); color: #fff; font-family: 'JetBrains Mono', monospace;
        }
        .content-area { padding: 28px; }

        /* CARDS */
        .card { border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); }
        .card-header { background: var(--white); border-bottom: 1px solid var(--border); font-weight: 600; }
        .stat-card { border-radius: var(--radius); padding: 20px; color: #fff; }
        .stat-card .number { font-size: 2rem; font-weight: 700; line-height: 1; }
        .stat-card .label  { font-size: .8rem; opacity: .85; margin-top: 4px; }
        .stat-card .icon   { font-size: 2rem; opacity: .3; }

        /* TABLES */
        .table { font-size: .88rem; }
        .table th { font-weight: 600; font-size: .78rem; text-transform: uppercase;
            letter-spacing: .04em; color: var(--muted); border-top: none; }
        .table-hover tbody tr:hover { background: #f0faf5; }

        /* BADGES état */
        .badge-fonctionnel  { background: #d1fae5; color: #065f46; }
        .badge-defectueux   { background: #fef3c7; color: #92400e; }
        .badge-irrecuperable{ background: #fee2e2; color: #991b1b; }
        .badge-affecte      { background: #dbeafe; color: #1e40af; }
        .badge-non-affecte  { background: #f3f4f6; color: #374151; }
        .badge-en-reparation{ background: #fef3c7; color: #92400e; }
        .badge-sorti        { background: #e5e7eb; color: #6b7280; }

        /* FORMS */
        .form-label { font-weight: 500; font-size: .87rem; }
        .form-control, .form-select { border-radius: 7px; border: 1.5px solid var(--border); font-size: .9rem; }
        .form-control:focus, .form-select:focus { border-color: var(--green-light); box-shadow: 0 0 0 3px rgba(0,146,63,.12); }
        .btn-primary { background: var(--green-mid); border-color: var(--green-mid); }
        .btn-primary:hover { background: var(--green-dark); border-color: var(--green-dark); }
        .btn-danger { background: var(--red); border-color: var(--red); }

        /* ALERTS */
        .alert { border-radius: var(--radius); border: none; font-size: .88rem; }

        /* Pagination */
        .pagination .page-link { color: var(--green-mid); }
        .pagination .page-item.active .page-link { background: var(--green-mid); border-color: var(--green-mid); }

        code, .mono { font-family: 'JetBrains Mono', monospace; font-size: .82rem; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-wrap { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

@auth
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-badge">MINEPAT</div>
        <h5>Gestion du<br>Patrimoine Mobilier</h5>
        <small>v1.0.0</small>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Principal</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>

        <div class="nav-section">Matériels</div>
        <a href="{{ route('materiels.index') }}" class="{{ request()->routeIs('materiels.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Liste des matériels
        </a>
        @if(auth()->user()->isCM())
        <a href="{{ route('materiels.create') }}">
            <i class="bi bi-plus-circle"></i> Ajouter matériel
        </a>
        @endif
        <a href="{{ route('materiels.inventaire') }}">
            <i class="bi bi-clipboard-data"></i> Inventaire par service
        </a>
        <a href="{{ route('affectations.index') }}" class="{{ request()->routeIs('affectations.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Détenteurs / Affectations
        </a>

        <div class="nav-section">Interventions</div>
        <a href="{{ route('interventions.index') }}" class="{{ request()->routeIs('interventions.*') ? 'active' : '' }}">
            <i class="bi bi-tools"></i> Interventions
        </a>
        @if(auth()->user()->isSDM() || auth()->user()->isCM())
        <a href="{{ route('interventions.create') }}">
            <i class="bi bi-plus-circle"></i> Nouvelle intervention
        </a>
        @endif

        <div class="nav-section">Demandes</div>
        <a href="{{ route('demandes.index') }}" class="{{ request()->routeIs('demandes.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Demandes
        </a>
        <a href="{{ route('demandes.create') }}">
            <i class="bi bi-plus-circle"></i> Nouvelle demande
        </a>
    </nav>
    <div class="sidebar-footer">
        <strong>{{ auth()->user()->name }}</strong>
        <span>{{ auth()->user()->role_utilisateur }}</span>
        <form action="{{ route('logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

<div class="main-wrap">
    <div class="topbar">
        <span class="topbar-title">@yield('page-title', 'Tableau de bord')</span>
        <div class="topbar-right">
            <span class="role-badge">{{ auth()->user()->role_utilisateur }}</span>
            <span class="text-muted" style="font-size:.82rem">{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>
@else
    @yield('content')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
