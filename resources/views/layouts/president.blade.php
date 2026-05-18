<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Chủ nhiệm CLB') – @yield('club-name', '')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary:#1d4ed8; --primary-dark:#1e3a8a; --primary-light:#2563eb;
            --primary-pale:#eff6ff; --primary-border:#bfdbfe;
            --accent:#1d4ed8;
            --success:#16a34a; --warning:#d97706; --danger:#dc2626;
            --sidebar-width:270px;
            --border:#e2e8f0; --bg:#f0f4ff; --white:#ffffff;
            --text:#0f172a; --muted:#475569; --gray:#64748b;
            --shadow:0 1px 4px rgba(29,78,216,.07);
            --shadow-md:0 4px 20px rgba(29,78,216,.12);
            --radius:14px; --radius-sm:9px;
        }
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:var(--bg); display:flex; min-height:100vh; }

        /* ── SIDEBAR (white, deep-blue accent) ── */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid var(--border);
            position: fixed; top:0; left:0; height:100vh;
            overflow-y: auto; z-index:100;
            display: flex; flex-direction:column;
            box-shadow: 2px 0 16px rgba(29,78,216,.07);
        }
        .sidebar-brand {
            padding: 1.4rem 1.25rem;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
        }
        .sidebar-brand a { display:flex; align-items:center; gap:.75rem; text-decoration:none; }
        .sidebar-brand .brand-text { font-weight:800; font-size:.9rem; color:var(--text); line-height:1.3; }
        .sidebar-brand .brand-sub  { font-size:.68rem; color:var(--muted); }

        .club-info-box {
            margin: .75rem .75rem 0;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            border: 1px solid var(--primary-border);
            border-radius: 12px; padding: .9rem 1rem;
        }
        .club-info-box .club-name { font-weight:800; color:var(--primary-dark); font-size:.9rem; margin-bottom:.2rem; }
        .club-info-box .club-role { font-size:.75rem; color:var(--primary); display:flex; align-items:center; gap:.3rem; font-weight:600; }

        .sidebar-nav { padding:.75rem .75rem; flex:1; }
        .nav-section { font-size:.68rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:.1em; padding:.9rem .75rem .4rem; }
        .sidebar-link {
            display:flex; align-items:center; gap:.75rem; padding:.65rem .9rem;
            border-radius:10px; color:var(--muted); text-decoration:none;
            font-size:.875rem; font-weight:500; transition:all .2s; margin-bottom:.15rem; position:relative;
        }
        .sidebar-link:hover { background:var(--primary-pale); color:var(--primary); }
        .sidebar-link.active {
            background: var(--primary-pale); color: var(--primary);
            font-weight: 700; border-left: 3px solid var(--primary);
            padding-left: calc(.9rem - 3px);
        }
        .sidebar-link .icon { width:20px; text-align:center; font-size:.9rem; }
        .sidebar-link .badge-count { margin-left:auto; background:var(--danger); color:white; font-size:.68rem; padding:.15rem .5rem; border-radius:10px; font-weight:700; }

        .sidebar-footer { padding:1rem .75rem; border-top:1px solid var(--border); }
        .sidebar-user {
            display:flex; align-items:center; gap:.75rem; padding:.65rem .9rem;
            border-radius:10px; background:var(--primary-pale);
        }
        .sidebar-user .avatar {
            width:36px; height:36px;
            background:linear-gradient(135deg,var(--primary),var(--primary-dark));
            border-radius:50%; display:flex; align-items:center; justify-content:center;
            font-weight:700; font-size:.9rem; color:white; flex-shrink:0;
        }
        .sidebar-user .info { flex:1; min-width:0; }
        .sidebar-user .name { font-size:.85rem; font-weight:700; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .sidebar-user .role { font-size:.7rem; color:var(--muted); }

        .main-wrapper { margin-left:var(--sidebar-width); flex:1; display:flex; flex-direction:column; min-height:100vh; }
        .topbar {
            background: linear-gradient(135deg, #eff6ff 0%, white 60%);
            padding:0 2rem; height:68px;
            display:flex; align-items:center; justify-content:space-between;
            border-bottom:1px solid var(--border); position:sticky; top:0; z-index:50;
            box-shadow:0 2px 12px rgba(29,78,216,.07);
        }
        .topbar-title { font-size:1.05rem; font-weight:800; color:var(--text); letter-spacing:-.02em; }
        .topbar-link { color:var(--gray); text-decoration:none; font-size:.875rem; display:flex; align-items:center; gap:.4rem; padding:.4rem .8rem; border-radius:8px; transition:all .2s; }
        .topbar-link:hover { background:var(--primary-pale); color:var(--primary); }
        .page-content { padding:2rem; flex:1; }

        .card { background:white; border-radius:var(--radius); box-shadow:var(--shadow); border:1px solid var(--border); border-top:3px solid var(--primary); overflow:hidden; transition:.25s ease; }
        .card:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }
        .card-header { padding:1.25rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; background:#fafbff; }
        .card-title { font-size:1rem; font-weight:700; color:var(--text); }
        .card-body { padding:1.5rem; }
        .stat-card { background:white; border-radius:var(--radius); padding:1.5rem; border:1px solid var(--border); border-top:3px solid var(--primary); box-shadow:var(--shadow); display:flex; align-items:center; gap:1rem; transition:.25s ease; }
        .stat-card:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }
        .stat-icon { width:52px; height:52px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0; }
        .stat-icon.blue   { background:#dbeafe; color:var(--primary); }
        .stat-icon.purple { background:#ede9fe; color:#7c3aed; }
        .stat-icon.yellow { background:#fef3c7; color:var(--warning); }
        .stat-icon.green  { background:#dcfce7; color:var(--success); }
        .stat-icon.red    { background:#fee2e2; color:var(--danger); }
        .stat-value { font-size:1.75rem; font-weight:700; line-height:1; color:var(--text); }
        .stat-label { font-size:.8rem; color:var(--gray); margin-top:.2rem; }
        .btn { display:inline-flex; align-items:center; gap:.4rem; padding:.55rem 1.1rem; border-radius:20px; font-size:.875rem; font-weight:600; cursor:pointer; border:none; text-decoration:none; transition:all .2s; }
        .btn-primary { background:linear-gradient(135deg,var(--primary),var(--primary-dark)); color:white; box-shadow:0 4px 14px rgba(29,78,216,.3); }
        .btn-primary:hover { transform:translateY(-1px); }
        .btn-success { background:linear-gradient(135deg,#16a34a,#15803d); color:white; }
        .btn-success:hover { transform:translateY(-1px); }
        .btn-danger { background:linear-gradient(135deg,#dc2626,#b91c1c); color:white; }
        .btn-danger:hover { transform:translateY(-1px); }
        .btn-secondary { background:white; color:var(--muted); border:1.5px solid var(--border); }
        .btn-secondary:hover { background:var(--bg); border-color:var(--primary-border); color:var(--primary); }
        .btn-sm { padding:.3rem .65rem; font-size:.78rem; border-radius:14px; }
        .badge { display:inline-flex; align-items:center; padding:.25rem .65rem; border-radius:20px; font-size:.75rem; font-weight:600; }
        .badge-primary   { background:#dbeafe; color:#1d4ed8; }
        .badge-success   { background:#dcfce7; color:#15803d; }
        .badge-warning   { background:#fef3c7; color:#b45309; }
        .badge-danger    { background:#fee2e2; color:#b91c1c; }
        .badge-secondary { background:#f1f5f9; color:#475569; }
        .badge-the_thao  { background:#dcfce7; color:#15803d; }
        .badge-hoc_thuat { background:#dbeafe; color:#1d4ed8; }
        .badge-nghe_thuat{ background:#fef3c7; color:#b45309; }
        .form-group { margin-bottom:1.25rem; }
        .form-label { display:block; font-size:.875rem; font-weight:600; color:var(--text); margin-bottom:.4rem; }
        .form-control { width:100%; padding:.6rem .9rem; border:1.5px solid var(--border); border-radius:8px; font-size:.9rem; font-family:inherit; transition:border-color .2s; background:white; color:var(--text); }
        .form-control:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(29,78,216,.12); }
        textarea.form-control { resize:vertical; min-height:80px; }
        .alert { padding:.9rem 1.2rem; border-radius:var(--radius-sm); margin-bottom:1rem; display:flex; align-items:flex-start; gap:.6rem; font-size:.9rem; }
        .alert-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }
        .alert-error   { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th { background:var(--primary-pale); padding:.75rem 1rem; text-align:left; font-size:.78rem; font-weight:700; color:var(--primary-dark); text-transform:uppercase; letter-spacing:.05em; border-bottom:2px solid var(--primary-border); }
        td { padding:.85rem 1rem; border-bottom:1px solid #f1f5f9; font-size:.875rem; vertical-align:middle; color:var(--text); }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:var(--primary-pale); }
        .pagination { display:flex; gap:.3rem; justify-content:center; margin-top:1.5rem; }
        .pagination a, .pagination span { padding:.45rem .8rem; border-radius:20px; font-size:.875rem; text-decoration:none; border:1.5px solid var(--border); color:var(--muted); transition:all .2s; font-weight:500; }
        .pagination a:hover { background:var(--primary); color:white; border-color:transparent; }
        .pagination .active span { background:var(--primary); color:white; border-color:transparent; }
        .d-flex{display:flex} .align-center{align-items:center} .justify-between{justify-content:space-between}
        .gap-1{gap:.5rem} .gap-2{gap:1rem} .flex-wrap{flex-wrap:wrap}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem}
        .text-muted{color:var(--gray)} .text-sm{font-size:.85rem}
        .mt-2{margin-top:1rem} .mt-3{margin-top:1.5rem} .mb-2{margin-bottom:1rem} .mb-3{margin-bottom:1.5rem}
        @media (max-width:1024px) { .grid-4{grid-template-columns:repeat(2,1fr)} }
        @media (max-width:768px) {
            .sidebar{transform:translateX(-100%);transition:transform .3s ease}
            .sidebar.open{transform:translateX(0)}
            .main-wrapper{margin-left:0}
            .hamburger-p{display:flex !important}
        }
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:99}
        .sidebar-overlay.open{display:block}
        .hamburger-p{display:none;background:none;border:none;cursor:pointer;color:var(--muted);font-size:1.2rem;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px}
        .hamburger-p:hover{background:var(--primary-pale);color:var(--primary)}
    </style>
    @stack('styles')
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('president.registrations.index') }}">
            <div style="width:36px;height:36px;background:linear-gradient(135deg,#1d4ed8,#1e3a8a);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 3px 10px rgba(29,78,216,.35)">
                <i class="fas fa-crown" style="color:white;font-size:.85rem"></i>
            </div>
            <div>
                <div class="brand-text">Chủ nhiệm CLB</div>
                <div class="brand-sub">CĐ Nghề Đà Nẵng</div>
            </div>
        </a>
    </div>

    @php $club = auth()->user()->managedClub; @endphp
    @if($club)
        <div class="club-info-box">
            <div class="club-name">{{ $club->name }}</div>
            <div class="club-role"><i class="fas fa-crown"></i> Chủ nhiệm</div>
        </div>
    @endif

    <nav class="sidebar-nav">
        <div class="nav-section">Quản lý</div>
        <a href="{{ route('president.registrations.index') }}"
           class="sidebar-link {{ request()->routeIs('president.registrations.*') ? 'active' : '' }}">
            <span class="icon"><i class="fas fa-file-alt"></i></span>
            Duyệt đơn đăng ký
            @php $pending = $club ? \App\Models\Registration::where('club_id', $club->id)->where('status','pending')->count() : 0; @endphp
            @if($pending > 0)
                <span class="badge-count">{{ $pending }}</span>
            @endif
        </a>
        <a href="{{ route('president.vice_president.index') }}"
           class="sidebar-link {{ request()->routeIs('president.vice_president.*') ? 'active' : '' }}">
            <span class="icon"><i class="fas fa-user-shield"></i></span>
            Phó Chủ nhiệm
            @if($club && $club->vice_president_user_id)
                <span style="margin-left:auto;background:#dbeafe;color:#1d4ed8;font-size:.68rem;padding:.1rem .4rem;border-radius:8px;font-weight:600">Đã cấp</span>
            @endif
        </a>

        <div class="nav-section">Hệ thống</div>
        <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
            <span class="icon"><i class="fas fa-external-link-alt"></i></span> Xem trang chủ
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="info">
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">Chủ nhiệm CLB</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:.5rem">
            @csrf
            <button type="submit" class="sidebar-link" style="width:100%;background:none;border:none;cursor:pointer;color:var(--danger)">
                <span class="icon"><i class="fas fa-sign-out-alt"></i></span> Đăng xuất
            </button>
        </form>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="main-wrapper">
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:.75rem">
            <button class="hamburger-p" onclick="toggleSidebar()" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title">@yield('page-title', 'Duyệt đơn đăng ký')</div>
        </div>
        <div style="display:flex;align-items:center;gap:1rem">
            @if($pending > 0)
                <span style="background:#fee2e2;color:#b91c1c;font-size:.8rem;padding:.3rem .75rem;border-radius:20px;font-weight:600">
                    <i class="fas fa-clock"></i> {{ $pending }} đơn chờ duyệt
                </span>
            @endif
            <a href="{{ route('home') }}" class="topbar-link" target="_blank">
                <i class="fas fa-home"></i>
            </a>
        </div>
    </header>

    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {!! session('success') !!}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {!! session('error') !!}</div>
        @endif
        @yield('content')
    </main>
</div>

@stack('scripts')
<script>
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
    document.body.style.overflow = document.querySelector('.sidebar').classList.contains('open') ? 'hidden' : '';
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelector('.sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('open');
        document.body.style.overflow = '';
    }
});
</script>
</body>
</html>
