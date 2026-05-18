<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký – Hệ thống CLB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0c1a3a;
            overflow-x: hidden;
            padding: 2rem 1rem;
            position: relative;
        }

        /* ── Background ── */
        .bg-canvas {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 70% 70% at 20% 10%, #1e3a8a 0%, transparent 55%),
                radial-gradient(ellipse 60% 60% at 85% 85%, #1e40af 0%, transparent 50%),
                radial-gradient(ellipse 40% 40% at 60% 40%, #1d4ed8 0%, transparent 45%),
                #0c1a3a;
        }
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.3;
            pointer-events: none;
            z-index: 0;
        }
        .blob-1 {
            width: 600px; height: 600px;
            background: #1e40af;
            top: -200px; right: -150px;
            animation: blobA 14s ease-in-out infinite;
        }
        .blob-2 {
            width: 450px; height: 450px;
            background: #1d4ed8;
            bottom: -150px; left: -100px;
            animation: blobB 18s ease-in-out infinite;
        }
        .blob-3 {
            width: 250px; height: 250px;
            background: #3b82f6;
            top: 40%; left: 50%;
            animation: blobC 9s ease-in-out infinite;
        }
        @keyframes blobA {
            0%,100% { transform: translate(0,0) scale(1); }
            50%      { transform: translate(-60px, 80px) scale(1.1); }
        }
        @keyframes blobB {
            0%,100% { transform: translate(0,0) scale(1); }
            50%      { transform: translate(50px,-60px) scale(1.08); }
        }
        @keyframes blobC {
            0%,100% { transform: translate(-50%,-50%) scale(1); }
            50%      { transform: translate(-50%,-50%) scale(1.3); }
        }

        /* ── Back link ── */
        .back-link {
            position: fixed;
            top: 1.5rem;
            left: 1.75rem;
            z-index: 10;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: .85rem;
            font-weight: 500;
            padding: .45rem .9rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,.15);
            background: rgba(255,255,255,.07);
            backdrop-filter: blur(10px);
            transition: all .25s;
        }
        .back-link:hover {
            color: white;
            background: rgba(255,255,255,.14);
            border-color: rgba(255,255,255,.28);
            transform: translateX(-3px);
        }

        /* ── Card ── */
        .register-card {
            position: relative;
            z-index: 5;
            width: 100%;
            max-width: 520px;
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(28px) saturate(160%);
            -webkit-backdrop-filter: blur(28px) saturate(160%);
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 26px;
            overflow: hidden;
            box-shadow:
                0 30px 60px rgba(0,0,0,.45),
                0 0 0 1px rgba(255,255,255,.04) inset;
        }

        /* ── Progress bar ── */
        .progress-bar {
            height: 3px;
            background: rgba(255,255,255,.1);
            position: relative;
        }
        .progress-bar::after {
            content: '';
            position: absolute;
            left: 0; top: 0;
            height: 100%;
            width: 40%;
            background: linear-gradient(90deg, #2563eb, #60a5fa);
            border-radius: 0 3px 3px 0;
            animation: progressPulse 2s ease-in-out infinite;
        }
        @keyframes progressPulse {
            0%,100% { opacity: 1; }
            50%      { opacity: .7; }
        }

        /* ── Steps indicator ── */
        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: 1rem 2rem .5rem;
        }
        .step-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            transition: all .3s;
        }
        .step-dot.active {
            width: 24px;
            border-radius: 4px;
            background: #2563eb;
        }
        .step-dot.done { background: rgba(37,99,235,.5); }

        /* ── Header ── */
        .card-header {
            padding: .75rem 2.5rem 1.5rem;
            text-align: center;
        }
        .card-logo {
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto .75rem;
        }
        .card-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            letter-spacing: -.04em;
            margin-bottom: .15rem;
        }
        .card-school {
            font-size: .75rem;
            font-weight: 600;
            color: rgba(255,255,255,.45);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: .2rem;
        }
        .card-subtitle {
            font-size: .85rem;
            color: rgba(255,255,255,.45);
        }

        /* ── Body ── */
        .card-body { padding: 0 2.5rem 2.5rem; }

        /* ── Error box ── */
        .error-box {
            background: rgba(220,38,38,.15);
            border: 1px solid rgba(220,38,38,.3);
            border-radius: 12px;
            padding: .8rem 1rem;
            margin-bottom: 1.25rem;
            color: #fca5a5;
            font-size: .83rem;
        }
        .error-box ul { margin: .3rem 0 0 1.1rem; }

        /* ── Underline fields ── */
        .field { margin-bottom: 1.4rem; }
        .field-label {
            display: block;
            font-size: .75rem;
            font-weight: 600;
            color: rgba(255,255,255,.45);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: .55rem;
        }
        .field-label .req { color: #f87171; }
        .field-wrap { position: relative; }
        .field-icon {
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,.3);
            font-size: .85rem;
            pointer-events: none;
            transition: color .2s;
        }
        .field-input {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1.5px solid rgba(255,255,255,.18);
            padding: .5rem 0 .5rem 1.7rem;
            color: white;
            font-size: .9rem;
            font-family: inherit;
            outline: none;
            transition: border-color .25s;
        }
        .field-input::placeholder { color: rgba(255,255,255,.25); }
        .field-input:focus { border-bottom-color: #60a5fa; }
        .field-wrap:focus-within .field-icon { color: #60a5fa; }
        .field-input.is-invalid { border-bottom-color: #f87171; }

        /* ── 2-col grid ── */
        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 1.75rem;
        }

        /* ── Submit ── */
        .btn-submit {
            width: 100%;
            padding: .85rem;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            border: none;
            border-radius: 999px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: .02em;
            box-shadow: 0 8px 24px rgba(37,99,235,.5);
            transition: all .25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            margin-top: .5rem;
        }
        .btn-submit:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            box-shadow: 0 12px 32px rgba(37,99,235,.65);
            transform: translateY(-2px);
        }
        .btn-submit:active { transform: translateY(0); }

        /* ── Footer ── */
        .card-footer {
            text-align: center;
            margin-top: 1.4rem;
            font-size: .85rem;
            color: rgba(255,255,255,.4);
        }
        .card-footer a {
            color: #93c5fd;
            font-weight: 600;
            text-decoration: none;
            transition: color .2s;
        }
        .card-footer a:hover { color: white; }

        .divider {
            height: 1px;
            background: rgba(255,255,255,.08);
            margin: 1.25rem 0;
        }

        @media (max-width: 540px) {
            .card-body { padding: 0 1.5rem 2rem; }
            .card-header { padding: .75rem 1.5rem 1.25rem; }
            .field-row { grid-template-columns: 1fr; gap: 0; }
            .back-link { top: 1rem; left: 1rem; }
        }
    </style>
</head>
<body>

<div class="bg-canvas"></div>
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<a href="{{ route('home') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Trang chủ
</a>

<div class="register-card">
    <div class="progress-bar"></div>

    <div class="steps">
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
    </div>

    <div class="card-header">
        <div class="card-logo">
            <div style="width:52px;height:52px;background:linear-gradient(135deg,#2563eb,#1d4ed8);border-radius:14px;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(37,99,235,.45)">
                <i class="fas fa-user-plus" style="color:white;font-size:1.2rem"></i>
            </div>
        </div>
        <h1 class="card-title">Tạo tài khoản</h1>
        <p class="card-school">Trường CĐ Nghề Đà Nẵng – DANAVTC</p>
        <p class="card-subtitle">Đăng ký để tham gia các câu lạc bộ sinh viên</p>
    </div>

    <div class="card-body">
        @if($errors->any())
            <div class="error-box">
                <i class="fas fa-exclamation-circle"></i>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="field-row">
                <div class="field">
                    <label class="field-label">Họ và tên <span class="req">*</span></label>
                    <div class="field-wrap">
                        <i class="fas fa-user field-icon"></i>
                        <input type="text" name="name"
                            class="field-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            placeholder="Nguyễn Văn A"
                            value="{{ old('name') }}" required>
                    </div>
                </div>
                <div class="field">
                    <label class="field-label">Mã sinh viên <span class="req">*</span></label>
                    <div class="field-wrap">
                        <i class="fas fa-id-badge field-icon"></i>
                        <input type="text" name="student_id"
                            class="field-input {{ $errors->has('student_id') ? 'is-invalid' : '' }}"
                            placeholder="SV001"
                            value="{{ old('student_id') }}" required>
                    </div>
                </div>
            </div>

            <div class="field">
                <label class="field-label">Email <span class="req">*</span></label>
                <div class="field-wrap">
                    <i class="fas fa-envelope field-icon"></i>
                    <input type="email" name="email"
                        class="field-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="email@example.com"
                        value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="field">
                <label class="field-label">Số điện thoại</label>
                <div class="field-wrap">
                    <i class="fas fa-phone field-icon"></i>
                    <input type="text" name="phone"
                        class="field-input"
                        placeholder="0901 234 567"
                        value="{{ old('phone') }}">
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label class="field-label">Mật khẩu <span class="req">*</span></label>
                    <div class="field-wrap">
                        <i class="fas fa-lock field-icon"></i>
                        <input type="password" name="password"
                            class="field-input"
                            placeholder="Tối thiểu 6 ký tự" required>
                    </div>
                </div>
                <div class="field">
                    <label class="field-label">Xác nhận <span class="req">*</span></label>
                    <div class="field-wrap">
                        <i class="fas fa-lock field-icon"></i>
                        <input type="password" name="password_confirmation"
                            class="field-input"
                            placeholder="Nhập lại mật khẩu" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i> Đăng ký tài khoản
            </button>
        </form>

        <div class="divider"></div>

        <div class="card-footer">
            Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
        </div>
    </div>
</div>

</body>
</html>
