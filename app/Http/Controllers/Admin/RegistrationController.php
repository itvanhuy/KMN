<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClubMember;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $registrations = Registration::with(['user', 'club'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->club_id, fn($q) => $q->where('club_id', $request->club_id))
            ->latest()
            ->paginate(15);

        $clubs = \App\Models\Club::all();

        return view('admin.registrations.index', compact('registrations', 'clubs'));
    }

    public function approve(Registration $registration)
    {
        $registration->update([
            'status'      => 'approved',
            'reviewed_at' => now(),
        ]);

        // Add to club members
        ClubMember::firstOrCreate([
            'user_id' => $registration->user_id,
            'club_id' => $registration->club_id,
        ], [
            'role'      => 'member',
            'joined_at' => now()->toDateString(),
        ]);

        // Update member count
        // ClubMember record đã được tạo, member_count tự tính qua accessor
        return back()->with('success', 'Đã duyệt đơn đăng ký.');
    }

    public function reject(Request $request, Registration $registration)
    {
        $registration->update([
            'status'      => 'rejected',
            'admin_note'  => $request->admin_note,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Đã từ chối đơn đăng ký.');
    }
}
