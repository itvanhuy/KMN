@extends('layouts.admin')

@section('title', 'Quản lý thành viên')
@section('page-title', 'Danh sách Thành viên CLB')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <form method="GET">
        <select name="club_id" class="form-control" style="width:220px" onchange="this.form.submit()">
            <option value="">Tất cả CLB</option>
            @foreach($clubs as $club)
                <option value="{{ $club->id }}" {{ request('club_id') == $club->id ? 'selected' : '' }}>{{ $club->name }}</option>
            @endforeach
        </select>
    </form>
    <div style="font-size:.875rem;color:#64748b">
        Tổng: <strong>{{ $members->total() }}</strong> thành viên
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Thành viên</th>
                    <th>Câu lạc bộ</th>
                    <th>Vai trò</th>
                    <th>Ngày tham gia</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $i => $member)
                    <tr>
                        <td class="text-muted">{{ $members->firstItem() + $i }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:.75rem">
                                <div style="width:36px;height:36px;background:linear-gradient(135deg,#2563eb,#7c3aed);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.85rem;flex-shrink:0">
                                    {{ strtoupper(substr($member->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:.875rem">{{ $member->user->name }}</div>
                                    <div style="font-size:.75rem;color:#94a3b8">{{ $member->user->profile?->student_id ?? '–' }} · {{ $member->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:500;font-size:.875rem">{{ $member->club->name }}</div>
                            <span class="badge badge-{{ $member->club->category }}" style="font-size:.7rem">{{ $member->club->category_label }}</span>
                        </td>
                        <td>
                            <span class="badge badge-primary">{{ $member->role }}</span>
                        </td>
                        <td style="font-size:.8rem;color:#94a3b8">
                            {{ $member->joined_at ? $member->joined_at->format('d/m/Y') : '–' }}
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.members.destroy', $member) }}"
                                  onsubmit="return confirm('Xóa thành viên này khỏi CLB?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-user-minus"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center" style="padding:3rem;color:#94a3b8">Chưa có thành viên nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">{{ $members->appends(request()->query())->links() }}</div>
@endsection
