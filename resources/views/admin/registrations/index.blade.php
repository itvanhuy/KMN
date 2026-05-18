@extends('layouts.admin')

@section('title', 'Duyệt đơn đăng ký')
@section('page-title', 'Quản lý Đơn đăng ký')

@section('content')
<div class="d-flex justify-between align-center mb-3 flex-wrap gap-1">
    <form method="GET" style="display:flex;gap:.75rem;flex-wrap:wrap">
        <select name="status" class="form-control" style="width:160px" onchange="this.form.submit()">
            <option value="">Tất cả trạng thái</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>⏳ Đang chờ</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>✅ Đã duyệt</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>❌ Từ chối</option>
        </select>
        <select name="club_id" class="form-control" style="width:200px" onchange="this.form.submit()">
            <option value="">Tất cả CLB</option>
            @foreach($clubs as $club)
                <option value="{{ $club->id }}" {{ request('club_id') == $club->id ? 'selected' : '' }}>{{ $club->name }}</option>
            @endforeach
        </select>
    </form>
    <div style="font-size:.875rem;color:#64748b">
        Tổng: <strong>{{ $registrations->total() }}</strong> đơn
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Sinh viên</th>
                    <th>Câu lạc bộ</th>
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
                            <div style="font-weight:600;font-size:.875rem">{{ $reg->user->name }}</div>
                            <div style="font-size:.75rem;color:#94a3b8">
                                {{ $reg->user->profile?->student_id ?? '–' }} · {{ $reg->user->email }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:500;font-size:.875rem">{{ $reg->club->name }}</div>
                            <span class="badge badge-{{ $reg->club->category }}" style="font-size:.7rem">{{ $reg->club->category_label }}</span>
                        </td>
                        <td style="max-width:200px">
                            <div style="font-size:.82rem;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                {{ $reg->motivation ?? '–' }}
                            </div>
                        </td>
                        <td style="font-size:.8rem;color:#94a3b8;white-space:nowrap">{{ $reg->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge badge-{{ $reg->status_color }}">{{ $reg->status_label }}</span>
                        </td>
                        <td>
                            @if($reg->status === 'pending')
                                <div style="display:flex;gap:.4rem">
                                    <form method="POST" action="{{ route('admin.registrations.approve', $reg) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Duyệt">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger" title="Từ chối"
                                            onclick="showRejectModal({{ $reg->id }})">
                                        <i class="fas fa-times"></i>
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
                    <tr><td colspan="7" class="text-center" style="padding:3rem;color:#94a3b8">Không có đơn nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">{{ $registrations->appends(request()->query())->links() }}</div>

{{-- Reject Modal --}}
<div id="rejectModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
    <div style="background:white;border-radius:16px;padding:2rem;width:100%;max-width:440px;margin:1rem">
        <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:1rem"><i class="fas fa-times-circle" style="color:#dc2626"></i> Từ chối đơn đăng ký</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Lý do từ chối (tùy chọn)</label>
                <textarea name="admin_note" class="form-control" rows="3" placeholder="Nhập lý do từ chối..."></textarea>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end">
                <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">Hủy</button>
                <button type="submit" class="btn btn-danger"><i class="fas fa-times"></i> Từ chối</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showRejectModal(id) {
    document.getElementById('rejectForm').action = '/admin/registrations/' + id + '/reject';
    document.getElementById('rejectModal').style.display = 'flex';
}
function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}
</script>
@endpush
@endsection
