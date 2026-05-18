@extends('layouts.app')

@section('title', 'Trang chủ – Hệ thống CLB CĐ Đà Nẵng')

@push('styles')
<style>
    /* ── Page layout: sidebar + main ── */
    .page-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 1.75rem;
        align-items: start;
    }

    /* ── LEFT SIDEBAR ── */
    .sidebar-filter {
        position: sticky;
        top: 96px;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .sf-card {
        background: white;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 12px rgba(37,99,235,.06);
        overflow: hidden;
    }
    .sf-card-head {
        padding: .85rem 1.1rem;
        font-size: .78rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .08em;
        border-bottom: 1px solid #f1f5f9;
        background: #fafbff;
    }
    .sf-card-body { padding: .75rem; }

    /* Search */
    .sf-search {
        position: relative;
    }
    .sf-search input {
        width: 100%;
        padding: .65rem 1rem .65rem 2.4rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: .875rem;
        font-family: inherit;
        background: #f8fafc;
        color: #0f172a;
        transition: all .2s;
    }
    .sf-search input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        background: white;
    }
    .sf-search .si { position:absolute; left:.8rem; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:.85rem; }

    /* Category list */
    .cat-list { display:flex; flex-direction:column; gap:.2rem; }
    .cat-item {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .6rem .85rem;
        border-radius: 10px;
        text-decoration: none;
        color: #475569;
        font-size: .875rem;
        font-weight: 500;
        transition: all .2s;
    }
    .cat-item:hover { background: #eff6ff; color: #2563eb; }
    .cat-item.active { background: #eff6ff; color: #2563eb; font-weight: 700; }
    .cat-item .cat-icon {
        width: 32px; height: 32px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: .85rem; flex-shrink: 0;
    }
    .cat-item .cat-count {
        margin-left: auto;
        font-size: .75rem;
        background: #f1f5f9;
        color: #64748b;
        padding: .15rem .5rem;
        border-radius: 20px;
        font-weight: 600;
    }
    .cat-item.active .cat-count { background: #dbeafe; color: #1d4ed8; }

    /* Stats mini */
    .stats-mini { display:grid; grid-template-columns:1fr 1fr; gap:.6rem; padding:.75rem; }
    .stat-mini {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border-radius: 12px;
        padding: .75rem;
        text-align: center;
    }
    .stat-mini .num { font-size:1.4rem; font-weight:800; color:#1d4ed8; letter-spacing:-.03em; }
    .stat-mini .lbl { font-size:.7rem; color:#64748b; font-weight:500; margin-top:.1rem; }

    /* ── RIGHT MAIN ── */
    .main-col { min-width: 0; }

    /* Hero strip */
    .hero-strip {
        background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #2563eb 100%);
        border-radius: 20px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(37,99,235,.25);
    }
    .hero-strip::before {
        content: '';
        position: absolute; inset: 0;
        background:
            radial-gradient(circle at 85% 20%, rgba(255,255,255,.1), transparent 30%),
            radial-gradient(circle at 10% 80%, rgba(255,255,255,.06), transparent 25%);
        pointer-events: none;
    }
    .hero-strip-orb {
        position: absolute; border-radius: 50%; pointer-events: none;
        width: 200px; height: 200px;
        top: -60px; right: -40px;
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.1);
        animation: orbSpin 8s ease-in-out infinite;
    }
    @keyframes orbSpin { 0%,100%{transform:rotate(0deg) scale(1);} 50%{transform:rotate(15deg) scale(1.08);} }
    .hero-strip-content { position:relative; z-index:1; }
    .hero-strip h1 { font-size:1.5rem; font-weight:800; color:white; letter-spacing:-.03em; margin-bottom:.4rem; }
    .hero-strip p { font-size:.875rem; color:rgba(255,255,255,.75); line-height:1.6; max-width:420px; }
    .hero-strip-btns { position:relative; z-index:1; display:flex; gap:.75rem; flex-shrink:0; flex-wrap:wrap; }
    .hs-btn {
        padding: .65rem 1.25rem; border-radius: 999px;
        font-weight: 700; font-size: .85rem;
        text-decoration: none; transition: all .25s;
        display: inline-flex; align-items: center; gap: .45rem;
        white-space: nowrap;
    }
    .hs-btn-primary { background:white; color:#1d4ed8; box-shadow:0 4px 14px rgba(0,0,0,.15); }
    .hs-btn-primary:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(0,0,0,.2); }
    .hs-btn-outline { background:rgba(255,255,255,.12); color:white; border:1.5px solid rgba(255,255,255,.3); }
    .hs-btn-outline:hover { background:rgba(255,255,255,.22); transform:translateY(-2px); }

    /* Section title */
    .section-title {
        font-size:1.05rem; font-weight:800; color:#0f172a;
        display:flex; align-items:center; gap:.6rem;
        letter-spacing:-.02em; margin-bottom:1.25rem;
    }
    .section-title::after {
        content:''; flex:1; height:2px;
        background:linear-gradient(to right,#bfdbfe,transparent);
        border-radius:2px;
    }
    .section-title .count {
        font-size:.8rem; font-weight:500; color:#64748b; margin-left:.2rem;
    }

    /* Club grid 2-col with horizontal cards */
    .club-grid { display:grid; grid-template-columns:1fr 1fr; gap:1.1rem; }

    .club-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(37,99,235,.06);
        overflow: hidden;
        transition: all .3s ease;
        display: flex;
        flex-direction: column;
    }
    .club-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 36px rgba(37,99,235,.14);
        border-color: #bfdbfe;
    }

    /* Horizontal layout for wider screens */
    @media (min-width: 900px) {
        .club-card { flex-direction: row; }
        .club-img { width: 110px; height: auto; flex-shrink: 0; border-radius: 0; }
        .club-img-inner { width:100%; height:100%; min-height:110px; }
    }

    .club-img {
        height: 130px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        display: flex; align-items: center; justify-content: center;
        position: relative; overflow: hidden; font-size: 2.5rem;
        flex-shrink: 0;
    }
    .club-img-inner { width:100%; height:100%; display:flex; align-items:center; justify-content:center; }
    .club-img img { width:100%; height:100%; object-fit:cover; }
    .club-img .cat-badge { position:absolute; top:.6rem; right:.6rem; }

    .club-body { padding:1rem 1.1rem; flex:1; display:flex; flex-direction:column; }
    .club-name { font-size:.95rem; font-weight:800; color:#0f172a; margin-bottom:.3rem; letter-spacing:-.01em; }
    .club-desc {
        font-size:.82rem; color:#475569; line-height:1.65;
        display:-webkit-box; -webkit-line-clamp:2; line-clamp:2;
        -webkit-box-orient:vertical; box-orient:vertical; overflow:hidden;
        margin-bottom:.75rem; flex:1;
    }
    .club-meta { display:flex; align-items:center; gap:.75rem; font-size:.78rem; color:#64748b; flex-wrap:wrap; margin-bottom:.75rem; }
    .club-actions { display:flex; gap:.5rem; }
    .club-actions .btn { flex:1; justify-content:center; }

    /* News timeline */
    .news-timeline { display:flex; flex-direction:column; gap:0; }
    .news-item {
        display: flex;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid #f1f5f9;
        text-decoration: none;
        color: inherit;
        transition: all .2s;
        position: relative;
    }
    .news-item:last-child { border-bottom: none; }
    .news-item:hover { padding-left: .5rem; }
    .news-item::before {
        content: '';
        position: absolute;
        left: -1.5rem; top: 50%;
        transform: translateY(-50%);
        width: 3px; height: 0;
        background: #2563eb;
        border-radius: 3px;
        transition: height .25s;
    }
    .news-item:hover::before { height: 60%; }
    .news-thumb {
        width: 72px; height: 72px; border-radius: 12px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; overflow: hidden; flex-shrink: 0;
    }
    .news-thumb img { width:100%; height:100%; object-fit:cover; }
    .news-content { flex:1; min-width:0; }
    .news-title {
        font-size:.9rem; font-weight:700; color:#0f172a; line-height:1.4;
        display:-webkit-box; -webkit-line-clamp:2; line-clamp:2;
        -webkit-box-orient:vertical; box-orient:vertical; overflow:hidden;
        margin-bottom:.3rem;
    }
    .news-meta { font-size:.78rem; color:#64748b; }
    .news-excerpt {
        font-size:.8rem; color:#64748b; margin-top:.3rem;
        display:-webkit-box; -webkit-line-clamp:1; line-clamp:1;
        -webkit-box-orient:vertical; box-orient:vertical; overflow:hidden;
    }

    .empty-state { text-align:center; padding:3rem 2rem; color:#64748b; }
    .empty-state .icon { font-size:3rem; margin-bottom:.75rem; }

    /* Responsive */
    @media (max-width:1100px) {
        .page-layout { grid-template-columns: 240px 1fr; }
    }
    @media (max-width:900px) {
        .page-layout { grid-template-columns: 1fr; }
        .sidebar-filter { position:static; }
        .club-grid { grid-template-columns: 1fr; }
        .club-card { flex-direction: column; }
        .club-img { height: 130px; width: auto; }
        .hero-strip { flex-direction:column; align-items:flex-start; }
    }
    @media (max-width:640px) {
        .hero-strip h1 { font-size:1.2rem; }
        .stats-mini { grid-template-columns: repeat(3,1fr); }
    }
</style>
@endpush

@section('content')
<div class="page-layout">

    {{-- ── LEFT SIDEBAR ── --}}
    <aside class="sidebar-filter">

        {{-- Search --}}
        <div class="sf-card">
            <div class="sf-card-head"><i class="fas fa-search"></i> Tìm kiếm</div>
            <div class="sf-card-body">
                <form method="GET" action="{{ route('home') }}" id="searchForm">
                    <div class="sf-search">
                        <i class="fas fa-search si"></i>
                        <input type="text" name="search" id="searchInput"
                               placeholder="Tên câu lạc bộ..."
                               value="{{ $search }}"
                               autocomplete="off">
                        @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Category filter --}}
        <div class="sf-card">
            <div class="sf-card-head"><i class="fas fa-filter"></i> Danh mục</div>
            <div class="sf-card-body">
                <div class="cat-list">
                    <a href="{{ route('home') }}{{ $search ? '?search='.$search : '' }}"
                       class="cat-item {{ !$category ? 'active' : '' }}">
                        <div class="cat-icon" style="background:#eff6ff;color:#2563eb"><i class="fas fa-th"></i></div>
                        Tất cả
                        <span class="cat-count">{{ $stats['clubs'] }}</span>
                    </a>
                    <a href="{{ route('home') }}?category=the_thao{{ $search ? '&search='.$search : '' }}"
                       class="cat-item {{ $category==='the_thao' ? 'active' : '' }}">
                        <div class="cat-icon" style="background:#dcfce7;color:#16a34a"><i class="fas fa-futbol"></i></div>
                        Thể thao
                    </a>
                    <a href="{{ route('home') }}?category=hoc_thuat{{ $search ? '&search='.$search : '' }}"
                       class="cat-item {{ $category==='hoc_thuat' ? 'active' : '' }}">
                        <div class="cat-icon" style="background:#dbeafe;color:#2563eb"><i class="fas fa-book"></i></div>
                        Học thuật
                    </a>
                    <a href="{{ route('home') }}?category=nghe_thuat{{ $search ? '&search='.$search : '' }}"
                       class="cat-item {{ $category==='nghe_thuat' ? 'active' : '' }}">
                        <div class="cat-icon" style="background:#fef3c7;color:#d97706"><i class="fas fa-palette"></i></div>
                        Nghệ thuật
                    </a>
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="sf-card">
            <div class="sf-card-head"><i class="fas fa-chart-bar"></i> Thống kê</div>
            <div class="stats-mini">
                <div class="stat-mini">
                    <div class="num" id="stat-clubs">{{ $stats['clubs'] }}</div>
                    <div class="lbl">CLB</div>
                </div>
                <div class="stat-mini">
                    <div class="num" id="stat-members">{{ $stats['members'] }}</div>
                    <div class="lbl">Thành viên</div>
                </div>
                <div class="stat-mini" style="grid-column:span 2">
                    <div class="num" id="stat-news">{{ $stats['news'] }}</div>
                    <div class="lbl">Tin tức & Sự kiện</div>
                </div>
            </div>
        </div>

    </aside>

    {{-- ── RIGHT MAIN ── --}}
    <div class="main-col">

        {{-- Hero strip --}}
        <div class="hero-strip">
            <div class="hero-strip-orb"></div>
            <div class="hero-strip-content">
                <h1>Khám phá Câu lạc bộ sinh viên</h1>
                <p>Kết nối, học hỏi và phát triển bản thân cùng cộng đồng sinh viên CĐ Đà Nẵng.</p>
            </div>
            <div class="hero-strip-btns">
                @guest
                    <a href="{{ route('register') }}" class="hs-btn hs-btn-primary">
                        <i class="fas fa-user-plus"></i> Đăng ký
                    </a>
                    <a href="{{ route('login') }}" class="hs-btn hs-btn-outline">
                        <i class="fas fa-sign-in-alt"></i> Đăng nhập
                    </a>
                @else
                    <a href="{{ route('registrations.my') }}" class="hs-btn hs-btn-primary">
                        <i class="fas fa-file-alt"></i> Đơn của tôi
                    </a>
                @endguest
            </div>
        </div>

        {{-- Club list --}}
        <div class="section-title">
            <i class="fas fa-users" style="color:#2563eb"></i>
            Danh sách câu lạc bộ
            <span class="count">({{ $clubs->total() }} CLB)</span>
        </div>

        @if($clubs->count())
            <div class="club-grid">
                @foreach($clubs as $club)
                    @php
                        $icons = ['the_thao'=>'⚽','hoc_thuat'=>'📚','nghe_thuat'=>'🎨'];
                        $icon  = $icons[$club->category] ?? '🏫';
                    @endphp
                    <div class="club-card">
                        <div class="club-img">
                            <div class="club-img-inner">
                                @if($club->image)
                                    <img src="{{ asset('storage/'.$club->image) }}" alt="{{ $club->name }}">
                                @else
                                    <span>{{ $icon }}</span>
                                @endif
                            </div>
                            <span class="cat-badge badge badge-{{ $club->category }}">{{ $club->category_label }}</span>
                        </div>
                        <div class="club-body">
                            <div class="club-name">{{ $club->name }}</div>
                            <div class="club-desc">{{ $club->description }}</div>
                            <div class="club-meta">
                                <span><i class="fas fa-users" style="color:#2563eb"></i> {{ $club->member_count }}</span>
                                @if($club->president)
                                    <span><i class="fas fa-user-tie" style="color:#1d4ed8"></i> {{ $club->president }}</span>
                                @endif
                            </div>
                            <div class="club-actions">
                                <a href="{{ route('clubs.show', $club) }}" class="btn btn-outline btn-sm">
                                    <i class="fas fa-eye"></i> Chi tiết
                                </a>
                                @auth
                                    @if(auth()->user()->isStudent())
                                        <a href="{{ route('clubs.show', $club) }}#register" class="btn btn-primary btn-sm">
                                            <i class="fas fa-paper-plane"></i> Đăng ký
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-sign-in-alt"></i> Đăng nhập
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="pagination">{{ $clubs->appends(request()->query())->links() }}</div>
        @else
            <div class="empty-state">
                <div class="icon">🔍</div>
                <p style="font-size:.95rem;font-weight:600">Không tìm thấy câu lạc bộ nào.</p>
                @if($search || $category)
                    <a href="{{ route('home') }}" class="btn btn-secondary mt-2">
                        <i class="fas fa-times"></i> Xóa bộ lọc
                    </a>
                @endif
            </div>
        @endif

        {{-- News timeline --}}
        @if($news->count())
            <div class="section-title" style="margin-top:2.5rem">
                <i class="fas fa-newspaper" style="color:#d97706"></i>
                Tin tức & Sự kiện
            </div>
            <div class="sf-card">
                <div class="sf-card-body" style="padding:0 1rem">
                    <div class="news-timeline">
                        @foreach($news as $item)
                            <div class="news-item">
                                <div class="news-thumb">
                                    @if($item->image)
                                        <img src="{{ asset('storage/'.$item->image) }}" alt="">
                                    @else
                                        <i class="fas fa-newspaper" style="color:#93c5fd"></i>
                                    @endif
                                </div>
                                <div class="news-content">
                                    <div class="news-title">{{ $item->title }}</div>
                                    <div class="news-meta">
                                        @if($item->club)
                                            <span><i class="fas fa-users"></i> {{ $item->club->name }}</span> ·
                                        @endif
                                        <span><i class="fas fa-clock"></i> {{ $item->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="news-excerpt">{{ $item->content }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

    </div>{{-- end main-col --}}
</div>{{-- end page-layout --}}

@push('scripts')
<script>
let searchTimer;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => { document.getElementById('searchForm').submit(); }, 500);
});
function animateCount(el, target) {
    let current = 0;
    const step = Math.ceil(target / 30);
    const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current;
        if (current >= target) clearInterval(timer);
    }, 40);
}
document.addEventListener('DOMContentLoaded', () => {
    animateCount(document.getElementById('stat-clubs'),   {{ $stats['clubs'] }});
    animateCount(document.getElementById('stat-members'), {{ $stats['members'] }});
    animateCount(document.getElementById('stat-news'),    {{ $stats['news'] }});
});
</script>
@endpush
@endsection
