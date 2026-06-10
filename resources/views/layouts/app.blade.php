<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dao Kasir Surgawi')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --primary-light: #60a5fa;
            --primary-bg: #eff6ff;
            --secondary: #ffffff;
            --bg-light: #f0f9ff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --shadow-sm: 0 2px 8px rgba(37,99,235,0.06);
            --shadow-md: 0 8px 24px rgba(37,99,235,0.12);
            --radius: 14px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:var(--bg-light); color:var(--text-dark); min-height:100vh; }
        .sidebar { position:fixed; top:0; left:0; width:260px; height:100vh; background:var(--secondary); z-index:1000; transition:transform 0.3s; overflow-y:auto; border-right:1px solid var(--border-color); }
        .sidebar-brand { padding:1.5rem; border-bottom:1px solid var(--border-color); display:flex; align-items:center; gap:12px; }
        .sidebar-brand .brand-icon { width:44px; height:44px; background:linear-gradient(135deg,var(--primary),var(--primary-light)); color:white; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; }
        .sidebar-brand h4 { font-weight:700; font-size:1.1rem; color:var(--primary); margin:0; }
        .sidebar-brand small { color:var(--text-muted); font-size:0.75rem; display:block; }
        .sidebar-menu { padding:1rem 0.75rem; }
        .sidebar-menu a { display:flex; align-items:center; gap:12px; padding:0.85rem 1.2rem; color:var(--text-muted); text-decoration:none; transition:all 0.25s; font-size:0.9rem; font-weight:500; border-radius:10px; margin-bottom:4px; }
        .sidebar-menu a:hover, .sidebar-menu a.active { color:var(--primary); background:var(--primary-bg); font-weight:600; }
        .sidebar-menu a i { width:20px; text-align:center; }
        .main-content { margin-left:260px; min-height:100vh; transition:margin-left 0.3s; }
        .top-navbar { background:rgba(255,255,255,0.85); backdrop-filter:blur(12px); padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:100; border-bottom:1px solid var(--border-color); }
        .top-navbar .page-title { font-weight:600; font-size:1.1rem; }
        .user-info { display:flex; align-items:center; gap:12px; }
        .user-avatar { width:40px; height:40px; border-radius:50%; background:var(--primary-bg); color:var(--primary); border:2px solid var(--primary-light); display:flex; align-items:center; justify-content:center; font-weight:700; }
        .content-area { padding:2rem; }
        .card-custom { background:var(--secondary); border-radius:var(--radius); border:1px solid var(--border-color); box-shadow:var(--shadow-sm); transition:all 0.3s; }
        .card-custom:hover { box-shadow:var(--shadow-md); border-color:var(--primary-light); }
        .card-custom .card-body { padding:1.5rem; }
        .stat-card { display:flex; align-items:center; gap:1rem; }
        .stat-icon { width:54px; height:54px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; }
        .stat-icon.primary { background:var(--primary-bg); color:var(--primary); }
        .stat-icon.success { background:#dcfce7; color:#16a34a; }
        .stat-icon.info { background:#e0f2fe; color:#0284c7; }
        .stat-icon.warning { background:#fef3c7; color:#d97706; }
        .stat-content h3 { font-size:1.5rem; font-weight:700; margin:0; }
        .stat-content p { margin:0; font-size:0.85rem; color:var(--text-muted); }
        .btn-primary-custom { background:var(--primary); border:none; color:white; padding:0.65rem 1.3rem; border-radius:10px; font-weight:500; transition:all 0.25s; }
        .btn-primary-custom:hover { background:var(--primary-dark); color:white; transform:translateY(-2px); box-shadow:0 6px 20px rgba(37,99,235,0.35); }
        .table-custom { width:100%; border-collapse:separate; border-spacing:0; }
        .table-custom thead th { background:var(--primary-bg); padding:1rem; font-weight:600; font-size:0.78rem; text-transform:uppercase; letter-spacing:0.5px; color:var(--primary); border-bottom:2px solid var(--border-color); }
        .table-custom tbody td { padding:0.95rem 1rem; border-bottom:1px solid var(--border-color); font-size:0.9rem; background:var(--secondary); }
        .table-custom tbody tr:hover td { background:var(--primary-bg); }
        .sidebar-toggle { display:none; background:var(--primary-bg); border:1px solid var(--border-color); font-size:1.3rem; color:var(--primary); cursor:pointer; width:40px; height:40px; border-radius:10px; }
        .badge-role { padding:0.35rem 0.85rem; border-radius:20px; font-size:0.75rem; font-weight:600; }
        .badge-admin { background:var(--primary-bg); color:var(--primary); }
        .badge-kasir { background:#f0fdf4; color:#16a34a; }
        .alert-custom { border-radius:10px; border:none; padding:1rem 1.25rem; }
        .form-control:focus, .form-select:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(59,130,246,0.15); }
        .form-label { font-weight:500; font-size:0.875rem; margin-bottom:0.4rem; }
        @media (max-width:991px) { .sidebar { transform:translateX(-100%); } .sidebar.show { transform:translateX(0); } .main-content { margin-left:0; } .sidebar-toggle { display:flex; align-items:center; justify-content:center; } .content-area { padding:1rem; } }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="fa-solid fa-shop"></i></div>
            <div>
                <h4>DaoKasir Surgawi</h4>
                <small>Melayani Para Dao Agung</small>
            </div>
        </div>
        <nav class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i> Kategori
                </a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> Produk
                </a>
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Kelola Kasir
                </a>
            @else
                <a href="{{ route('pos') }}" class="{{ request()->routeIs('pos') ? 'active' : '' }}">
                    <i class="fas fa-cash-register"></i> Kasir (POS)
                </a>
            @endif
            <a href="{{ route('transactions.history') }}" class="{{ request()->routeIs('transactions.history') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i> Riwayat Transaksi
            </a>
        </nav>
    </aside>

    <div class="main-content">
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <span class="page-title">@yield('page-title', 'Dashboard')</span>
            </div>
            <div class="user-info">
                <div class="text-end d-none d-md-block">
                    <div style="font-weight:600; font-size:0.875rem;">{{ auth()->user()->name }}</div>
                    <span class="badge-role badge-{{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" style="width:40px;height:40px;">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </header>

        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-custom d-flex align-items-center gap-2">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-custom d-flex align-items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => document.getElementById('sidebar').classList.toggle('show'));
    </script>
    @stack('scripts')
</body>
</html>