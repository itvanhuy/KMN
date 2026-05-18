@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    /* ── Stat cards 3D ───────────────────────────────────────────────────── */
    .stat-card {
        position:relative; overflow:hidden; transition:transform .3s ease, box-shadow .3s ease;
        transform-style:preserve-3d;
    }
    .stat-card:hover {
        transform:translateY(-5px) rotateX(3deg);
        box-shadow:0 1px 0 rgba(255,255,255,.8) inset, 0 25px 50px rgba(14,165,233,.22) !important;
    }
    .stat-card .trend { position:absolute; bottom:.75rem; right:1rem; font-size:.72rem; font-weight:700; }
    .trend-up   { color:#10b981; }
    .trend-down { color:#ef4444; }

    /* ── Smart alert ─────────────────────────────────────────────────────── */
    .alert-smart { border-radius:14px; padding:1rem 1.25rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; font-size:.9rem; animation:slideIn .4s ease; }
    .alert-smart.warning { background:linear-gradient(135deg,rgba(245,158,11,.08),rgba(217,119,6,.05)); border:1px solid rgba(245,158,11,.3); color:#92400e; }
    .alert-smart.success { background:linear-gradient(135deg,rgba(16,185,129,.08),rgba(5,150,105,.05)); border:1px solid rgba(16,185,129,.3); color:#065f46; }
    .alert-smart .icon { font-size:1.4rem; flex-shrink:0; }
    @keyframes slideIn { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }

    /* ── Chart cards ─────────────────────────────────────────────────────── */
    .chart-card {
        background:white; border-radius:16px;
        border:1px solid #e0f2fe;
        box-shadow:0 4px 6px -1px rgba(14,165,233,.06), 0 10px 30px rgba(14,165,233,.08);
        padding:1.35rem;
        transition:transform .25s, box-shadow .25s;
    }
    .chart-card:hover { transform:translateY(-2px); box-shadow:0 8px 40px rgba(14,165,233,.15); }
    .chart-card .chart-title { font-size:.9rem; font-weight:700; color:#0f172a; margin-bottom:1rem; display:flex; align-items:center; gap:.5rem; letter-spacing:-.01em; }
    .realtime-dot { width:8px; height:8px; background:#10b981; border-radius:50%; display:inline-block; animation:pulse 2s infinite; margin-left:auto; box-shadow:0 0 6px rgba(16,185,129,.5); }
    @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.4)} }

    /* ── Progress bars ───────────────────────────────────────────────────── */
    .progress-bar-wrap { background:#f0f9ff; border-radius:20px; height:7px; overflow:hidden; margin-top:.4rem; }
    .progress-bar-fill { height:100%; border-radius:20px; transition:width .9s cubic-bezier(.4,0,.2,1); }

    /* ── Club ranking rows ───────────────────────────────────────────────── */
    .club-row { display:flex; align-items:center; gap:.75rem; padding:.65rem 0; border-bottom:1px solid #f0f9ff; transition:background .15s; border-radius:8px; }
    .club-row:last-child { border-bottom:none; }
    .club-row:hover { background:#f0f9ff; padding-left:.5rem; }
    .club-row .rank { width:26px; height:26px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:.72rem; font-weight:800; flex-shrink:0; }
    .rank-1 { background:linear-gradient(135deg,#fef3c7,#fde68a); color:#b45309; box-shadow:0 2px 8px rgba(245,158,11,.3); }
    .rank-2 { background:linear-gradient(135deg,#f1f5f9,#e2e8f0); color:#475569; }
    .rank-3 { background:linear-gradient(135deg,#fef3c7,#fed7aa); color:#92400e; }
    .rank-n { background:#f8fafc; color:#94a3b8; }

    /* ── Quick action buttons ────────────────────────────────────────────── */
    .quick-btn {
        display:inline-flex; align-items:center; gap:.5rem;
        padding:.6rem 1.25rem; border-radius:20px; font-size:.875rem; font-weight:600;
        text-decoration:none; transition:all .25s; border:none; cursor:pointer;
        letter-spacing:.01em;
    }
</style>
@endpush

@section('content')

{{-- Smart Alert (real-time) --}}
<div id="smartAlert"></div>

{{-- Stats Grid --}}
<div class="grid-6 mb-3" id="statsGrid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div><div class="stat-value" id="s-clubs">{{ $stats['clubs'] }}</div><div class="stat-label">Câu lạc bộ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-user-graduate"></i></div>
        <div><div class="stat-value" id="s-students">{{ $stats['students'] }}</div><div class="stat-label">Sinh viên</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-id-card"></i></div>
        <div><div class="stat-value" id="s-members">{{ $stats['members'] }}</div><div class="stat-label">Thành viên CLB</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-file-alt"></i></div>
        <div><div class="stat-value" id="s-regs">{{ $stats['registrations'] }}</div><div class="stat-label">Tổng đơn</div></div>
    </div>
    <div class="stat-card" style="cursor:pointer" onclick="window.location='/admin/registrations?status=pending'">
        <div class="stat-icon red"><i class="fas fa-clock"></i></div>
        <div><div class="stat-value" id="s-pending">{{ $stats['pending'] }}</div><div class="stat-label">Chờ duyệt</div></div>
        @if($stats['pending'] > 0)
            <span class="trend trend-down"><i class="fas fa-exclamation-triangle"></i> Cần xử lý</span>
        @endif
    </div>
    <div class="stat-card">
        <div class="stat-icon cyan"><i class="fas fa-newspaper"></i></div>
        <div><div class="stat-value" id="s-news">{{ $stats['news'] }}</div><div class="stat-label">Tin tức</div></div>
    </div>
</div>

{{-- Charts Row --}}
<div class="grid-3 mb-3" style="grid-template-columns:1fr 1fr 1fr">
    {{-- Biểu đồ tròn: trạng thái đơn --}}
    <div class="chart-card">
        <div class="chart-title">
            <i class="fas fa-chart-pie" style="color:#7c3aed"></i> Tỉ lệ đơn đăng ký
            <span class="realtime-dot" title="Cập nhật tự động"></span>
        </div>
        <canvas id="pieChart" height="200"></canvas>
        <div style="display:flex;justify-content:center;gap:1rem;margin-top:.75rem;font-size:.75rem;font-weight:600">
            <span><span style="display:inline-block;width:10px;height:10px;background:#10b981;border-radius:50%;margin-right:.3rem"></span>Duyệt</span>
            <span><span style="display:inline-block;width:10px;height:10px;background:#f59e0b;border-radius:50%;margin-right:.3rem"></span>Chờ</span>
            <span><span style="display:inline-block;width:10px;height:10px;background:#ef4444;border-radius:50%;margin-right:.3rem"></span>Từ chối</span>
        </div>
    </div>

    {{-- Biểu đồ đường: 7 ngày --}}
    <div class="chart-card">
        <div class="chart-title">
            <i class="fas fa-chart-line" style="color:#0ea5e9"></i> Đơn đăng ký 7 ngày
            <span class="realtime-dot" title="Cập nhật tự động"></span>
        </div>
        <canvas id="lineChart" height="200"></canvas>
    </div>

    {{-- Biểu đồ cột: thành viên CLB --}}
    <div class="chart-card">
        <div class="chart-title">
            <i class="fas fa-chart-bar" style="color:#f59e0b"></i> Thành viên theo CLB
        </div>
        <canvas id="barChart" height="200"></canvas>
    </div>
</div>

{{-- Bottom Row --}}
<div class="grid-2">
    {{-- Đơn gần đây --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-file-alt" style="color:#0ea5e9"></i> Đơn đăng ký gần đây</span>
            <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-secondary">Xem tất cả</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Sinh viên</th><th>CLB</th><th>Trạng thái</th></tr></thead>
                <tbody>
                    @foreach($recentRegistrations as $reg)
                        <tr>
                            <td>
                                <div style="font-weight:700;font-size:.875rem">{{ $reg->user->name }}</div>
                                <div style="font-size:.75rem;color:#94a3b8">{{ $reg->user->profile?->student_id ?? '–' }}</div>
                            </td>
                            <td style="font-size:.875rem">{{ $reg->club->name }}</td>
                            <td><span class="badge badge-{{ $reg->status_color }}">{{ $reg->status_label }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Xếp hạng CLB --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-trophy" style="color:#f59e0b"></i> Xếp hạng CLB</span>
        </div>
        <div class="card-body">
            @php $maxMembers = $clubStats->max('members_count') ?: 1; @endphp
            @foreach($clubStats->sortByDesc('members_count') as $i => $club)
                <div class="club-row">
                    <div class="rank rank-{{ $i < 3 ? $i+1 : 'n' }}">{{ $i+1 }}</div>
                    <div style="flex:1;min-width:0">
                        <div style="font-size:.85rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#0f172a">{{ $club->name }}</div>
                        <div class="progress-bar-wrap">
                            <div class="progress-bar-fill"
                                 style="width:{{ $maxMembers > 0 ? round($club->members_count/$maxMembers*100) : 0 }}%;
                                        background:linear-gradient(135deg,{{ ['#0ea5e9,#0284c7','#7c3aed,#6d28d9','#10b981,#059669','#f59e0b,#d97706','#ef4444,#dc2626','#0891b2,#0e7490'][$i % 6] }})">
                            </div>
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0">
                        <div style="font-size:.9rem;font-weight:800;color:#0f172a">{{ $club->members_count }}</div>
                        <div style="font-size:.72rem;color:#94a3b8">thành viên</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="card mt-3">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-bolt" style="color:#f59e0b"></i> Thao tác nhanh</span>
    </div>
    <div class="card-body">
        <div style="display:flex;gap:.75rem;flex-wrap:wrap">
            <a href="{{ route('admin.clubs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm CLB mới
            </a>
            <a href="{{ route('admin.registrations.index') }}?status=pending" class="btn btn-warning">
                <i class="fas fa-clock"></i> Duyệt đơn chờ
                <span id="qa-pending" style="background:rgba(255,255,255,.3);padding:.1rem .45rem;border-radius:10px;font-size:.8rem;font-weight:700">{{ $stats['pending'] }}</span>
            </a>
            <a href="{{ route('admin.news.create') }}" class="btn btn-success">
                <i class="fas fa-newspaper"></i> Đăng tin tức
            </a>
            <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">
                <i class="fas fa-id-card"></i> Quản lý thành viên
            </a>
            <a href="{{ route('admin.presidents.index') }}" class="btn btn-secondary" style="background:rgba(124,58,237,.1);color:#7c3aed;border-color:rgba(124,58,237,.2)">
                <i class="fas fa-user-tie"></i> Tài khoản chủ nhiệm
            </a>
            <a href="{{ route('admin.vice_presidents.index') }}" class="btn btn-secondary" style="background:rgba(8,145,178,.1);color:#0891b2;border-color:rgba(8,145,178,.2)">
                <i class="fas fa-user-shield"></i> Tài khoản phó CN
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ── Dữ liệu ban đầu từ server ─────────────────────────────────────────────────
const pieData     = @json($pieData);
const barData     = @json($barData);
const timelineData= @json($timeline);

// ── Biểu đồ tròn ─────────────────────────────────────────────────────────────
const pieCtx = document.getElementById('pieChart').getContext('2d');
const pieChart = new Chart(pieCtx, {
    type: 'doughnut',
    data: {
        labels: pieData.labels,
        datasets: [{ data: pieData.data, backgroundColor: pieData.colors, borderWidth: 3, borderColor: '#fff' }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        cutout: '68%'
    }
});

// ── Biểu đồ đường ─────────────────────────────────────────────────────────────
const lineCtx = document.getElementById('lineChart').getContext('2d');
const lineChart = new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: timelineData.map(d => d.date),
        datasets: [{
            label: 'Đơn đăng ký',
            data: timelineData.map(d => d.count),
            borderColor: '#0ea5e9', backgroundColor: 'rgba(14,165,233,.1)',
            borderWidth: 2.5, fill: true, tension: .4,
            pointBackgroundColor: '#0ea5e9', pointRadius: 4, pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f0f9ff' } },
            x: { grid: { display: false } }
        }
    }
});

// ── Biểu đồ cột ───────────────────────────────────────────────────────────────
const barCtx = document.getElementById('barChart').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: barData.labels,
        datasets: [
            { label: 'Thành viên', data: barData.members, backgroundColor: 'rgba(14,165,233,.75)', borderRadius: 7 },
            { label: 'Đơn đăng ký', data: barData.regs, backgroundColor: 'rgba(124,58,237,.55)', borderRadius: 7 }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, usePointStyle: true } } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f0f9ff' } },
            x: { grid: { display: false } }
        }
    }
});

// ── Real-time polling (mỗi 15 giây) ──────────────────────────────────────────
function updateStats() {
    fetch('/api/stats/dashboard', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(data => {
            // Cập nhật số liệu
            document.getElementById('s-clubs').textContent    = data.clubs;
            document.getElementById('s-students').textContent = data.students;
            document.getElementById('s-members').textContent  = data.members;
            document.getElementById('s-regs').textContent     = data.registrations;
            document.getElementById('s-pending').textContent  = data.pending;
            document.getElementById('s-news').textContent     = data.news;
            document.getElementById('qa-pending').textContent = data.pending;

            // Cập nhật biểu đồ tròn
            pieChart.data.datasets[0].data = [data.approved, data.pending, data.rejected];
            pieChart.update('none');

            // Smart alert
            const alertBox = document.getElementById('smartAlert');
            if (data.alert) {
                alertBox.innerHTML = `
                    <div class="alert-smart warning">
                        <span class="icon">⚠️</span>
                        <div><strong>Cảnh báo:</strong> ${data.alert}
                        <a href="/admin/registrations?status=pending" style="margin-left:.5rem;color:#92400e;font-weight:700">Xử lý ngay →</a></div>
                    </div>`;
            } else {
                alertBox.innerHTML = `
                    <div class="alert-smart success">
                        <span class="icon">✅</span>
                        <div>Tất cả đơn đăng ký đã được xử lý. Hệ thống hoạt động bình thường.</div>
                    </div>`;
            }

            // Cập nhật badge notification trên topbar
            const badge = document.querySelector('.topbar-actions span[style*="background:var(--danger)"]');
            if (badge) badge.textContent = data.pending;
        })
        .catch(() => {}); // Bỏ qua lỗi mạng
}

// Chạy ngay và lặp mỗi 15s
updateStats();
setInterval(updateStats, 15000);

// Cập nhật timeline mỗi 30s
function updateTimeline() {
    fetch('/api/stats/registrations-timeline', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(data => {
            lineChart.data.labels = data.map(d => d.date);
            lineChart.data.datasets[0].data = data.map(d => d.count);
            lineChart.update('none');
        }).catch(() => {});
}
setInterval(updateTimeline, 30000);
</script>
@endpush
@endsection
