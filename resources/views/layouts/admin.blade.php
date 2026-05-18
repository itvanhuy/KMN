<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') – Quản trị CLB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary:#2563eb; --primary-dark:#1d4ed8; --primary-light:#3b82f6;
            --primary-pale:#eff6ff; --primary-border:#bfdbfe;
            --accent:#2563eb;
            --success:#16a34a; --warning:#d97706; --danger:#dc2626;
            --sidebar-width:270px;
            --border:#e2e8f0; --bg:#f0f4ff; --white:#ffffff;
            --text:#0f172a; --muted:#475569; --gray:#64748b;
            --shadow:0 1px 4px rgba(37,99,235,.07);
            --shadow-md:0 4px 20px rgba(37,99,235,.12);
            --radius:14px; --radius-sm:9px;
        }
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:var(--bg); display:flex; min-height:100vh; }

        /* ── SIDEBAR (white, light) ── */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid var(--border);
            position: fixed; top:0; left:0; height:100vh;
            overflow-y: auto; z-index:100;
            display: flex; flex-direction:column;
            box-shadow: 2px 0 16px rgba(37,99,235,.06);
        }
        .sidebar-brand {
            padding: 1.4rem 1.25rem;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
        }
        .sidebar-brand a { display:flex; align-items:center; gap:.75rem; text-decoration:none; }
        .sidebar-brand .brand-text { font-weight:800; font-size:.9rem; color:var(--text); line-height:1.3; }
        .sidebar-brand .brand-sub  { font-size:.68rem; color:var(--muted); }

        .sidebar-nav { padding:.75rem .75rem; flex:1; }
        .nav-section {
            font-size:.68rem; font-weight:700; color:#94a3b8;
            text-transform:uppercase; letter-spacing:.1em;
            padding:.9rem .75rem .4rem;
        }
        .sidebar-link {
            display: flex; align-items:center; gap:.75rem;
            padding: .65rem .9rem; border-radius:10px;
            color: var(--muted); text-decoration:none;
            font-size: .875rem; font-weight:500;
            transition: all .2s; margin-bottom:.15rem;
            position: relative;
        }
        .sidebar-link:hover { background:var(--primary-pale); color:var(--primary); }
        .sidebar-link.active {
            background: var(--primary-pale);
            color: var(--primary);
            font-weight: 700;
            border-left: 3px solid var(--primary);
            padding-left: calc(.9rem - 3px);
        }
        .sidebar-link .icon { width:20px; text-align:center; font-size:.9rem; }
        .sidebar-link .badge-count {
            margin-left:auto; background:var(--danger); color:white;
            font-size:.68rem; padding:.15rem .5rem; border-radius:10px; font-weight:700;
        }

        .sidebar-footer { padding:1rem .75rem; border-top:1px solid var(--border); }
        .sidebar-user {
            display:flex; align-items:center; gap:.75rem;
            padding:.65rem .9rem; border-radius:10px;
            background:var(--primary-pale);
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

        /* ── MAIN WRAPPER ── */
        .main-wrapper { margin-left:var(--sidebar-width); flex:1; display:flex; flex-direction:column; min-height:100vh; }

        /* ── TOPBAR ── */
        .topbar {
            background: linear-gradient(135deg, #eff6ff 0%, white 60%);
            padding: 0 2rem; height: 68px;
            display: flex; align-items:center; justify-content:space-between;
            border-bottom: 1px solid var(--border);
            position: sticky; top:0; z-index:50;
            box-shadow: 0 2px 12px rgba(37,99,235,.07);
        }
        .topbar-title { font-size:1.05rem; font-weight:800; color:var(--text); letter-spacing:-.02em; }
        .topbar-actions { display:flex; align-items:center; gap:.75rem; }
        .topbar-link {
            color:var(--muted); text-decoration:none; font-size:.875rem;
            display:flex; align-items:center; gap:.4rem;
            padding:.4rem .85rem; border-radius:20px; transition:all .2s; font-weight:500;
        }
        .topbar-link:hover { background:var(--primary-pale); color:var(--primary); }

        /* ── PAGE CONTENT ── */
        .page-content { padding:2rem; flex:1; }

        /* ── CARDS ── */
        .card {
            background: white; border-radius:var(--radius);
            box-shadow: var(--shadow); border:1px solid var(--border);
            border-top: 3px solid var(--primary);
            overflow: hidden; transition:.25s ease;
        }
        .card:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }
        .card-header {
            padding:1.25rem 1.5rem; border-bottom:1px solid var(--border);
            display:flex; align-items:center; justify-content:space-between;
            background: #fafbff;
        }
        .card-title { font-size:1rem; font-weight:700; color:var(--text); }
        .card-body { padding:1.5rem; }

        .stat-card {
            background:white; border-radius:var(--radius); padding:1.5rem;
            border:1px solid var(--border); border-top:3px solid var(--primary);
            box-shadow:var(--shadow); display:flex; align-items:center; gap:1rem;
            transition:.25s ease;
        }
        .stat-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-md); }
        .stat-icon { width:54px; height:54px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0; }
        .stat-icon.blue   { background:#dbeafe; color:var(--primary); }
        .stat-icon.green  { background:#dcfce7; color:var(--success); }
        .stat-icon.yellow { background:#fef3c7; color:var(--warning); }
        .stat-icon.red    { background:#fee2e2; color:var(--danger); }
        .stat-icon.purple { background:#ede9fe; color:#7c3aed; }
        .stat-icon.cyan   { background:#cffafe; color:#0891b2; }
        .stat-value { font-size:1.8rem; font-weight:800; line-height:1; letter-spacing:-.03em; color:var(--text); }
        .stat-label { font-size:.8rem; color:var(--muted); margin-top:.25rem; font-weight:500; }

        /* ── BUTTONS ── */
        .btn { display:inline-flex; align-items:center; gap:.4rem; padding:.55rem 1.2rem; border-radius:20px; font-size:.875rem; font-weight:600; cursor:pointer; border:none; text-decoration:none; transition:all .2s; }
        .btn-primary { background:linear-gradient(135deg,var(--primary),var(--primary-dark)); color:white; box-shadow:0 4px 14px rgba(37,99,235,.3); }
        .btn-primary:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(37,99,235,.4); }
        .btn-success { background:linear-gradient(135deg,#16a34a,#15803d); color:white; box-shadow:0 4px 12px rgba(22,163,74,.25); }
        .btn-success:hover { transform:translateY(-1px); }
        .btn-danger { background:linear-gradient(135deg,#dc2626,#b91c1c); color:white; box-shadow:0 4px 12px rgba(220,38,38,.25); }
        .btn-danger:hover { transform:translateY(-1px); }
        .btn-warning { background:linear-gradient(135deg,#f59e0b,#d97706); color:white; }
        .btn-warning:hover { transform:translateY(-1px); }
        .btn-secondary { background:white; color:var(--muted); border:1.5px solid var(--border); }
        .btn-secondary:hover { background:var(--bg); border-color:var(--primary-border); color:var(--primary); }
        .btn-outline { background:transparent; border:1.5px solid var(--primary); color:var(--primary); }
        .btn-outline:hover { background:var(--primary); color:white; }
        .btn-sm { padding:.3rem .75rem; font-size:.78rem; border-radius:14px; }

        /* ── BADGES ── */
        .badge { display:inline-flex; align-items:center; padding:.25rem .7rem; border-radius:20px; font-size:.75rem; font-weight:600; }
        .badge-primary   { background:#dbeafe; color:#1d4ed8; }
        .badge-success   { background:#dcfce7; color:#15803d; }
        .badge-warning   { background:#fef3c7; color:#b45309; }
        .badge-danger    { background:#fee2e2; color:#b91c1c; }
        .badge-secondary { background:#f1f5f9; color:#475569; }

        /* ── FORMS ── */
        .form-group { margin-bottom:1.25rem; }
        .form-label { display:block; font-size:.875rem; font-weight:600; color:var(--text); margin-bottom:.4rem; }
        .form-control { width:100%; padding:.65rem 1rem; border:1.5px solid var(--border); border-radius:10px; font-size:.9rem; font-family:inherit; transition:all .2s; background:white; color:var(--text); }
        .form-control:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(37,99,235,.12); }
        .form-control.is-invalid { border-color:var(--danger); }
        .invalid-feedback { color:var(--danger); font-size:.8rem; margin-top:.25rem; }
        textarea.form-control { resize:vertical; min-height:100px; }

        /* ── ALERTS ── */
        .alert { padding:.9rem 1.2rem; border-radius:var(--radius-sm); margin-bottom:1rem; display:flex; align-items:flex-start; gap:.6rem; font-size:.9rem; }
        .alert-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }
        .alert-error, .alert-danger { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }

        /* ── TABLE ── */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th { background:var(--primary-pale); padding:.75rem 1rem; text-align:left; font-size:.78rem; font-weight:700; color:var(--primary-dark); text-transform:uppercase; letter-spacing:.06em; border-bottom:2px solid var(--primary-border); }
        td { padding:.85rem 1rem; border-bottom:1px solid #f1f5f9; font-size:.875rem; vertical-align:middle; color:var(--text); }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:var(--primary-pale); }

        /* ── PAGINATION ── */
        .pagination { display:flex; gap:.3rem; justify-content:center; margin-top:1.5rem; }
        .pagination a, .pagination span { padding:.45rem .85rem; border-radius:20px; font-size:.875rem; text-decoration:none; border:1.5px solid var(--border); color:var(--muted); transition:all .2s; font-weight:500; }
        .pagination a:hover { background:var(--primary); color:white; border-color:transparent; }
        .pagination .active span { background:var(--primary); color:white; border-color:transparent; box-shadow:0 4px 12px rgba(37,99,235,.3); }

        /* ── UTILS ── */
        .d-flex{display:flex} .align-center{align-items:center} .justify-between{justify-content:space-between}
        .gap-1{gap:.5rem} .gap-2{gap:1rem} .flex-wrap{flex-wrap:wrap}
        .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:1.5rem}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem}
        .grid-6{display:grid;grid-template-columns:repeat(6,1fr);gap:1rem}
        .text-muted{color:var(--muted)} .text-sm{font-size:.85rem} .fw-600{font-weight:600}
        .mt-1{margin-top:.5rem} .mt-2{margin-top:1rem} .mt-3{margin-top:1.5rem}
        .mb-1{margin-bottom:.5rem} .mb-2{margin-bottom:1rem} .mb-3{margin-bottom:1.5rem}
        .text-center{text-align:center}

        @media (max-width:1024px) { .grid-4,.grid-6{grid-template-columns:repeat(2,1fr)} }
        @media (max-width:768px) {
            .sidebar{transform:translateX(-100%);transition:transform .3s ease}
            .sidebar.open{transform:translateX(0)}
            .main-wrapper{margin-left:0}
            .grid-2,.grid-3{grid-template-columns:1fr}
            .hamburger-admin{display:flex !important}
        }
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:99}
        .sidebar-overlay.open{display:block}
        .hamburger-admin{display:none;background:none;border:none;cursor:pointer;color:var(--muted);font-size:1.2rem;align-items:center;justify-content:center;width:36px;height:36px;border-radius:9px;transition:all .2s}
        .hamburger-admin:hover{background:var(--primary-pale);color:var(--primary)}
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}">
            <div style="width:36px;height:36px;background:linear-gradient(135deg,#2563eb,#1d4ed8);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 3px 10px rgba(37,99,235,.35)">
                <i class="fas fa-users" style="color:white;font-size:.9rem"></i>
            </div>
            <div>
                <div class="brand-text">Admin Panel</div>
                <div class="brand-sub">CĐ Nghề Đà Nẵng</div>
            </div>
        </a>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Tổng quan</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="icon"><i class="fas fa-tachometer-alt"></i></span> Dashboard
        </a>

        <div class="nav-section">Quản lý</div>
        <a href="{{ route('admin.clubs.index') }}" class="sidebar-link {{ request()->routeIs('admin.clubs.*') ? 'active' : '' }}">
            <span class="icon"><i class="fas fa-users"></i></span> Câu lạc bộ
        </a>
        <a href="{{ route('admin.registrations.index') }}" class="sidebar-link {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}">
            <span class="icon"><i class="fas fa-file-alt"></i></span> Đơn đăng ký
            @php $pending = \App\Models\Registration::where('status','pending')->count(); @endphp
            @if($pending > 0)
                <span class="badge-count">{{ $pending }}</span>
            @endif
        </a>
        <a href="{{ route('admin.members.index') }}" class="sidebar-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
            <span class="icon"><i class="fas fa-id-card"></i></span> Thành viên
        </a>
        <a href="{{ route('admin.news.index') }}" class="sidebar-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
            <span class="icon"><i class="fas fa-newspaper"></i></span> Tin tức
        </a>
        <a href="{{ route('admin.presidents.index') }}" class="sidebar-link {{ request()->routeIs('admin.presidents.*') ? 'active' : '' }}">
            <span class="icon"><i class="fas fa-user-tie"></i></span> Tài khoản Chủ nhiệm
        </a>
        <a href="{{ route('admin.vice_presidents.index') }}" class="sidebar-link {{ request()->routeIs('admin.vice_presidents.*') ? 'active' : '' }}">
            <span class="icon"><i class="fas fa-user-shield"></i></span> Tài khoản Phó CN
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
                <div class="role">Quản trị viên</div>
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

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleAdminSidebar()"></div>

<div class="main-wrapper">
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:.75rem">
            <button class="hamburger-admin" onclick="toggleAdminSidebar()" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('admin.registrations.index') }}?status=pending" class="topbar-link">
                <i class="fas fa-bell"></i>
                @if($pending > 0)
                    <span style="background:var(--danger);color:white;font-size:.7rem;padding:.15rem .45rem;border-radius:10px;font-weight:700">{{ $pending }}</span>
                @endif
            </a>
            <a href="{{ route('home') }}" class="topbar-link" target="_blank">
                <i class="fas fa-home"></i> Trang chủ
            </a>
        </div>
    </header>

    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>

@stack('scripts')
<script>
function toggleAdminSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const isOpen  = sidebar.classList.toggle('open');
    overlay.classList.toggle('open', isOpen);
    document.body.style.overflow = isOpen ? 'hidden' : '';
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
