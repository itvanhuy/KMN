<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ClubMember;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = ClubMember::with(['user', 'club'])
            ->when($request->club_id, fn($q) => $q->where('club_id', $request->club_id))
            ->latest()
            ->paginate(15);

        $clubs = Club::all();

        return view('admin.members.index', compact('members', 'clubs'));
    }

    public function destroy(ClubMember $clubMember)
    {
        $clubMember->delete();
        return back()->with('success', 'Đã xóa thành viên khỏi CLB.');
    }
}
