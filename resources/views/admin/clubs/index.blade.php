@extends('layouts.admin')

@section('title', 'Quản lý CLB')
@section('page-title', 'Quản lý Câu lạc bộ')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <form method="GET" style="display:flex;gap:.75rem;align-items:center">
        <div style="position:relative">
            <i class="fas fa-search" style="position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:#94a3b8"></i>
            <input type="text" name="search" class="form-control" style="padding-left:2.5rem;width:280px" placeholder="Tìm kiếm CLB..." value="{{ request('search') }}">
        </div>
        <button type="submit" class="btn btn-secondary">Tìm</button>
    </form>
    <a href="{{ route('admin.clubs.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm CLB
    </a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên CLB</th>
                    <th>Lĩnh vực</th>
                    <th>Chủ nhiệm</th>
                    <th>Thành viên</th>
                    <th>Đơn đăng ký</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clubs as $i => $club)
                    <tr>
                        <td class="text-muted">{{ $clubs->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight:600">{{ $club->name }}</div>
                            <div style="font-size:.75rem;color:#94a3b8;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $club->description }}</div>
                        </td>
                        <td><span class="badge badge-{{ $club->category }}">{{ $club->category_label }}</span></td>
                        <td style="font-size:.875rem">{{ $club->president ?? '–' }}</td>
                        <td><span class="badge badge-success">{{ $club->members_count }}</span></td>
                        <td><span class="badge badge-primary">{{ $club->registrations_count }}</span></td>
                        <td>
                            @if($club->is_active)
                                <span class="badge badge-success"><i class="fas fa-circle" style="font-size:.5rem"></i> Hoạt động</span>
                            @else
                                <span class="badge badge-secondary"><i class="fas fa-circle" style="font-size:.5rem"></i> Tạm dừng</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:.4rem">
                                <a href="{{ route('admin.clubs.edit', $club) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.clubs.destroy', $club) }}"
                                      onsubmit="return confirm('Xóa CLB này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center" style="padding:3rem;color:#94a3b8">Chưa có CLB nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">{{ $clubs->links() }}</div>
@endsection
