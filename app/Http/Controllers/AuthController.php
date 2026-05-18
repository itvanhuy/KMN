<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            if ($user->isPresident()) {
                return redirect()->route('president.registrations.index');
            }
            if ($user->isVicePresident()) {
                return redirect()->route('vice_president.registrations.index');
            }
            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'student_id' => 'required|string|max:20|unique:user_profiles,student_id',
            'phone'      => 'nullable|string|max:15',
            'password'   => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'password'=> Hash::make($data['password']),
            'role_id' => \App\Models\Role::where('name', 'student')->value('id'),
        ]);

        // Lưu thông tin cá nhân vào bảng user_profiles (tách biệt với xác thực)
        $user->profile()->create([
            'student_id' => $data['student_id'],
            'phone'      => $data['phone'] ?? null,
        ]);

        Auth::login($user);
        return redirect()->route('home')->with('success', 'Đăng ký thành công! Chào mừng bạn.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
