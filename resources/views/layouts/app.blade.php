<!doctype html>
<html lang="kk" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Qalqan') — психологиялық тұрақтылықты бағалау</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --q-accent: #a9e34b; --q-accent-2: #66a80f; }
        body { background: #0f120e; min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1; }
        .navbar { background: #161b14 !important; border-bottom: 1px solid #2a3326; }
        .brand-logo { font-weight: 800; letter-spacing: .5px; }
        .brand-logo span { color: var(--q-accent); }
        .btn-accent { background: var(--q-accent); color: #10140c; font-weight: 600; border: 0; }
        .btn-accent:hover { background: #94d82d; color: #10140c; }
        .card { background: #171c15; border-color: #2a3326; }
        .hover-card { transition: border-color .15s, transform .15s; }
        .hover-card:hover { border-color: var(--q-accent); transform: translateY(-2px); }
        .hero { background: radial-gradient(circle at 15% 20%, rgba(169,227,75,.18), transparent 50%),
                radial-gradient(circle at 85% 0%, rgba(102,168,15,.18), transparent 45%), #161b14;
                border: 1px solid #2a3326; border-radius: 1rem; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; display: inline-flex; align-items: center;
                  justify-content: center; background: #2b3a1f; color: var(--q-accent); font-weight: 700; font-size: .8rem; }
        .avatar-lg { width: 120px; height: 120px; font-size: 2.4rem; }
        .cover { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; border-radius: .5rem; }
        .likert .btn { min-width: 4.5rem; }
        .admin-sidebar .nav-link { color: #b3bcab; border-radius: .5rem; }
        .admin-sidebar .nav-link.active, .admin-sidebar .nav-link:hover { background: #222b1e; color: #fff; }
        .stat-card .value { font-size: 1.6rem; font-weight: 700; }
        .table { --bs-table-bg: transparent; }
        .material-body p { margin-bottom: .9rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand brand-logo" href="{{ route('home') }}"><i class="bi bi-shield-shaded"></i> Qal<span>qan</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            @auth
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('tests.*') ? 'active' : '' }}" href="{{ route('tests.index') }}"><i class="bi bi-ui-checks"></i> Сауалнамалар</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('results.*') ? 'active' : '' }}" href="{{ route('results.index') }}"><i class="bi bi-graph-up"></i> Нәтижелерім</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('materials.*') ? 'active' : '' }}" href="{{ route('materials.index') }}"><i class="bi bi-collection"></i> Материалдар</a></li>
            </ul>
            @endauth
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                @auth
                    @can('admin')
                        <li class="nav-item"><a class="nav-link text-warning" href="{{ route('admin.dashboard') }}"><i class="bi bi-clipboard2-pulse"></i> Психолог панелі</a></li>
                    @endcan
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            @include('partials.avatar', ['user' => auth()->user()]) {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person-badge"></i> Профиль</a></li>
                            <li><a class="dropdown-item" href="{{ route('results.index') }}"><i class="bi bi-graph-up"></i> Нәтижелерім</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Шығу</button></form></li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Кіру</a></li>
                    <li class="nav-item"><a class="btn btn-accent btn-sm" href="{{ route('register') }}">Тіркелу</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
<main class="py-4">
    <div class="@yield('container', 'container')">
        @include('partials.flash')
        @yield('content')
    </div>
</main>
<footer class="border-top border-secondary-subtle py-3 text-center text-secondary small">
    Qalqan © {{ date('Y') }} — оқу прототипі. Нәтижелер медициналық диагноз емес, тек скрининг.
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
