<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập – Hệ thống CLB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body {
            font-family:'Inter',sans-serif;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:2rem;
            background:
                radial-gradient(circle at top left, rgba(56,189,248,.15), transparent 24%),
                radial-gradient(circle at bottom right, rgba(124,58,237,.12), transparent 18%),
                linear-gradient(180deg,#05070f 0%,#081827 100%);
            color:#edf2f7;
        }
        body::before {
            content:'';
            position:fixed;
            inset:0;
            background:
                repeating-linear-gradient(45deg, rgba(255,255,255,.02) 0 1px, transparent 1px 4px),
                radial-gradient(circle at 15% 15%, rgba(56,189,248,.08), transparent 18%),
                radial-gradient(circle at 85% 80%, rgba(139,92,246,.08), transparent 20%);
            pointer-events:none;
            opacity:.6;
        }

        .auth-shell {
            width:100%;
            max-width:1160px;
            display:grid;
            grid-template-columns:1.05fr .95fr;
            gap:2rem;
            align-items:center;
        }

        .auth-left, .auth-right {
            position:relative;
            border-radius:32px;
            overflow:hidden;
            box-shadow:0 40px 90px rgba(0,0,0,.35);
        }
        .auth-left {
            padding:3rem 2.5rem 2.5rem;
            background:rgba(10,24,44,.92);
            border:1px solid rgba(255,255,255,.08);
            backdrop-filter:blur(18px);
        }
        .auth-left::before {
            content:'';
            position:absolute;
            inset:0;
            background:linear-gradient(135deg, rgba(56,189,248,.08), transparent 55%);
            pointer-events:none;
        }
        .shape { position:absolute; border-radius:50%; pointer-events:none; }
        .shape-1 { width:260px; height:260px; top:-80px; right:-70px; background:rgba(56,189,248,.08); border:1px solid rgba(56,189,248,.15); animation:floatUpDown 7s ease-in-out infinite alternate; }
        .shape-2 { width:180px; height:180px; bottom:-50px; left:-50px; background:rgba(124,58,237,.08); border:1px solid rgba(139,92,246,.12); animation:floatLeftRight 8s ease-in-out infinite alternate; }
        .shape-3 { width:120px; height:120px; top:42%; right:18%; background:rgba(14,165,233,.12); animation:floatPulse 5s ease-in-out infinite alternate; }
        @keyframes floatUpDown { from { transform:translateY(0) rotate(0deg);} to { transform:translateY(-20px) rotate(6deg);} }
        @keyframes floatLeftRight { from { transform:translateX(0) rotate(0deg);} to { transform:translateX(18px) rotate(-4deg);} }
        @keyframes floatPulse { from { transform:scale(1);} to { transform:scale(1.12);} }
        .hero-badge {
            display:inline-flex;
            align-items:center;
            gap:.6rem;
            padding:.65rem 1rem;
            border-radius:999px;
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
            color:#c7d2fe;
            font-size:.88rem;
            margin-bottom:1.8rem;
        }
        .hero-badge i { color:#38bdf8; }
        .auth-left h1 {
            font-size:2.95rem;
            line-height:1.02;
            margin-bottom:1rem;
            letter-spacing:-.06em;
            background:linear-gradient(135deg,#ffffff 0%,#38bdf8 100%);
            -webkit-background-clip:text;
            background-clip:text;
            -webkit-text-fill-color:transparent;
            color:transparent;
        }
        .auth-left p {
            max-width:560px;
            font-size:1rem;
            line-height:1.8;
            color:rgba(226,235,251,.8);
            margin-bottom:2rem;
        }
        .auth-features {
            display:grid;
            gap:1rem;
        }
        .feature-card {
            display:flex;
            align-items:flex-start;
            gap:1rem;
            padding:1.25rem 1.3rem;
            border-radius:24px;
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
            backdrop-filter:blur(15px);
            transition:.25s ease;
        }
        .feature-card:hover { transform:translateY(-2px); background:rgba(56,189,248,.12); }
        .feature-card .icon {
            width:44px; height:44px;
            border-radius:16px;
            background:linear-gradient(135deg,#38bdf8,#8b5cf6);
            display:flex; align-items:center; justify-content:center;
            color:white; font-size:1.1rem;
            box-shadow:0 16px 30px rgba(56,189,248,.2);
            flex-shrink:0;
        }
        .feature-card strong { display:block; color:white; font-size:1rem; margin-bottom:.3rem; }
        .feature-card span { color:rgba(226,235,251,.76); font-size:.94rem; line-height:1.65; }

        .auth-right {
            padding:3rem 2.5rem;
            background:rgba(255,255,255,.06);
            border:1px solid rgba(255,255,255,.08);
            backdrop-filter:blur(24px);
        }
        .auth-form { max-width:420px; margin:0 auto; }
        .auth-form h2 { font-size:2rem; color:white; margin-bottom:.35rem; }
        .auth-form .subtitle { color:rgba(226,235,251,.78); margin-bottom:1.8rem; }

        .form-group { margin-bottom:1.25rem; }
        .form-label { display:block; margin-bottom:.5rem; color:rgba(226,235,251,.88); font-size:.9rem; font-weight:700; }
        .input-wrap { position:relative; }
        .input-icon { position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:rgba(226,235,251,.55); font-size:1rem; }
        .form-control {
            width:100%; padding:.95rem 1rem .95rem 3rem;
            border-radius:18px;
            border:1px solid rgba(255,255,255,.12);
            background:rgba(10,18,40,.92);
            color:white;
            font-size:.96rem;
            transition:.25s ease;
        }
        .form-control::placeholder { color:rgba(226,235,251,.45); }
        .form-control:focus { outline:none; border-color:rgba(56,189,248,.45); background:rgba(10,18,40,.98); box-shadow:0 0 0 3px rgba(56,189,248,.12); }
        .form-control.is-invalid { border-color:rgba(249,115,133,.9); }

        .btn-submit {
            width:100%; padding:.95rem;
            border-radius:999px;
            border:none;
            cursor:pointer;
            font-size:1rem;
            font-weight:800;
            background:linear-gradient(135deg,#38bdf8,#8b5cf6);
            color:white;
            box-shadow:0 16px 36px rgba(56,189,248,.28);
            transition:.25s ease;
        }
        .btn-submit:hover { transform:translateY(-1px); box-shadow:0 18px 46px rgba(56,189,248,.32); }

        .remember-row { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.3rem; }
        .checkbox-label { display:flex; align-items:center; gap:.6rem; color:rgba(226,235,251,.82); font-size:.9rem; cursor:pointer; }
        .checkbox-label input[type=checkbox] { accent-color:#38bdf8; width:16px; height:16px; }

        .auth-footer { text-align:center; margin-top:1.5rem; color:rgba(226,235,251,.7); font-size:.9rem; }
        .auth-footer a { color:#38bdf8; text-decoration:none; font-weight:700; }
        .auth-footer a:hover { text-decoration:underline; }

        .error-box {
            display:flex; align-items:center; gap:.65rem;
            padding:1rem;
            border-radius:18px;
            border:1px solid rgba(249,115,133,.25);
            background:rgba(248,113,113,.1);
            color:#fecaca;
            margin-bottom:1.5rem;
        }

        @media (max-width:992px) {
            .auth-shell { grid-template-columns:1fr; gap:1.5rem; }
            .auth-left, .auth-right { padding:2.5rem; }
        }
        @media (max-width:640px) {
            body { padding:1rem; }
            .auth-left { padding:2rem 1.5rem; }
            .auth-right { padding:2rem 1.5rem; }
            .auth-left h1 { font-size:2.2rem; }
        }
    </style>
</head>
<body>
<div class="auth-shell">
    <div class="auth-left">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="auth-left-content">
            <div class="logo"><i class="fas fa-users"></i></div>
            <h1>Hệ thống CLB</h1>
            <p>Nền tảng quản lý câu lạc bộ sinh viên trường Cao đẳng Đà Nẵng</p>
            <div class="auth-features">
                <div class="auth-feature">
                    <div class="icon"><i class="fas fa-search"></i></div>
                    <span>Tìm kiếm và khám phá các CLB phù hợp</span>
                </div>
                <div class="auth-feature">
                    <div class="icon"><i class="fas fa-paper-plane"></i></div>
                    <span>Gửi đơn đăng ký tham gia trực tuyến</span>
                </div>
                <div class="auth-feature">
                    <div class="icon"><i class="fas fa-bell"></i></div>
                    <span>Theo dõi trạng thái đơn đăng ký</span>
                </div>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form">
            <h2>Đăng nhập</h2>
            <p class="subtitle">Chào mừng bạn quay trở lại! 👋</p>

            @if($errors->any())
                <div class="error-box">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               placeholder="email@example.com" value="{{ old('email') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Mật khẩu</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="remember-row">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
                    </label>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-sign-in-alt"></i> Đăng nhập
                </button>
            </form>

            <div class="auth-footer">
                Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
