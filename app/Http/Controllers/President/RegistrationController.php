<?php

namespace App\Http\Controllers\President;

use App\Http\Controllers\Controller;
use App\Models\ClubMember;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /** Chỉ lấy đơn thuộc CLB mà chủ nhiệm đang quản lý */
    private function myClubId(): int
    {
        return auth()->user()->club_id;
    }

    public function index(Request $request)
    {
        $clubId = $this->myClubId();

        $registrations = Registration::with(['user', 'club'])
            ->where('club_id', $clubId)
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        $club = auth()->user()->managedClub;

        $stats = [
            'total'    => Registration::where('club_id', $clubId)->count(),
            'pending'  => Registration::where('club_id', $clubId)->where('status', 'pending')->count(),
            'approved' => Registration::where('club_id', $clubId)->where('status', 'approved')->count(),
            'rejected' => Registration::where('club_id', $clubId)->where('status', 'rejected')->count(),
        ];

        return view('president.registrations.index', compact('registrations', 'club', 'stats'));
    }

    public function approve(Registration $registration)
    {
        // Đảm bảo chủ nhiệm chỉ duyệt đơn của CLB mình
        abort_if($registration->club_id !== $this->myClubId(), 403);

        $registration->update([
            'status'      => 'approved',
            'reviewed_at' => now(),
        ]);

        ClubMember::firstOrCreate([
            'user_id' => $registration->user_id,
            'club_id' => $registration->club_id,
        ], [
            'role'      => 'member',
            'joined_at' => now()->toDateString(),
        ]);

        // ClubMember record đã được tạo, member_count tự tính qua accessor
        return back()->with('success', 'Đã duyệt đơn đăng ký.');
    }

    public function reject(Request $request, Registration $registration)
    {
        abort_if($registration->club_id !== $this->myClubId(), 403);

        $registration->update([
            'status'      => 'rejected',
            'admin_note'  => $request->admin_note,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Đã từ chối đơn đăng ký.');
    }
}
