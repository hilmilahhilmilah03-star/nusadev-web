<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NusaDev') — Micro-Job Lokal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563EB;
            --primary-soft: #EFF6FF;
            --primary-hover: #1D4ED8;
            --bg: #F8FAFC;
            --card: #FFFFFF;
            --border: #E2E8F0;
            --text: #0F172A;
            --muted: #64748B;
            --success-bg: #ECFDF5;
            --success-text: #047857;
            --warn-bg: #FFFBEB;
            --warn-text: #B45309;
            --danger-bg: #FEF2F2;
            --danger-text: #B91C1C;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
            font-size: 14px;
        }
        .sidebar {
            width: 248px;
            background: var(--card);
            border-right: 1px solid var(--border);
            padding: 20px 14px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        .brand {
            padding: 4px 10px 18px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 16px;
        }
        .brand-name { font-size: 18px; font-weight: 700; color: var(--primary); }
        .brand-sub { font-size: 11px; color: var(--muted); margin-top: 2px; }
        .menu-label {
            font-size: 11px;
            font-weight: 600;
            color: #94A3B8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 8px 12px 6px;
        }
        .nav-link {
            display: block;
            padding: 10px 12px;
            border-radius: 8px;
            color: #334155;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 4px;
            transition: background 0.15s, color 0.15s;
        }
        .nav-link:hover { background: var(--bg); color: var(--text); }
        .nav-link.active { background: var(--primary-soft); color: var(--primary); font-weight: 600; }
        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 14px;
        }
        .user-box { padding: 0 10px 10px; }
        .user-name { font-weight: 600; font-size: 13px; color: var(--text); }
        .user-role {
            display: inline-block;
            margin-top: 4px;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 600;
        }
        .main-wrap { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: 14px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-title { font-size: 18px; font-weight: 700; }
        .content { padding: 24px 28px; max-width: 1200px; width: 100%; }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-weight: 500;
        }
        .alert-success { background: var(--success-bg); color: var(--success-text); border: 1px solid #A7F3D0; }
        .alert-error { background: var(--danger-bg); color: var(--danger-text); border: 1px solid #FECACA; }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-primary { background: #3B82F6; color: #FFFFFF; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-soft-gray { background: #F1F5F9; color: #334155; border-color: var(--border); width: 100%; }
        .btn-soft-gray:hover { background: #E2E8F0; }
        .btn-soft-danger { background: var(--danger-bg); color: var(--danger-text); border-color: #FECACA; width: 100%; }
        .btn-soft-danger:hover { background: #FEE2E2; }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-blue { background: var(--primary-soft); color: var(--primary); }
        .badge-amber { background: var(--warn-bg); color: var(--warn-text); }
        .badge-green { background: var(--success-bg); color: var(--success-text); }
        .badge-red { background: var(--danger-bg); color: var(--danger-text); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid var(--border); font-size: 13px; }
        th { background: #F8FAFC; color: var(--muted); font-weight: 600; font-size: 12px; }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }
        .kpi-label { font-size: 12px; color: var(--muted); font-weight: 500; }
        .kpi-val { font-size: 24px; font-weight: 700; margin-top: 8px; color: var(--text); }
        @media (max-width: 980px) {
            .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-name">NusaDev</div>
            <div class="brand-sub">Portal Micro-Job & Freelance Lokal</div>
        </div>

        <div class="menu-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

        @if(auth()->user()->isAdmin())
            <div class="menu-label">Master Data</div>
            <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">Master Kategori</a>
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">Master Pengguna</a>
        @endif

            <div class="menu-label">Operasional</div>
        <a href="{{ route('lowongan.index') }}" class="nav-link {{ request()->routeIs('lowongan.*') ? 'active' : '' }}">Daftar Lowongan</a>
        @if(auth()->user()->role === 'pemberi_kerja')
            <a href="{{ route('lamaran.riwayat') }}" class="nav-link {{ request()->routeIs('lamaran.riwayat') ? 'active' : '' }}">Pelamar Masuk</a>
        @else
            <a href="{{ route('lamaran.create') }}" class="nav-link {{ request()->routeIs('lamaran.create') ? 'active' : '' }}">Transaksi Lamaran</a>
            <a href="{{ route('lamaran.riwayat') }}" class="nav-link {{ request()->routeIs('lamaran.riwayat') ? 'active' : '' }}">Riwayat Lamaran</a>
        @endif

        <div class="sidebar-footer">
            <div class="user-box">
                <div class="user-name">{{ auth()->user()->nama_lengkap }}</div>
                <span class="user-role">{{ str_replace('_', ' ', ucfirst(auth()->user()->role)) }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-soft-danger">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="main-wrap">
        <header class="topbar">
            <div class="page-title">@yield('title', 'Dashboard')</div>
            <div style="font-size: 13px; color: var(--muted);">db_microjob_lokal</div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>