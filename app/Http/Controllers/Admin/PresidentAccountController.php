<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PresidentAccountController extends Controller
{
    /** Danh sách tài khoản chủ nhiệm */
    public function index()
    {
        $presidents = User::whereHas('role', fn($q) => $q->where('name', 'president'))
            ->with('managedClub')
            ->latest()
            ->get();

        // CLB chưa có tài khoản chủ nhiệm
        $clubsWithoutAccount = Club::whereNull('president_user_id')
            ->where('is_active', true)
            ->get();

        return view('admin.presidents.index', compact('presidents', 'clubsWithoutAccount'));
    }

    /** Cấp tài khoản chủ nhiệm cho CLB */
    public function store(Request $request)
    {
        $data = $request->validate([
            'club_id'  => 'required|exists:clubs,id',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $club = Club::findOrFail($data['club_id']);

        // Nếu CLB đã có tài khoản chủ nhiệm thì không cấp thêm
        if ($club->president_user_id) {
            return back()->with('error', 'CLB này đã có tài khoản chủ nhiệm rồi.');
        }

        $user = User::create([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'password'=> Hash::make($data['password']),
            'role_id' => \App\Models\Role::where('name', 'president')->value('id'),
            'club_id' => $club->id,
        ]);

        // Gắn tài khoản vào CLB
        $club->update(['president_user_id' => $user->id]);

        return back()->with('success', "Đã cấp tài khoản chủ nhiệm cho CLB <strong>{$club->name}</strong>.");
    }

    /** Đặt lại mật khẩu */
    public function resetPassword(Request $request, User $user)
    {
        abort_if($user->role->name !== 'president', 403);

        $data = $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', "Đã đặt lại mật khẩu cho tài khoản <strong>{$user->name}</strong>.");
    }

    /** Thu hồi tài khoản chủ nhiệm */
    public function destroy(User $user)
    {
        abort_if($user->role->name !== 'president', 403);

        // Gỡ liên kết khỏi CLB
        if ($user->club_id) {
            Club::where('president_user_id', $user->id)
                ->update(['president_user_id' => null]);
        }

        $user->delete();

        return back()->with('success', 'Đã thu hồi tài khoản chủ nhiệm.');
    }
}
