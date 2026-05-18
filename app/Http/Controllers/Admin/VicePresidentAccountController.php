<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VicePresidentAccountController extends Controller
{
    public function index()
    {
        $vicePresidents = User::whereHas('role', fn($q) => $q->where('name', 'vice_president'))
            ->with('managedClub')
            ->latest()
            ->get();

        $clubs = Club::where('is_active', true)
            ->whereNull('vice_president_user_id')
            ->with('presidentUser')
            ->get();

        return view('admin.vice_presidents.index', compact('vicePresidents', 'clubs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'club_id'  => 'required|exists:clubs,id',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $club = Club::findOrFail($data['club_id']);

        if ($club->vice_president_user_id) {
            return back()->with('error', 'CLB này đã có tài khoản phó chủ nhiệm rồi.');
        }

        $user = User::create([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'password'=> Hash::make($data['password']),
            'role_id' => Role::where('name', 'vice_president')->value('id'),
            'club_id' => $club->id,
        ]);

        $club->update(['vice_president_user_id' => $user->id]);

        return back()->with('success', "Đã cấp tài khoản phó chủ nhiệm cho CLB <strong>{$club->name}</strong>.");
    }

    public function resetPassword(Request $request, User $user)
    {
        abort_if($user->role->name !== 'vice_president', 403);

        $request->validate(['password' => 'required|min:6|confirmed']);

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', "Đã đặt lại mật khẩu cho <strong>{$user->name}</strong>.");
    }

    public function destroy(User $user)
    {
        abort_if($user->role->name !== 'vice_president', 403);

        Club::where('vice_president_user_id', $user->id)
            ->update(['vice_president_user_id' => null]);

        $user->delete();

        return back()->with('success', 'Đã thu hồi tài khoản phó chủ nhiệm.');
    }
}
