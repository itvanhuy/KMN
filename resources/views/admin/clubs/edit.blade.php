@extends('layouts.admin')

@section('title', 'Sửa CLB')
@section('page-title', 'Chỉnh sửa: ' . $club->name)

@section('content')
<div style="max-width:800px">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-edit" style="color:#2563eb"></i> Chỉnh sửa thông tin CLB</span>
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

            <form method="POST" action="{{ route('admin.clubs.update', $club) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Tên CLB <span style="color:#dc2626">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $club->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lĩnh vực <span style="color:#dc2626">*</span></label>
                        <select name="category" class="form-control" required>
                            <option value="the_thao" {{ $club->category === 'the_thao' ? 'selected' : '' }}>⚽ Thể thao</option>
                            <option value="hoc_thuat" {{ $club->category === 'hoc_thuat' ? 'selected' : '' }}>📚 Học thuật</option>
                            <option value="nghe_thuat" {{ $club->category === 'nghe_thuat' ? 'selected' : '' }}>🎨 Nghệ thuật</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Mô tả <span style="color:#dc2626">*</span></label>
                    <textarea name="description" class="form-control" rows="4" required>{{ old('description', $club->description) }}</textarea>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Chủ nhiệm CLB</label>
                        <input type="text" name="president" class="form-control" value="{{ old('president', $club->president) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Giáo viên cố vấn</label>
                        <input type="text" name="advisor" class="form-control" value="{{ old('advisor', $club->advisor) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email liên hệ</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $club->email) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $club->phone) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Ảnh đại diện</label>
                    @if($club->image)
                        <div style="margin-bottom:.75rem">
                            <img src="{{ asset('storage/'.$club->image) }}" style="height:80px;border-radius:8px;object-fit:cover">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $club->is_active ? 'checked' : '' }}>
                        <span class="form-label" style="margin:0">CLB đang hoạt động</span>
                    </label>
                </div>
                <div style="display:flex;gap:1rem;margin-top:1rem">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Cập nhật</button>
                    <a href="{{ route('admin.clubs.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
