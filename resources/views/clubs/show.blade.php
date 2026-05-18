@extends('layouts.app')

@section('title', $club->name . ' – Chi tiết CLB')

@push('styles')
<style>
    /* ── Hero ── */
    .club-hero {
        background: linear-gradient(135deg, #1e3a8a, #2563eb, #7c3aed);
        border-radius: 20px; padding: 2.5rem; color: white;
        margin-bottom: 2rem; display: flex; gap: 2rem; align-items: center;
        position: relative; overflow: hidden;
        box-shadow: 0 8px 32px rgba(37,99,235,.3);
    }
    .club-hero::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(circle at 80% 20%, rgba(255,255,255,.08), transparent 40%);
        pointer-events: none;
    }
    .club-hero-icon {
        width: 100px; height: 100px;
        background: rgba(255,255,255,.15); border-radius: 20px;
        display: flex; align-items: center; justify-content: center;
        font-size: 3rem; flex-shrink: 0; overflow: hidden;
        border: 2px solid rgba(255,255,255,.2);
        backdrop-filter: blur(10px);
    }
    .club-hero-icon img { width: 100%; height: 100%; object-fit: cover; }
    .club-hero-info { flex: 1; position: relative; z-index: 1; }
    .club-hero-info h1 { font-size: 1.8rem; font-weight: 800; margin-bottom: .5rem; letter-spacing: -.03em; }
    .club-hero-info .meta {
        display: flex; gap: 1.5rem; flex-wrap: wrap;
        margin-top: 1rem; font-size: .875rem; opacity: .85;
    }
    .club-hero-info .meta span { display: flex; align-items: center; gap: .4rem; }

    /* ── Layout ── */
    .detail-layout { display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; align-items: start; }

    /* ── Section card ── */
    .section-card {
        background: white; border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(37,99,235,.06);
        overflow: hidden; margin-bottom: 1.25rem;
    }
    .section-card:last-child { margin-bottom: 0; }
    .section-head {
        padding: 1rem 1.5rem; border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; justify-content: space-between;
        background: #fafbff;
    }
    .section-head-title {
        font-size: .95rem; font-weight: 700; color: #0f172a;
        display: flex; align-items: center; gap: .6rem;
    }
    .section-body { padding: 1.5rem; }

    /* ── Info rows ── */
    .info-row {
        display: flex; gap: .75rem; padding: .7rem 0;
        border-bottom: 1px solid #f8fafc;
    }
    .info-row:last-child { border-bottom: none; padding-bottom: 0; }
    .info-row .lbl { font-size: .8rem; color: #94a3b8; min-width: 110px; flex-shrink: 0; display: flex; align-items: center; gap: .4rem; }
    .info-row .val { font-size: .9rem; font-weight: 500; color: #0f172a; }

    /* ── News ── */
    .news-list { display: flex; flex-direction: column; gap: 0; }
    .news-item {
        padding: .85rem 0; border-bottom: 1px solid #f1f5f9;
        display: flex; gap: .85rem;
    }
    .news-item:last-child { border-bottom: none; padding-bottom: 0; }
    .news-thumb {
        width: 60px; height: 60px; border-radius: 10px; flex-shrink: 0;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem; overflow: hidden;
    }
    .news-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .news-title { font-size: .875rem; font-weight: 700; color: #0f172a; line-height: 1.4; margin-bottom: .25rem; }
    .news-excerpt {
        font-size: .78rem; color: #64748b; line-height: 1.5;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .news-time { font-size: .72rem; color: #94a3b8; margin-top: .25rem; }

    /* ── Register box ── */
    .register-box {
        background: linear-gradient(135deg, #f0f9ff, #ede9fe);
        border: 1px solid #bae6fd; border-radius: 16px; padding: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .register-box h3 { font-size: 1rem; font-weight: 700; margin-bottom: 1rem; color: #0f172a; }
    .status-box { border-radius: 12px; padding: 1.1rem; text-align: center; }
    .status-pending  { background: #fef3c7; border: 1px solid #fde68a; color: #b45309; }
    .status-approved { background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; }
    .status-rejected { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; }

    /* ── Members ── */
    .member-list { display: flex; flex-direction: column; gap: .5rem; }
    .member-item {
        display: flex; align-items: center; gap: .75rem;
        padding: .6rem .75rem; border-radius: 10px; background: #f8fafc;
        border: 1px solid #f1f5f9; transition: all .2s;
    }
    .member-item:hover { background: #eff6ff; border-color: #bfdbfe; }
    .member-avatar {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700; font-size: .85rem; flex-shrink: 0;
    }
    .member-name { font-size: .875rem; font-weight: 600; color: #0f172a; }
    .member-id   { font-size: .72rem; color: #94a3b8; }

    /* ── Ban điều hành ── */
    .board-grid { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
    .board-item {
        background: linear-gradient(135deg, #f8fafc, #eff6ff);
        border: 1px solid #e2e8f0; border-radius: 12px;
        padding: .85rem 1rem; text-align: center;
    }
    .board-item .b-icon { font-size: 1.5rem; margin-bottom: .35rem; }
    .board-item .b-role { font-size: .7rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: .06em; margin-bottom: .2rem; }
    .board-item .b-name { font-size: .875rem; font-weight: 700; color: #0f172a; }

    @media (max-width: 900px) {
        .detail-layout { grid-template-columns: 1fr; }
        .club-hero { flex-direction: column; padding: 1.5rem; }
        .club-hero-info h1 { font-size: 1.4rem; }
        .board-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
        .club-hero-icon { width: 70px; height: 70px; font-size: 2rem; }
        .club-hero-info .meta { gap: .75rem; }
    }
</style>
@endpush

@section('content')

{{-- ── Hero ── --}}
<div class="club-hero">
    <div class="club-hero-icon">
        @if($club->image)
            <img src="{{ asset('storage/'.$club->image) }}" alt="{{ $club->name }}">
        @else
            @php $icons = ['the_thao' => '⚽', 'hoc_thuat' => '📚', 'nghe_thuat' => '🎨']; @endphp
            {{ $icons[$club->category] ?? '🏫' }}
        @endif
    </div>
    <div class="club-hero-info">
        <span class="badge badge-{{ $club->category }}" style="margin-bottom:.5rem">{{ $club->category_label }}</span>
        <h1>{{ $club->name }}</h1>
        <div class="meta">
            <span><i class="fas fa-users"></i> {{ $club->member_count }} thành viên</span>
            @if($club->president)
                <span><i class="fas fa-user-tie"></i> CN: {{ $club->president }}</span>
            @endif
            @if($club->advisor)
                <span><i class="fas fa-chalkboard-teacher"></i> GV: {{ $club->advisor }}</span>
            @endif
            @if($club->email)
                <span><i class="fas fa-envelope"></i> {{ $club->email }}</span>
            @endif
        </div>
    </div>
</div>

<div class="detail-layout">

    {{-- ── CỘT TRÁI: Mô tả, Hoạt động, Tin tức ── --}}
    <div>

        {{-- 1. Giới thiệu / Mô tả ── --}}
        <div class="section-card">
            <div class="section-head">
                <span class="section-head-title">
                    <i class="fas fa-info-circle" style="color:#2563eb"></i> Giới thiệu
                </span>
            </div>
            <div class="section-body">
                <p style="line-height:1.85;color:#374151;font-size:.9rem">{{ $club->description }}</p>
            </div>
        </div>

        {{-- 2. Ban điều hành ── --}}
        <div class="section-card">
            <div class="section-head">
                <span class="section-head-title">
                    <i class="fas fa-crown" style="color:#d97706"></i> Ban điều hành
                </span>
            </div>
            <div class="section-body">
                <div class="board-grid">
                    @if($club->president)
                        <div class="board-item">
                            <div class="b-icon">👑</div>
                            <div class="b-role">Chủ nhiệm</div>
                            <div class="b-name">{{ $club->president }}</div>
                        </div>
                    @endif
                    @if($club->advisor)
                        <div class="board-item">
                            <div class="b-icon">🎓</div>
                            <div class="b-role">Giáo viên cố vấn</div>
                            <div class="b-name">{{ $club->advisor }}</div>
                        </div>
                    @endif
                    @if($club->email)
                        <div class="board-item" style="grid-column: span {{ ($club->president && $club->advisor) ? '1' : '2' }}">
                            <div class="b-icon">📧</div>
                            <div class="b-role">Email liên hệ</div>
                            <div class="b-name" style="font-size:.8rem">{{ $club->email }}</div>
                        </div>
                    @endif
                    @if($club->phone)
                        <div class="board-item">
                            <div class="b-icon">📞</div>
                            <div class="b-role">Điện thoại</div>
                            <div class="b-name">{{ $club->phone }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- 3. Tin tức CLB ── --}}
        @if($club->news->count())
            <div class="section-card">
                <div class="section-head">
                    <span class="section-head-title">
                        <i class="fas fa-newspaper" style="color:#d97706"></i> Tin tức CLB
                    </span>
                </div>
                <div class="section-body" style="padding-top:.75rem;padding-bottom:.75rem">
                    <div class="news-list">
                        @foreach($club->news as $item)
                            <div class="news-item">
                                <div class="news-thumb">
                                    @if($item->image)
                                        <img src="{{ asset('storage/'.$item->image) }}" alt="">
                                    @else
                                        <i class="fas fa-newspaper" style="color:#93c5fd"></i>
                                    @endif
                                </div>
                                <div style="flex:1;min-width:0">
                                    <div class="news-title">{{ $item->title }}</div>
                                    <div class="news-excerpt">{{ $item->content }}</div>
                                    <div class="news-time"><i class="fas fa-clock"></i> {{ $item->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

    </div>

    {{-- ── CỘT PHẢI: Đăng ký, Lịch sinh hoạt, Thành viên ── --}}
    <div>

        {{-- Đăng ký tham gia ── --}}
        <div id="register" class="register-box">
            <h3><i class="fas fa-paper-plane" style="color:#2563eb"></i> Đăng ký tham gia</h3>

            @auth
                @if(auth()->user()->isAdmin() || auth()->user()->isPresident() || auth()->user()->isVicePresident())
                    <div class="status-box" style="background:#f1f5f9;border:1px solid #e2e8f0;color:#64748b">
                        <i class="fas fa-shield-alt fa-2x" style="margin-bottom:.5rem;display:block"></i>
                        <small>Tài khoản quản lý không thể đăng ký CLB</small>
                    </div>
                @elseif($userRegistration)
                    <div class="status-box status-{{ $userRegistration->status }}">
                        @if($userRegistration->status === 'pending')
                            <i class="fas fa-clock fa-2x" style="margin-bottom:.5rem;display:block"></i>
                            <strong>Đang chờ duyệt</strong>
                            <p style="font-size:.82rem;margin-top:.4rem">Đơn của bạn đang được xem xét</p>
                        @elseif($userRegistration->status === 'approved')
                            <i class="fas fa-check-circle fa-2x" style="margin-bottom:.5rem;display:block"></i>
                            <strong>Đã được duyệt ✓</strong>
                            <p style="font-size:.82rem;margin-top:.4rem">Chúc mừng! Bạn là thành viên CLB</p>
                        @else
                            <i class="fas fa-times-circle fa-2x" style="margin-bottom:.5rem;display:block"></i>
                            <strong>Đơn bị từ chối</strong>
                            @if($userRegistration->admin_note)
                                <p style="font-size:.82rem;margin-top:.4rem">{{ $userRegistration->admin_note }}</p>
                            @endif
                        @endif
                    </div>
                @else
                    <form method="POST" action="{{ route('registrations.store', $club) }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Lý do muốn tham gia</label>
                            <textarea name="motivation" class="form-control" rows="4"
                                      placeholder="Chia sẻ lý do bạn muốn tham gia CLB này...">{{ old('motivation') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
                            <i class="fas fa-paper-plane"></i> Gửi đơn đăng ký
                        </button>
                    </form>
                @endif
            @else
                <p style="font-size:.875rem;color:#64748b;margin-bottom:1rem">Đăng nhập để đăng ký tham gia CLB này.</p>
                <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;justify-content:center">
                    <i class="fas fa-sign-in-alt"></i> Đăng nhập ngay
                </a>
            @endauth
        </div>

        {{-- Thành viên ── --}}
        @if($members->count())
            <div class="section-card">
                <div class="section-head">
                    <span class="section-head-title">
                        <i class="fas fa-users" style="color:#16a34a"></i> Thành viên
                    </span>
                    <span class="badge badge-success">{{ $club->member_count }}</span>
                </div>
                <div class="section-body">
                    <div class="member-list">
                        @foreach($members as $member)
                            <div class="member-item">
                                <div class="member-avatar">{{ strtoupper(substr($member->user->name, 0, 1)) }}</div>
                                <div>
                                    <div class="member-name">{{ $member->user->name }}</div>
                                    <div class="member-id">{{ $member->user->profile?->student_id ?? $member->role }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

<div style="margin-top:1.5rem">
    <a href="{{ route('home') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại danh sách CLB
    </a>
</div>

@endsection
