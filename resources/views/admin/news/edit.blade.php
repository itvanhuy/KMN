@extends('layouts.admin')

@section('title', 'Sửa tin tức')
@section('page-title', 'Chỉnh sửa bài viết')

@section('content')
<div style="max-width:800px">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-edit" style="color:#2563eb"></i> Chỉnh sửa bài viết</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label">Tiêu đề <span style="color:#dc2626">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">CLB liên quan</label>
                    <select name="club_id" class="form-control">
                        <option value="">-- Tin chung --</option>
                        @foreach($clubs as $club)
                            <option value="{{ $club->id }}" {{ $news->club_id == $club->id ? 'selected' : '' }}>{{ $club->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Nội dung <span style="color:#dc2626">*</span></label>
                    <textarea name="content" class="form-control" rows="8" required>{{ old('content', $news->content) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Ảnh minh họa</label>
                    @if($news->image)
                        <div style="margin-bottom:.75rem">
                            <img src="{{ asset('storage/'.$news->image) }}" style="height:80px;border-radius:8px;object-fit:cover">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
                        <input type="checkbox" name="is_published" value="1" {{ $news->is_published ? 'checked' : '' }}>
                        <span class="form-label" style="margin:0">Hiển thị bài viết</span>
                    </label>
                </div>
                <div style="display:flex;gap:1rem">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Cập nhật</button>
                    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
