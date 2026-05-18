<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ClubMember;
use App\Models\News;
use App\Models\Registration;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'clubs'         => Club::count(),
            'students'      => User::whereHas('role', fn($q) => $q->where('name', 'student'))->count(),
            'registrations' => Registration::count(),
            'pending'       => Registration::where('status', 'pending')->count(),
            'approved'      => Registration::where('status', 'approved')->count(),
            'rejected'      => Registration::where('status', 'rejected')->count(),
            'members'       => ClubMember::count(),
            'news'          => News::count(),
        ];

        $recentRegistrations = Registration::with(['user', 'club'])
            ->latest()->take(8)->get();

        $clubStats = Club::withCount(['registrations', 'members'])->get();

        // Dữ liệu biểu đồ tròn: tỉ lệ trạng thái đơn
        $pieData = [
            'labels' => ['Đã duyệt', 'Đang chờ', 'Từ chối'],
            'data'   => [$stats['approved'], $stats['pending'], $stats['rejected']],
            'colors' => ['#16a34a', '#d97706', '#dc2626'],
        ];

        // Dữ liệu biểu đồ cột: thành viên theo CLB
        $barData = [
            'labels' => $clubStats->pluck('name')->map(fn($n) => mb_substr($n, 4))->toArray(),
            'members'=> $clubStats->pluck('members_count')->toArray(),
            'regs'   => $clubStats->pluck('registrations_count')->toArray(),
        ];

        // Timeline 7 ngày
        $timeline = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $timeline[] = [
                'date'  => $date->format('d/m'),
                'count' => Registration::whereDate('created_at', $date->toDateString())->count(),
            ];
        }

        return view('admin.dashboard', compact(
            'stats', 'recentRegistrations', 'clubStats',
            'pieData', 'barData', 'timeline'
        ));
    }
}
