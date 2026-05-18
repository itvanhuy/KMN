@extends('layouts.admin')

@section('title', 'Thêm CLB')
@section('page-title', 'Thêm Câu lạc bộ mới')

@section('content')
<div style="max-width:800px">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-plus-circle" style="color:#2563eb"></i> Thông tin CLB</span>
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

            <form method="POST" action="{{ route('admin.clubs.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Tên CLB <span style="color:#dc2626">*</span></label>
                        <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                               value="{{ old('name') }}" placeholder="VD: CLB Lập trình" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lĩnh vực <span style="color:#dc2626">*</span></label>
                        <select name="category" class="form-control" required>
                            <option value="">-- Chọn lĩnh vực --</option>
                            <option value="the_thao" {{ old('category') === 'the_thao' ? 'selected' : '' }}>⚽ Thể thao</option>
                            <option value="hoc_thuat" {{ old('category') === 'hoc_thuat' ? 'selected' : '' }}>📚 Học thuật</option>
                            <option value="nghe_thuat" {{ old('category') === 'nghe_thuat' ? 'selected' : '' }}>🎨 Nghệ thuật</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Mô tả <span style="color:#dc2626">*</span></label>
                    <textarea name="description" class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                              rows="4" placeholder="Mô tả về CLB, hoạt động, mục tiêu..." required>{{ old('description') }}</textarea>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Chủ nhiệm CLB</label>
                        <input type="text" name="president" class="form-control" value="{{ old('president') }}" placeholder="Họ tên chủ nhiệm">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Giáo viên cố vấn</label>
                        <input type="text" name="advisor" class="form-control" value="{{ old('advisor') }}" placeholder="Họ tên cố vấn">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email liên hệ</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="clb@example.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="0901234567">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Ảnh đại diện CLB</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Định dạng: JPG, PNG. Tối đa 2MB</small>
                </div>
                <div style="display:flex;gap:1rem;margin-top:1rem">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu CLB
                    </button>
                    <a href="{{ route('admin.clubs.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
