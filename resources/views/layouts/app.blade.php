<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hệ thống CLB - CĐ Đà Nẵng')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary:#2563eb; --primary-dark:#1d4ed8; --primary-light:#3b82f6;
            --primary-pale:#eff6ff; --primary-border:#bfdbfe;
            --success:#16a34a; --warning:#d97706; --danger:#dc2626;
            --text:#0f172a; --text-muted:#475569; --border:#e2e8f0;
            --bg:#f0f4ff; --white:#ffffff;
            --shadow:0 1px 3px rgba(37,99,235,.08);
            --shadow-md:0 4px 20px rgba(37,99,235,.12);
            --radius:16px;
        }
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body { font-family:'Inter',sans-serif; min-height:100vh; background:var(--bg); color:var(--text); line-height:1.6; }

        /* ── Navbar ── */
        .navbar {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border-bottom: 1px solid transparent;
            border-image: linear-gradient(90deg, transparent, #bfdbfe 30%, #2563eb 50%, #bfdbfe 70%, transparent) 1;
            padding: 0 2rem;
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 2px 20px rgba(37,99,235,.1);
        }
        .navbar-inner {
            max-width: 1280px; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
            min-height: 80px;
        }

        /* Logo */
        .navbar-brand {
            display: flex; align-items: center; gap: .9rem;
            text-decoration: none;
            transition: transform .3s ease;
        }
        .navbar-brand:hover { transform: translateY(-1px); }
        .navbar-brand .brand-text { font-weight:800; font-size:1rem; letter-spacing:-.02em; color:var(--text); line-height:1.2; }
        .navbar-brand .brand-sub  { font-size:.7rem; color:var(--text-muted); }

        /* Nav links with underline animation */
        .navbar-nav { display:flex; align-items:center; gap:.15rem; flex-wrap:wrap; }
        .nav-link {
            position: relative;
            color: var(--text-muted); text-decoration: none;
            padding: .55rem .95rem; font-size: .875rem; font-weight: 500;
            transition: color .2s;
        }
        .nav-link::after {
            content: '';
            position: absolute; bottom: 0; left: 50%; right: 50%;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
            transition: left .25s ease, right .25s ease;
        }
        .nav-link:hover { color: var(--primary); }
        .nav-link:hover::after, .nav-link.active::after { left: .95rem; right: .95rem; }
        .nav-link.active { color: var(--primary); font-weight: 600; }

        /* Pill buttons */
        .nav-btn {
            display: inline-flex; align-items: center; gap: .45rem;
            background: var(--bg); color: var(--text-muted);
            border: 1.5px solid var(--border);
            padding: .45rem 1rem; border-radius: 999px;
            font-size: .85rem; font-weight: 600;
            text-decoration: none; transition: all .2s;
        }
        .nav-btn:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-pale); }
        .nav-btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white; border: none;
            box-shadow: 0 4px 14px rgba(37,99,235,.3);
        }
        .nav-btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            transform: translateY(-1px); color: white;
        }

        /* Avatar + dropdown */
        .nav-user { display:flex; align-items:center; gap:.6rem; cursor:pointer; }
        .nav-user .avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: white; font-size: .9rem;
            box-shadow: 0 3px 10px rgba(37,99,235,.3);
            border: 2px solid white;
        }
        .nav-user .uname {
            max-width: 110px; overflow: hidden; text-overflow: ellipsis;
            white-space: nowrap; color: var(--text); font-size: .875rem; font-weight: 600;
        }
        .dropdown { position: relative; }
        .dropdown-menu {
            position: absolute; right: 0; top: calc(100% + .75rem);
            min-width: 220px; padding: .6rem;
            background: white; border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(37,99,235,.15);
            display: none; z-index: 200;
            animation: dropIn .18s ease;
        }
        @keyframes dropIn {
            from { opacity:0; transform:translateY(-8px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .dropdown.open .dropdown-menu { display: block; }
        .dropdown-email { padding: .5rem .9rem; font-size: .78rem; color: var(--text-muted); }
        .dropdown-divider { height: 1px; background: var(--border); margin: .35rem 0; }
        .dropdown-item {
            display: flex; align-items: center; gap: .6rem;
            padding: .65rem .9rem; border-radius: 10px;
            color: var(--text); text-decoration: none; font-size: .875rem;
            transition: .2s ease; cursor: pointer;
            background: none; border: none; width: 100%;
        }
        .dropdown-item:hover { background: var(--primary-pale); color: var(--primary); }

        .hamburger { display:none; background:none; border:none; cursor:pointer; padding:.45rem; color:var(--text-muted); font-size:1.25rem; }

        /* ── Mobile menu ── */
        .mobile-menu { display:none; position:fixed; inset:0; z-index:999; }
        .mobile-overlay { position:absolute; inset:0; background:rgba(15,23,42,.55); }
        .mobile-panel {
            position:absolute; top:0; right:0; width:min(300px,100%); height:100%;
            padding:1.5rem; background:white; border-left:1px solid var(--border);
            transform:translateX(102%); transition:.28s ease;
        }
        .mobile-menu.open .mobile-panel { transform:translateX(0); }
        .mobile-menu.open { display:block; }
        .mobile-close { background:none; border:none; color:var(--text-muted); font-size:1.1rem; cursor:pointer; margin-bottom:1rem; }
        .mobile-user {
            display:flex; align-items:center; gap:.85rem; margin-bottom:1rem;
            padding:.85rem 1rem; border-radius:14px; background:var(--primary-pale);
        }
        .mobile-user .avatar {
            width:42px; height:42px; border-radius:50%;
            background:linear-gradient(135deg,var(--primary),var(--primary-dark));
            display:flex; align-items:center; justify-content:center;
            font-weight:700; color:white; font-size:1rem;
        }
        .mobile-user .info .name  { color:var(--text); font-weight:700; font-size:.9rem; }
        .mobile-user .info .email { color:var(--text-muted); font-size:.78rem; }
        .mobile-nav-link {
            display:flex; align-items:center; gap:.75rem; padding:.75rem .9rem;
            border-radius:10px; color:var(--text-muted); text-decoration:none;
            font-size:.875rem; font-weight:500; transition:.2s ease;
        }
        .mobile-nav-link:hover { background:var(--primary-pale); color:var(--primary); }
        .mobile-divider { height:1px; background:var(--border); margin:.75rem 0; }

        /* ── Main content ── */
        .main-content { max-width:1280px; margin:0 auto; padding:2rem; min-height:calc(100vh - 200px); }

        /* ── Shared components ── */
        .card { background:white; border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow); overflow:hidden; transition:.25s ease; }
        .card:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }
        .card-header { padding:1.25rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; background:var(--primary-pale); }
        .card-title { font-size:1rem; font-weight:700; color:var(--text); }
        .card-body { padding:1.5rem; }

        .btn { display:inline-flex; align-items:center; gap:.4rem; padding:.55rem 1.2rem; border-radius:999px; font-weight:600; border:none; cursor:pointer; transition:.2s ease; font-size:.875rem; text-decoration:none; }
        .btn-primary { background:linear-gradient(135deg,var(--primary),var(--primary-dark)); color:white; box-shadow:0 4px 14px rgba(37,99,235,.3); }
        .btn-primary:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(37,99,235,.4); }
        .btn-success { background:linear-gradient(135deg,#16a34a,#15803d); color:white; box-shadow:0 4px 12px rgba(22,163,74,.25); }
        .btn-success:hover { transform:translateY(-1px); }
        .btn-danger { background:linear-gradient(135deg,#dc2626,#b91c1c); color:white; box-shadow:0 4px 12px rgba(220,38,38,.25); }
        .btn-danger:hover { transform:translateY(-1px); }
        .btn-warning { background:linear-gradient(135deg,#f59e0b,#d97706); color:white; }
        .btn-secondary { background:white; color:var(--text-muted); border:1.5px solid var(--border); }
        .btn-secondary:hover { background:var(--bg); border-color:var(--primary-border); color:var(--primary); }
        .btn-outline { background:transparent; border:1.5px solid var(--primary); color:var(--primary); }
        .btn-outline:hover { background:var(--primary); color:white; }
        .btn-sm { padding:.3rem .75rem; font-size:.78rem; }

        .badge { display:inline-flex; align-items:center; gap:.25rem; padding:.25rem .7rem; border-radius:999px; font-size:.75rem; font-weight:600; }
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
        .form-control { width:100%; padding:.65rem 1rem; border:1.5px solid var(--border); border-radius:10px; background:white; color:var(--text); font-size:.9rem; font-family:inherit; transition:.2s ease; }
        .form-control:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(37,99,235,.12); }
        .form-control.is-invalid { border-color:var(--danger); }
        .invalid-feedback { color:var(--danger); font-size:.8rem; margin-top:.25rem; }
        select.form-control { cursor:pointer; }
        textarea.form-control { resize:vertical; min-height:100px; }

        .alert { padding:.9rem 1.2rem; border-radius:12px; margin-bottom:1rem; display:flex; align-items:flex-start; gap:.6rem; font-size:.9rem; }
        .alert-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }
        .alert-error, .alert-danger { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }
        .alert-warning { background:#fffbeb; border:1px solid #fde68a; color:#b45309; }
        .alert-info { background:var(--primary-pale); border:1px solid var(--primary-border); color:var(--primary-dark); }

        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th { background:var(--primary-pale); padding:.75rem 1rem; text-align:left; font-size:.78rem; font-weight:700; color:var(--primary-dark); text-transform:uppercase; letter-spacing:.05em; border-bottom:2px solid var(--primary-border); }
        td { padding:.85rem 1rem; border-bottom:1px solid #f1f5f9; font-size:.875rem; color:var(--text); vertical-align:middle; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:var(--primary-pale); }

        .pagination { display:flex; gap:.3rem; justify-content:center; margin-top:1.5rem; flex-wrap:wrap; }
        .pagination a, .pagination span { padding:.45rem .85rem; border-radius:20px; font-size:.875rem; text-decoration:none; border:1.5px solid var(--border); color:var(--text-muted); transition:.2s ease; font-weight:500; }
        .pagination a:hover { background:var(--primary); color:white; border-color:transparent; }
        .pagination .active span { background:var(--primary); color:white; border-color:transparent; box-shadow:0 4px 12px rgba(37,99,235,.3); }

        .footer { margin-top:2rem; padding:2rem 0 3rem; text-align:center; color:var(--text-muted); font-size:.875rem; border-top:1px solid var(--border); background:white; }
        .footer strong { color:var(--text); }

        .text-center{text-align:center;} .text-right{text-align:right;}
        .text-muted{color:var(--text-muted);} .text-sm{font-size:.85rem;}
        .fw-600{font-weight:600;} .fw-700{font-weight:700;}
        .mt-1{margin-top:.5rem;} .mt-2{margin-top:1rem;} .mt-3{margin-top:1.5rem;}
        .mb-1{margin-bottom:.5rem;} .mb-2{margin-bottom:1rem;} .mb-3{margin-bottom:1.5rem;}
        .d-flex{display:flex;} .align-center{align-items:center;} .justify-between{justify-content:space-between;}
        .gap-1{gap:.5rem;} .gap-2{gap:1rem;} .flex-wrap{flex-wrap:wrap;}
        .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:1.5rem;}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem;}

        @media (max-width:1024px) { .grid-3{grid-template-columns:repeat(2,1fr);} .grid-4{grid-template-columns:repeat(2,1fr);} }
        @media (max-width:768px) {
            .navbar{padding:0 1rem;} .navbar-nav{display:none;} .hamburger{display:block;}
            .main-content{padding:1rem;} .grid-2,.grid-3,.grid-4{grid-template-columns:1fr;}
        }
        @media (max-width:480px) { .navbar-brand .brand-sub{display:none;} }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('home') }}" class="navbar-brand">
            <div style="width:42px;height:42px;background:linear-gradient(135deg,#2563eb,#1d4ed8);border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(37,99,235,.35);flex-shrink:0">
                <i class="fas fa-users" style="color:white;font-size:1.1rem"></i>
            </div>
            <div>
                <div class="brand-text">Hệ thống CLB</div>
                <div class="brand-sub">CĐ Nghề Đà Nẵng – DANAVTC</div>
            </div>
        </a>

        <div class="navbar-nav">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Trang chủ
            </a>
            <a href="{{ route('home') }}?category=the_thao" class="nav-link {{ request('category')==='the_thao' ? 'active' : '' }}">
                <i class="fas fa-futbol"></i> Thể thao
            </a>
            <a href="{{ route('home') }}?category=hoc_thuat" class="nav-link {{ request('category')==='hoc_thuat' ? 'active' : '' }}">
                <i class="fas fa-book"></i> Học thuật
            </a>
            <a href="{{ route('home') }}?category=nghe_thuat" class="nav-link {{ request('category')==='nghe_thuat' ? 'active' : '' }}">
                <i class="fas fa-palette"></i> Nghệ thuật
            </a>

            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-btn">
                        <i class="fas fa-tachometer-alt"></i> Quản trị
                    </a>
                @elseif(auth()->user()->isPresident())
                    <a href="{{ route('president.registrations.index') }}" class="nav-btn">
                        <i class="fas fa-user-tie"></i> Chủ nhiệm
                    </a>
                @elseif(auth()->user()->isVicePresident())
                    <a href="{{ route('vice_president.registrations.index') }}" class="nav-btn">
                        <i class="fas fa-user-shield"></i> Phó CN
                    </a>
                @else
                    <a href="{{ route('registrations.my') }}" class="nav-link {{ request()->routeIs('registrations.my') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i> Đơn của tôi
                    </a>
                @endif

                <div class="dropdown">
                    <div class="nav-user" onclick="toggleDropdown(event)">
                        <div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                        <span class="uname">{{ auth()->user()->name }}</span>
                        <i class="fas fa-chevron-down" style="font-size:.6rem;color:var(--text-muted)"></i>
                    </div>
                    <div class="dropdown-menu">
                        <div class="dropdown-email">{{ auth()->user()->email }}</div>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt" style="color:var(--danger)"></i> Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="nav-btn">Đăng nhập</a>
                <a href="{{ route('register') }}" class="nav-btn nav-btn-primary">Đăng ký</a>
            @endauth
        </div>

        <button class="hamburger" onclick="openMobileMenu()" aria-label="Menu">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</nav>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-overlay" onclick="closeMobileMenu()"></div>
    <div class="mobile-panel">
        <button class="mobile-close" onclick="closeMobileMenu()"><i class="fas fa-times"></i></button>
        @auth
            <div class="mobile-user">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                <div class="info">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="email">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <div class="mobile-divider"></div>
        @endauth
        <a href="{{ route('home') }}" class="mobile-nav-link"><i class="fas fa-home" style="width:20px;color:var(--primary)"></i> Trang chủ</a>
        <a href="{{ route('home') }}?category=the_thao" class="mobile-nav-link"><i class="fas fa-futbol" style="width:20px;color:#16a34a"></i> Thể thao</a>
        <a href="{{ route('home') }}?category=hoc_thuat" class="mobile-nav-link"><i class="fas fa-book" style="width:20px;color:var(--primary)"></i> Học thuật</a>
        <a href="{{ route('home') }}?category=nghe_thuat" class="mobile-nav-link"><i class="fas fa-palette" style="width:20px;color:#d97706"></i> Nghệ thuật</a>
        <div class="mobile-divider"></div>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link"><i class="fas fa-tachometer-alt" style="width:20px;color:var(--primary)"></i> Quản trị</a>
            @elseif(auth()->user()->isPresident())
                <a href="{{ route('president.registrations.index') }}" class="mobile-nav-link"><i class="fas fa-user-tie" style="width:20px;color:var(--primary)"></i> Chủ nhiệm</a>
            @elseif(auth()->user()->isVicePresident())
                <a href="{{ route('vice_president.registrations.index') }}" class="mobile-nav-link"><i class="fas fa-user-shield" style="width:20px;color:var(--primary)"></i> Phó CN</a>
            @else
                <a href="{{ route('registrations.my') }}" class="mobile-nav-link"><i class="fas fa-file-alt" style="width:20px;color:var(--primary)"></i> Đơn của tôi</a>
            @endif
            <div class="mobile-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="mobile-nav-link" style="width:100%;background:none;border:none;cursor:pointer;text-align:left">
                    <i class="fas fa-sign-out-alt" style="width:20px;color:#dc2626"></i> Đăng xuất
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="mobile-nav-link"><i class="fas fa-sign-in-alt" style="width:20px;color:var(--primary)"></i> Đăng nhập</a>
            <a href="{{ route('register') }}" class="mobile-nav-link"><i class="fas fa-user-plus" style="width:20px;color:#16a34a"></i> Đăng ký</a>
        @endauth
    </div>
</div>

<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif
    @yield('content')
</div>

<footer class="footer">
    <p>© {{ date('Y') }} <strong>Hệ thống Quản lý CLB</strong> – Trường Cao đẳng Nghề Đà Nẵng (DANAVTC)</p>
    <p style="margin-top:.3rem;font-size:.78rem;opacity:.7">Kỹ năng nghề CNTT Khóa 24 – Năm học 2025-2026</p>
</footer>

<script>
function openMobileMenu()  { document.getElementById('mobileMenu').classList.add('open'); document.body.style.overflow='hidden'; }
function closeMobileMenu() { document.getElementById('mobileMenu').classList.remove('open'); document.body.style.overflow=''; }
document.addEventListener('keydown', e => { if(e.key==='Escape') closeMobileMenu(); });

function toggleDropdown(e) {
    e.stopPropagation();
    document.querySelector('.dropdown').classList.toggle('open');
}
document.addEventListener('click', function() {
    document.querySelector('.dropdown')?.classList.remove('open');
});
</script>
@stack('scripts')
</body>
</html>
