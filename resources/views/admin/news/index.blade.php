@extends('layouts.admin')

@section('title', 'Quản lý tin tức')
@section('page-title', 'Tin tức & Sự kiện')

@section('content')
<div class="d-flex justify-between align-center mb-3">
    <div style="font-size:.875rem;color:#64748b">Tổng: <strong>{{ $news->total() }}</strong> bài viết</div>
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Đăng tin mới
    </a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tiêu đề</th>
                    <th>CLB</th>
                    <th>Ngày đăng</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($news as $i => $item)
                    <tr>
                        <td class="text-muted">{{ $news->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight:600;font-size:.875rem;max-width:300px">{{ $item->title }}</div>
                            <div style="font-size:.78rem;color:#94a3b8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:300px">
                                {{ Str::limit($item->content, 80) }}
                            </div>
                        </td>
                        <td style="font-size:.875rem">
                            {{ $item->club ? $item->club->name : '–' }}
                        </td>
                        <td style="font-size:.8rem;color:#94a3b8;white-space:nowrap">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($item->is_published)
                                <span class="badge badge-success"><i class="fas fa-eye"></i> Đã đăng</span>
                            @else
                                <span class="badge badge-secondary"><i class="fas fa-eye-slash"></i> Ẩn</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:.4rem">
                                <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.news.destroy', $item) }}"
                                      onsubmit="return confirm('Xóa tin này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center" style="padding:3rem;color:#94a3b8">Chưa có tin tức nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">{{ $news->links() }}</div>
@endsection
