@extends('layouts.vice_president')

@section('title', 'Duyệt đơn đăng ký')
@section('page-title', 'Duyệt đơn đăng ký – ' . $club->name)

@section('content')
{{-- Stats --}}
<div class="grid-4 mb-3">
    <div class="stat-card">
        <div class="stat-icon cyan"><i class="fas fa-file-alt"></i></div>
        <div><div class="stat-value">{{ $stats['total'] }}</div><div class="stat-label">Tổng đơn</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
        <div><div class="stat-value">{{ $stats['pending'] }}</div><div class="stat-label">Đang chờ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-value">{{ $stats['approved'] }}</div><div class="stat-label">Đã duyệt</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
        <div><div class="stat-value">{{ $stats['rejected'] }}</div><div class="stat-label">Từ chối</div></div>
    </div>
</div>

{{-- Filter --}}
<div class="d-flex justify-between align-center mb-2 flex-wrap gap-1">
    <form method="GET" style="display:flex;gap:.75rem">
        <select name="status" class="form-control" style="width:180px" onchange="this.form.submit()">
            <option value="">Tất cả trạng thái</option>
            <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>⏳ Đang chờ duyệt</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>✅ Đã duyệt</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>❌ Từ chối</option>
        </select>
    </form>
    <div class="text-sm text-muted">Tổng: <strong>{{ $registrations->total() }}</strong> đơn</div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fas fa-file-alt" style="color:#0891b2"></i>
            Danh sách đơn đăng ký –
            <span style="color:#0891b2">{{ $club->name }}</span>
        </span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Sinh viên</th>
                    <th>Lý do đăng ký</th>
                    <th>Ngày gửi</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $i => $reg)
                    <tr>
                        <td class="text-muted">{{ $registrations->firstItem() + $i }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:.75rem">
                                <div style="width:36px;height:36px;background:linear-gradient(135deg,#0891b2,#7c3aed);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.85rem;flex-shrink:0">
                                    {{ strtoupper(substr($reg->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:.875rem">{{ $reg->user->name }}</div>
                                    <div style="font-size:.75rem;color:#94a3b8">
                                        {{ $reg->user->profile?->student_id ?? '–' }} · {{ $reg->user->profile?->phone ?? $reg->user->email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td style="max-width:220px">
                            <div style="font-size:.82rem;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                {{ $reg->motivation ?: '–' }}
                            </div>
                        </td>
                        <td style="font-size:.8rem;color:#94a3b8;white-space:nowrap">
                            {{ $reg->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $reg->status_color }}">
                                @if($reg->status === 'pending')     <i class="fas fa-clock"></i>
                                @elseif($reg->status === 'approved') <i class="fas fa-check"></i>
                                @else                                <i class="fas fa-times"></i>
                                @endif
                                {{ $reg->status_label }}
                            </span>
                            @if($reg->admin_note)
                                <div style="font-size:.75rem;color:#94a3b8;margin-top:.2rem">{{ $reg->admin_note }}</div>
                            @endif
                        </td>
                        <td>
                            @if($reg->status === 'pending')
                                <div style="display:flex;gap:.4rem">
                                    <form method="POST" action="{{ route('vice_president.registrations.approve', $reg) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Duyệt
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger"
                                            onclick="showRejectModal({{ $reg->id }})">
                                        <i class="fas fa-times"></i> Từ chối
                                    </button>
                                </div>
                            @else
                                <span style="font-size:.78rem;color:#94a3b8">
                                    {{ $reg->reviewed_at ? $reg->reviewed_at->format('d/m/Y') : '–' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:3rem;color:#94a3b8">
                            <div style="font-size:2rem;margin-bottom:.5rem">📋</div>
                            Không có đơn nào
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">{{ $registrations->appends(request()->query())->links() }}</div>

{{-- Reject Modal --}}
<div id="rejectModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
    <div style="background:white;border-radius:16px;padding:2rem;width:100%;max-width:440px;margin:1rem;box-shadow:0 25px 50px rgba(0,0,0,.25)">
        <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem">
            <i class="fas fa-times-circle" style="color:#dc2626"></i> Từ chối đơn đăng ký
        </h3>
        <p style="font-size:.875rem;color:#64748b;margin-bottom:1.25rem">Sinh viên sẽ nhận được thông báo từ chối.</p>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Lý do từ chối <span style="color:#94a3b8;font-weight:400">(tùy chọn)</span></label>
                <textarea name="admin_note" class="form-control" rows="3"
                          placeholder="VD: Số lượng thành viên đã đủ..."></textarea>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end">
                <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">
                    <i class="fas fa-arrow-left"></i> Hủy
                </button>
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-times"></i> Xác nhận từ chối
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showRejectModal(id) {
    document.getElementById('rejectForm').action = '/vice-president/registrations/' + id + '/reject';
    document.getElementById('rejectModal').style.display = 'flex';
}
function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}
</script>
@endpush
@endsection
