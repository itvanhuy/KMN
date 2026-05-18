@extends('layouts.admin')

@section('title', 'Đăng tin tức')
@section('page-title', 'Đăng tin tức mới')

@section('content')
<div style="max-width:800px">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-newspaper" style="color:#2563eb"></i> Nội dung bài viết</span>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul style="margin:.3rem 0 0 1rem">
                        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Tiêu đề <span style="color:#dc2626">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                           placeholder="Nhập tiêu đề bài viết..." required>
                </div>
                <div class="form-group">
                    <label class="form-label">CLB liên quan</label>
                    <select name="club_id" class="form-control">
                        <option value="">-- Tin chung (không thuộc CLB nào) --</option>
                        @foreach($clubs as $club)
                            <option value="{{ $club->id }}" {{ old('club_id') == $club->id ? 'selected' : '' }}>{{ $club->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Nội dung <span style="color:#dc2626">*</span></label>
                    <textarea name="content" class="form-control" rows="8"
                              placeholder="Nhập nội dung bài viết..." required>{{ old('content') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Ảnh minh họa</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
                        <input type="checkbox" name="is_published" value="1" checked>
                        <span class="form-label" style="margin:0">Đăng ngay</span>
                    </label>
                </div>
                <div style="display:flex;gap:1rem">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Đăng tin</button>
                    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
