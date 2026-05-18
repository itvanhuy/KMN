<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function store(Request $request, Club $club)
    {
        $request->validate([
            'motivation' => 'nullable|string|max:1000',
        ]);

        $exists = Registration::where('user_id', auth()->id())
            ->where('club_id', $club->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Bạn đã gửi đơn đăng ký cho CLB này rồi.');
        }

        Registration::create([
            'user_id'    => auth()->id(),
            'club_id'    => $club->id,
            'motivation' => $request->motivation,
            'status'     => 'pending',
        ]);

        return back()->with('success', 'Đơn đăng ký đã được gửi thành công! Vui lòng chờ duyệt.');
    }

    public function myRegistrations()
    {
        $registrations = Registration::with('club')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('student.registrations', compact('registrations'));
    }
}
