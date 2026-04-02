<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'قائمة المهام') — TodoList</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6C63FF;
            --primary-dark: #5a52d5;
            --success-c: #43D9A2;
            --warning-c: #FFB830;
            --danger-c: #FF5C5C;
            --bg: #F4F6FB;
            --card-bg: #FFFFFF;
            --text: #1E2235;
            --text-muted: #8A94A6;
            --border: #E8ECF4;
            --radius: 14px;
            --shadow: 0 4px 24px rgba(108,99,255,.08);
        }
        * { box-sizing: border-box; }
        body { font-family: 'Cairo', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; margin: 0; }

        /* Navbar */
        .navbar { background: var(--card-bg) !important; border-bottom: 1px solid var(--border); box-shadow: 0 2px 12px rgba(0,0,0,.04); }
        .navbar-brand { font-weight: 800; font-size: 1.3rem; color: var(--primary) !important; text-decoration: none; }
        .nav-link { font-weight: 600; color: var(--text-muted) !important; transition: color .2s; }
        .nav-link:hover, .nav-link.active { color: var(--primary) !important; }
        .btn-logout { background: none; border: 1.5px solid var(--border); color: var(--text-muted); font-weight: 600; font-family: 'Cairo', sans-serif; border-radius: 8px; padding: 6px 18px; cursor: pointer; transition: all .2s; }
        .btn-logout:hover { background: var(--danger-c); border-color: var(--danger-c); color: #fff; }

        /* Cards */
        .card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); }

        /* Stat Cards */
        .stat-card { border-radius: var(--radius); padding: 20px 24px; color: #fff; position: relative; overflow: hidden; }
        .stat-card::after { content: ''; position: absolute; width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,.12); bottom: -20px; left: -20px; }
        .stat-num { font-size: 2.4rem; font-weight: 800; line-height: 1; }
        .stat-label { font-size: .88rem; opacity: .9; margin-top: 4px; }
        .stat-icon { font-size: 2rem; opacity: .5; position: absolute; top: 16px; left: 20px; }
        .stat-all       { background: linear-gradient(135deg, #6C63FF, #a78bfa); }
        .stat-pending   { background: linear-gradient(135deg, #FFB830, #fbbf24); }
        .stat-progress  { background: linear-gradient(135deg, #38BDF8, #60a5fa); }
        .stat-completed { background: linear-gradient(135deg, #43D9A2, #34d399); }

        /* Badges */
        .badge-status, .badge-priority { font-size: .75rem; font-weight: 700; padding: 5px 12px; border-radius: 50px; display: inline-block; }
        .badge-pending     { background: #FFF3CD; color: #856404; }
        .badge-in_progress { background: #CFE2FF; color: #084298; }
        .badge-completed   { background: #D1FAE5; color: #065F46; }
        .badge-low    { background: #D1FAE5; color: #065F46; }
        .badge-medium { background: #FEF3C7; color: #92400E; }
        .badge-high   { background: #FEE2E2; color: #991B1B; }

        /* Task Card */
        .task-card { border-radius: var(--radius); border: 1px solid var(--border); background: var(--card-bg); padding: 18px 20px; transition: transform .2s, box-shadow .2s; display: flex; gap: 14px; align-items: flex-start; }
        .task-card:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(108,99,255,.12); }
        .task-card.completed-task { opacity: .7; }
        .task-title { font-weight: 700; font-size: 1rem; color: var(--text); margin-bottom: 4px; }
        .completed-task .task-title { text-decoration: line-through; color: var(--text-muted); }
        .task-desc { font-size: .85rem; color: var(--text-muted); line-height: 1.5; }
        .task-meta { font-size: .78rem; color: var(--text-muted); margin-top: 10px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .task-actions { display: flex; gap: 6px; }

        /* Priority Bar */
        .priority-bar { width: 4px; border-radius: 4px; flex-shrink: 0; align-self: stretch; min-height: 60px; }
        .priority-bar.high   { background: var(--danger-c); }
        .priority-bar.medium { background: var(--warning-c); }
        .priority-bar.low    { background: var(--success-c); }

        /* Buttons */
        .btn-primary-custom { background: var(--primary); border: none; color: #fff; border-radius: 10px; font-weight: 700; font-family: 'Cairo', sans-serif; padding: 10px 24px; transition: all .2s; text-decoration: none; display: inline-block; }
        .btn-primary-custom:hover { background: var(--primary-dark); color: #fff; transform: translateY(-1px); }
        .btn-icon { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; border: 1.5px solid var(--border); color: var(--text-muted); background: transparent; transition: all .2s; font-size: .9rem; text-decoration: none; cursor: pointer; }
        .btn-icon:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        .btn-icon.danger:hover { background: var(--danger-c); border-color: var(--danger-c); color: #fff; }

        /* Forms */
        .form-control, .form-select { border-radius: 10px; border: 1.5px solid var(--border); padding: 10px 14px; font-family: 'Cairo', sans-serif; transition: border-color .2s, box-shadow .2s; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(108,99,255,.12); }
        .form-label { font-weight: 600; font-size: .9rem; color: var(--text); margin-bottom: 6px; }

        /* Auth */
        .auth-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; background: linear-gradient(135deg, rgba(108,99,255,.08), rgba(255,101,132,.06)); }
        .auth-card { width: 100%; max-width: 440px; border-radius: 20px; padding: 40px 36px; }
        .auth-logo { font-size: 2rem; font-weight: 800; color: var(--primary); text-align: center; margin-bottom: 6px; }
        .auth-subtitle { color: var(--text-muted); text-align: center; margin-bottom: 28px; font-size: .9rem; }

        /* Filter */
        .filter-bar { background: var(--card-bg); border-radius: var(--radius); padding: 16px 20px; border: 1px solid var(--border); }

        /* Empty */
        .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 4rem; opacity: .3; display: block; margin-bottom: 16px; }

        /* Alerts */
        .alert { border-radius: 10px; border: none; font-weight: 600; font-size: .9rem; }
        .alert-success { background: #D1FAE5; color: #065F46; }
        .alert-danger  { background: #FEE2E2; color: #991B1B; }

        /* Pagination */
        .pagination .page-link { border-radius: 8px; border: 1.5px solid var(--border); color: var(--primary); font-weight: 600; margin: 0 2px; font-family: 'Cairo', sans-serif; }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
    </style>
</head>
<body>

@auth
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('tasks.index') }}">
            <i class="bi bi-check2-square me-2"></i>TodoList
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}" href="{{ route('tasks.index') }}">
                        <i class="bi bi-list-task me-1"></i>مهامي
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}" href="{{ route('tasks.create') }}">
                        <i class="bi bi-plus-circle me-1"></i>مهمة جديدة
                    </a>
                </li>
                <li class="nav-item ms-2 d-flex align-items-center gap-2">
                    <span class="text-muted small fw-bold">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="bi bi-box-arrow-right me-1"></i>خروج
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
@endauth

@if(session('success') || session('error'))
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>
@endif

@auth
    <main class="container py-4">@yield('content')</main>
@else
    @yield('content')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => bootstrap.Alert.getOrCreateInstance(el).close());
    }, 4000);
</script>
</body>
</html>