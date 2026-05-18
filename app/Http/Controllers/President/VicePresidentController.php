<?php

namespace App\Http\Controllers\President;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VicePresidentController extends Controller
{
    /** CLB của chủ nhiệm đang đăng nhập */
    private function myClub(): Club
    {
        return auth()->user()->managedClub;
    }

    /** Trang quản lý phó chủ nhiệm */
    public function index()
    {
        $club        = $this->myClub();
        $vicePresident = $club->vicePresidentUser;

        return view('president.vice_president.index', compact('club', 'vicePresident'));
    }

    /** Cấp tài khoản phó chủ nhiệm */
    public function store(Request $request)
    {
        $club = $this->myClub();

        if ($club->vice_president_user_id) {
            return back()->with('error', 'CLB đã có tài khoản phó chủ nhiệm. Hãy thu hồi trước khi cấp mới.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Tự sinh email từ slug CLB + hậu tố cố định
        $slug     = \Illuminate\Support\Str::slug($club->name, '');
        $email    = 'vp.' . $slug . '@clb.edu.vn';
        $password = 'password123';

        // Đảm bảo email chưa tồn tại
        if (\App\Models\User::where('email', $email)->exists()) {
            $email = 'vp.' . $slug . '.' . time() . '@clb.edu.vn';
        }

        $user = User::create([
            'name'    => $data['name'],
            'email'   => $email,
            'password'=> Hash::make($password),
            'role_id' => \App\Models\Role::where('name', 'vice_president')->value('id'),
            'club_id' => $club->id,
        ]);

        $club->update(['vice_president_user_id' => $user->id]);

        return back()->with('success',
            "Đã cấp tài khoản phó chủ nhiệm cho <strong>{$user->name}</strong>.<br>" .
            "Email: <strong>{$email}</strong> – Mật khẩu: <strong>{$password}</strong>"
        );
    }

    /** Đặt lại mật khẩu phó chủ nhiệm */
    public function resetPassword(Request $request, User $user)
    {
        // Chỉ được đặt lại MK của phó chủ nhiệm thuộc CLB mình
        abort_if($user->club_id !== $this->myClub()->id || $user->role->name !== 'vice_president', 403);

        $request->validate(['password' => 'required|min:6|confirmed']);

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', "Đã đặt lại mật khẩu cho <strong>{$user->name}</strong>.");
    }

    /** Thu hồi tài khoản phó chủ nhiệm */
    public function destroy(User $user)
    {
        abort_if($user->club_id !== $this->myClub()->id || $user->role->name !== 'vice_president', 403);

        $this->myClub()->update(['vice_president_user_id' => null]);
        $user->delete();

        return back()->with('success', 'Đã thu hồi tài khoản phó chủ nhiệm.');
    }
}
