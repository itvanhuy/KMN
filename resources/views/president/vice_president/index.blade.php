@extends('layouts.president')

@section('title', 'Phân quyền Phó Chủ nhiệm')
@section('page-title', 'Phân quyền Phó Chủ nhiệm')

@push('styles')
<style>
    .vp-status-card { border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem; }
    .vp-status-card.has-vp { background: linear-gradient(135deg,#f0fdf4,#dcfce7); border: 1px solid #bbf7d0; }
    .vp-status-card.no-vp  { background: linear-gradient(135deg,#f0f9ff,#e0f2fe); border: 1px solid #bae6fd; }
    .vp-avatar { width: 60px; height: 60px; background: linear-gradient(135deg,#0891b2,#0e7490); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 1.4rem; flex-shrink: 0; }
    .info-row { display: flex; align-items: center; gap: .5rem; font-size: .875rem; color: #374151; margin-bottom: .35rem; }
    .info-row i { width: 16px; color: #94a3b8; }
    .permission-list { display: flex; flex-direction: column; gap: .5rem; margin-top: .75rem; }
    .permission-item { display: flex; align-items: center; gap: .6rem; font-size: .85rem; color: #374151; }
    .permission-item .check { width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: .7rem; flex-shrink: 0; }
    .check-yes { background: #dcfce7; color: #15803d; }
    .check-no  { background: #fee2e2; color: #b91c1c; }
</style>
@endpush

@section('content')

{{-- Trạng thái hiện tại --}}
@if($vicePresident)
    {{-- Đã có phó chủ nhiệm --}}
    <div class="vp-status-card has-vp">
        <div style="display:flex;align-items:flex-start;gap:1.25rem;flex-wrap:wrap">
            <div class="vp-avatar">{{ strtoupper(substr($vicePresident->name, 0, 1)) }}</div>
            <div style="flex:1;min-width:200px">
                <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.4rem">
                    <span style="font-size:1.1rem;font-weight:800;color:#0f172a">{{ $vicePresident->name }}</span>
                    <span style="background:#dcfce7;color:#15803d;font-size:.72rem;font-weight:700;padding:.2rem .6rem;border-radius:20px">
                        <i class="fas fa-check-circle"></i> Đang hoạt động
                    </span>
                </div>
                <div class="info-row"><i class="fas fa-envelope"></i> {{ $vicePresident->email }}</div>
                <div class="info-row"><i class="fas fa-users"></i> CLB: <strong>{{ $club->name }}</strong></div>
                <div class="info-row"><i class="fas fa-calendar"></i> Được cấp: {{ $vicePresident->created_at->format('d/m/Y H:i') }}</div>
            </div>
            <div style="display:flex;flex-direction:column;gap:.5rem;flex-shrink:0">
                <button type="button" class="btn btn-secondary btn-sm"
                        onclick="document.getElementById('resetModal').style.display='flex'">
                    <i class="fas fa-key"></i> Đặt lại mật khẩu
                </button>
                <form method="POST" action="{{ route('president.vice_president.destroy', $vicePresident) }}"
                      onsubmit="return confirm('Thu hồi quyền phó chủ nhiệm của {{ addslashes($vicePresident->name) }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" style="width:100%">
                        <i class="fas fa-user-minus"></i> Thu hồi quyền
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Quyền hạn --}}
    <div class="card mb-3">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-shield-alt" style="color:#0891b2"></i> Quyền hạn của Phó Chủ nhiệm</span>
        </div>
        <div class="card-body">
            <div class="grid-2" style="gap:1rem">
                <div>
                    <div style="font-size:.8rem;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:.6rem">Được phép</div>
                    <div class="permission-list">
                        <div class="permission-item"><span class="check check-yes"><i class="fas fa-check"></i></span> Xem danh sách đơn đăng ký của CLB</div>
                        <div class="permission-item"><span class="check check-yes"><i class="fas fa-check"></i></span> Duyệt đơn đăng ký</div>
                        <div class="permission-item"><span class="check check-yes"><i class="fas fa-check"></i></span> Từ chối đơn đăng ký (kèm lý do)</div>
                        <div class="permission-item"><span class="check check-yes"><i class="fas fa-check"></i></span> Xem thống kê đơn của CLB</div>
                    </div>
                </div>
                <div>
                    <div style="font-size:.8rem;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:.6rem">Không được phép</div>
                    <div class="permission-list">
                        <div class="permission-item"><span class="check check-no"><i class="fas fa-times"></i></span> Quản lý thông tin CLB</div>
                        <div class="permission-item"><span class="check check-no"><i class="fas fa-times"></i></span> Quản lý danh sách thành viên</div>
                        <div class="permission-item"><span class="check check-no"><i class="fas fa-times"></i></span> Đăng tin tức / sự kiện</div>
                        <div class="permission-item"><span class="check check-no"><i class="fas fa-times"></i></span> Phân quyền tài khoản khác</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal đặt lại mật khẩu --}}
    <div id="resetModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
        <div style="background:white;border-radius:16px;padding:2rem;width:100%;max-width:420px;margin:1rem;box-shadow:0 25px 50px rgba(0,0,0,.25)">
            <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:.4rem">
                <i class="fas fa-key" style="color:#d97706"></i> Đặt lại mật khẩu
            </h3>
            <p style="font-size:.875rem;color:#64748b;margin-bottom:1.25rem">
                Đặt lại mật khẩu cho: <strong>{{ $vicePresident->name }}</strong>
            </p>
            <form method="POST" action="{{ route('president.vice_president.reset-password', $vicePresident) }}">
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
                    <button type="button" class="btn btn-secondary"
                            onclick="document.getElementById('resetModal').style.display='none'">Hủy</button>
                    <button type="submit" class="btn btn-warning" style="background:#d97706;color:white">
                        <i class="fas fa-save"></i> Lưu mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>

@else
    {{-- Chưa có phó chủ nhiệm --}}
    <div class="vp-status-card no-vp">
        <div style="display:flex;align-items:center;gap:1rem">
            <div style="width:52px;height:52px;background:rgba(8,145,178,.15);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;flex-shrink:0">👤</div>
            <div>
                <div style="font-weight:700;font-size:1rem;color:#0f172a">CLB chưa có Phó Chủ nhiệm</div>
                <div style="font-size:.85rem;color:#0369a1;margin-top:.2rem">
                    Bạn có thể cấp tài khoản phó chủ nhiệm để hỗ trợ duyệt đơn đăng ký.
                </div>
            </div>
        </div>
    </div>

    {{-- Form cấp tài khoản --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <i class="fas fa-user-plus" style="color:#0891b2"></i>
                Cấp tài khoản Phó Chủ nhiệm
            </span>
        </div>
        <div class="card-body" style="max-width:520px">
            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul style="margin:.3rem 0 0 1rem">
                        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('president.vice_president.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">CLB</label>
                    <input type="text" class="form-control" value="{{ $club->name }}" disabled
                           style="background:#f8fafc;color:#64748b">
                </div>

                <div class="form-group">
                    <label class="form-label">Họ tên phó chủ nhiệm <span style="color:#dc2626">*</span></label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           value="{{ old('name') }}" placeholder="VD: Nguyễn Thị Lan" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email đăng nhập <span style="color:#dc2626">*</span></label>
                    <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                           value="{{ old('email') }}" placeholder="vicepresident@clb.edu.vn" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Mật khẩu <span style="color:#dc2626">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Xác nhận mật khẩu <span style="color:#dc2626">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Nhập lại mật khẩu" required>
                </div>

                <div style="background:#ecfeff;border:1px solid #a5f3fc;border-radius:10px;padding:.9rem;margin-bottom:1.25rem;font-size:.82rem;color:#0e7490">
                    <i class="fas fa-info-circle"></i>
                    Tài khoản phó chủ nhiệm chỉ có quyền <strong>duyệt/từ chối đơn đăng ký</strong> của CLB <strong>{{ $club->name }}</strong>.
                    Bạn có thể thu hồi quyền này bất cứ lúc nào.
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
                    <i class="fas fa-user-shield"></i> Cấp quyền Phó Chủ nhiệm
                </button>
            </form>
        </div>
    </div>
@endif

@push('scripts')
<script>
// Đóng modal khi click ngoài
document.getElementById('resetModal') && document.getElementById('resetModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>
@endpush
@endsection
