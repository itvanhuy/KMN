@extends('layouts.app')

@section('title', 'Đơn đăng ký của tôi')

@push('styles')
<style>
    .reg-card { background:white; border-radius:14px; border:1px solid #e2e8f0; padding:1.1rem 1.25rem; margin-bottom:.75rem; display:flex; align-items:center; gap:1rem; box-shadow:0 1px 3px rgba(0,0,0,.05); transition:all .2s; }
    .reg-card:hover { box-shadow:0 4px 15px rgba(0,0,0,.08); transform:translateX(3px); }
    .reg-icon { width:46px; height:46px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0; }
    .reg-body { flex:1; min-width:0; }
    .reg-name { font-weight:700; font-size:.95rem; color:#0f172a; }
    .reg-meta { font-size:.78rem; color:#94a3b8; margin-top:.15rem; }
    .reg-status { flex-shrink:0; text-align:right; }
    @media (max-width:640px) { .reg-card { flex-wrap:wrap; } }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex justify-between align-center mb-3 flex-wrap gap-1">
    <div>
        <h2 style="font-size:1.2rem;font-weight:700">Đơn đăng ký của tôi</h2>
        <p class="text-muted text-sm">Theo dõi trạng thái các đơn đăng ký CLB</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Đăng ký thêm CLB
    </a>
</div>

{{-- Danh sách đơn --}}
@if($registrations->count())
    @foreach($registrations as $reg)
        @php
            $icons    = ['the_thao' => '⚽', 'hoc_thuat' => '📚', 'nghe_thuat' => '🎨'];
            $bgColors = ['the_thao' => '#dcfce7', 'hoc_thuat' => '#dbeafe', 'nghe_thuat' => '#fef3c7'];
            $icon = $icons[$reg->club->category] ?? '🏫';
            $bg   = $bgColors[$reg->club->category] ?? '#f1f5f9';
        @endphp
        <div class="reg-card">
            <div class="reg-icon" style="background:{{ $bg }}">{{ $icon }}</div>
            <div class="reg-body">
                <div class="reg-name">{{ $reg->club->name }}</div>
                <div class="reg-meta">
                    <span class="badge badge-{{ $reg->club->category }}" style="font-size:.7rem">{{ $reg->club->category_label }}</span>
                    <span style="margin-left:.5rem"><i class="fas fa-clock"></i> {{ $reg->created_at->format('d/m/Y H:i') }}</span>
                    @if($reg->motivation)
                        <span style="margin-left:.5rem;display:inline-block;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;vertical-align:bottom">
                            "{{ $reg->motivation }}"
                        </span>
                    @endif
                </div>
                @if($reg->admin_note)
                    <div style="font-size:.78rem;color:#64748b;margin-top:.25rem;background:#f8fafc;padding:.3rem .6rem;border-radius:6px;border-left:3px solid #e2e8f0">
                        <i class="fas fa-comment-alt"></i> {{ $reg->admin_note }}
                    </div>
                @endif
            </div>
            <div class="reg-status">
                <span class="badge badge-{{ $reg->status_color }}" style="font-size:.8rem;padding:.35rem .8rem">
                    @if($reg->status === 'pending')      <i class="fas fa-clock"></i>
                    @elseif($reg->status === 'approved') <i class="fas fa-check-circle"></i>
                    @else                                <i class="fas fa-times-circle"></i>
                    @endif
                    {{ $reg->status_label }}
                </span>
                @if($reg->reviewed_at)
                    <div style="font-size:.72rem;color:#94a3b8;margin-top:.25rem">{{ $reg->reviewed_at->format('d/m/Y') }}</div>
                @endif
            </div>
        </div>
    @endforeach
    <div class="pagination">{{ $registrations->links() }}</div>
@else
    <div class="card">
        <div class="card-body text-center" style="padding:4rem">
            <div style="font-size:3.5rem;margin-bottom:1rem">📋</div>
            <h3 style="font-size:1.1rem;font-weight:600;margin-bottom:.5rem">Chưa có đơn đăng ký nào</h3>
            <p class="text-muted text-sm mb-2">Hãy khám phá và đăng ký tham gia các câu lạc bộ phù hợp với bạn.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">
                <i class="fas fa-search"></i> Khám phá CLB
            </a>
        </div>
    </div>
@endif

@endsection
