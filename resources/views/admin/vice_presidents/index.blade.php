@extends('layouts.admin')

@section('title', 'Tài khoản Phó Chủ nhiệm')
@section('page-title', 'Quản lý Tài khoản Phó Chủ nhiệm CLB')

@push('styles')
<style>
    .vp-card { background: white; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,.06); transition: all .2s; margin-bottom: .75rem; }
    .vp-card:hover { box-shadow: 0 4px 15px rgba(0,0,0,.1); }
    .vp-avatar { width: 52px; height: 52px; background: linear-gradient(135deg, #0891b2, #0e7490); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 1.2rem; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="grid-2" style="gap:2rem;align-items:start">

    {{-- Danh sách tài khoản phó chủ nhiệm --}}
    <div>
        <div style="font-size:1.1rem;font-weight:700;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem">
            <i class="fas fa-user-shield" style="color:#0891b2"></i>
            Tài khoản đã cấp
            <span class="badge badge-primary" style="margin-left:.25rem">{{ $vicePresidents->count() }}</span>
        </div>

        @forelse($vicePresidents as $vp)
            <div class="vp-card">
                <div style="display:flex;align-items:flex-start;gap:1rem">
                    <div class="vp-avatar">{{ strtoupper(substr($vp->name, 0, 1)) }}</div>
                    <div style="flex:1;min-width:0">
                        <div style="font-weight:700;font-size:.95rem">{{ $vp->name }}</div>
                        <div style="font-size:.8rem;color:#64748b;margin:.2rem 0">
                            <i class="fas fa-envelope"></i> {{ $vp->email }}
                        </div>
                        @if($vp->managedClub)
                            <div style="display:flex;align-items:center;gap:.4rem;margin-top:.4rem;flex-wrap:wrap">
                                <span class="badge badge-{{ $vp->managedClub->category }}">
                                    {{ $vp->managedClub->category_label }}
                                </span>
                                <span style="font-size:.82rem;font-weight:600;color:#0f172a">
                                    {{ $vp->managedClub->name }}
                                </span>
                            </div>
                            {{-- Hiển thị chủ nhiệm cùng CLB --}}
                            @if($vp->managedClub->presidentUser)
                                <div style="font-size:.75rem;color:#64748b;margin-top:.3rem">
                                    <i class="fas fa-user-tie" style="color:#7c3aed"></i>
                                    Chủ nhiệm: <strong>{{ $vp->managedClub->presidentUser->name }}</strong>
                                </div>
                            @endif
                        @else
                            <span class="badge badge-secondary" style="margin-top:.4rem">Chưa gắn CLB</span>
                        @endif
                        <div style="font-size:.75rem;color:#94a3b8;margin-top:.4rem">
                            <i class="fas fa-calendar"></i> Tạo {{ $vp->created_at->format('d/m/Y') }}
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:.5rem;margin-top:1rem;padding-top:.75rem;border-top:1px solid #f1f5f9">
                    <button type="button" class="btn btn-sm btn-secondary"
                            onclick="showResetModal({{ $vp->id }}, '{{ addslashes($vp->name) }}')">
                        <i class="fas fa-key"></i> Đặt lại MK
                    </button>
                    <form method="POST" action="{{ route('admin.vice_presidents.destroy', $vp) }}"
                          onsubmit="return confirm('Thu hồi tài khoản của {{ addslashes($vp->name) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-user-minus"></i> Thu hồi
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:3rem;text-align:center;color:#94a3b8">
                <div style="font-size:2.5rem;margin-bottom:.75rem">👤</div>
                <p>Chưa có tài khoản phó chủ nhiệm nào được cấp.</p>
            </div>
        @endforelse
    </div>

    {{-- Form cấp tài khoản mới --}}
    <div>
        <div style="font-size:1.1rem;font-weight:700;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem">
            <i class="fas fa-plus-circle" style="color:#0891b2"></i>
            Cấp tài khoản phó chủ nhiệm
        </div>

        <div class="card">
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <ul style="margin:.3rem 0 0 1rem">
                            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                @if($clubs->isEmpty())
                    <div style="text-align:center;padding:2rem;color:#94a3b8">
                        <i class="fas fa-check-circle" style="font-size:2rem;color:#16a34a;margin-bottom:.75rem;display:block"></i>
                        <p style="font-weight:600;color:#374151">Tất cả CLB đã có tài khoản phó chủ nhiệm</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.vice_presidents.store') }}">
                        @csrf

                        <div class="form-group">
                            <label class="form-label">Câu lạc bộ <span style="color:#dc2626">*</span></label>
                            <select name="club_id" class="form-control" required>
                                <option value="">-- Chọn CLB --</option>
                                @foreach($clubs as $club)
                                    <option value="{{ $club->id }}" {{ old('club_id') == $club->id ? 'selected' : '' }}>
                                        [{{ $club->category_label }}] {{ $club->name }}
                                        @if($club->presidentUser) – CN: {{ $club->presidentUser->name }} @endif
                                    </option>
                                @endforeach
                            </select>
                            <small style="color:#64748b;font-size:.78rem">Chỉ hiển thị CLB chưa có tài khoản phó chủ nhiệm</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Họ tên phó chủ nhiệm <span style="color:#dc2626">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name') }}" placeholder="VD: Nguyễn Thị Lan" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email đăng nhập <span style="color:#dc2626">*</span></label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email') }}" placeholder="vicepresident@clb.edu.vn" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mật khẩu <span style="color:#dc2626">*</span></label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Tối thiểu 6 ký tự" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Xác nhận mật khẩu <span style="color:#dc2626">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control"
                                   placeholder="Nhập lại mật khẩu" required>
                        </div>

                        <div style="background:#ecfeff;border:1px solid #a5f3fc;border-radius:10px;padding:.9rem;margin-bottom:1.25rem;font-size:.82rem;color:#0e7490">
                            <i class="fas fa-info-circle"></i>
                            Tài khoản này chỉ có quyền <strong>duyệt/từ chối đơn đăng ký</strong> của CLB được giao,
                            tương tự chủ nhiệm nhưng ở vai trò phó.
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
                            <i class="fas fa-user-plus"></i> Cấp tài khoản
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Reset Password Modal --}}
<div id="resetModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
    <div style="background:white;border-radius:16px;padding:2rem;width:100%;max-width:420px;margin:1rem;box-shadow:0 25px 50px rgba(0,0,0,.25)">
        <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:.4rem">
            <i class="fas fa-key" style="color:#d97706"></i> Đặt lại mật khẩu
        </h3>
        <p id="resetModalName" style="font-size:.875rem;color:#64748b;margin-bottom:1.25rem"></p>
        <form id="resetForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Mật khẩu mới <span style="color:#dc2626">*</span></label>
                <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required>
            </div>
            <div class="form-group">
                <label class="form-label">Xác nhận mật khẩu <span style="color:#dc2626">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Nhập lại" required>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end">
                <button type="button" class="btn btn-secondary" onclick="closeResetModal()">Hủy</button>
                <button type="submit" class="btn btn-warning" style="background:#d97706;color:white">
                    <i class="fas fa-save"></i> Lưu mật khẩu
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showResetModal(id, name) {
    document.getElementById('resetForm').action = '/admin/vice-presidents/' + id + '/reset-password';
    document.getElementById('resetModalName').textContent = 'Đặt lại mật khẩu cho: ' + name;
    document.getElementById('resetModal').style.display = 'flex';
}
function closeResetModal() {
    document.getElementById('resetModal').style.display = 'none';
}
</script>
@endpush
@endsection
