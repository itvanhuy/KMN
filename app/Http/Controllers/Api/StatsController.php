<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ClubMember;
use App\Models\News;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    /** Real-time stats cho admin dashboard */
    public function dashboard(): JsonResponse
    {
        $pending = Registration::where('status', 'pending')->count();

        return response()->json([
            'clubs'         => Club::count(),
            'students'      => User::whereHas('role', fn($q) => $q->where('name', 'student'))->count(),
            'members'       => ClubMember::count(),
            'registrations' => Registration::count(),
            'pending'       => $pending,
            'approved'      => Registration::where('status', 'approved')->count(),
            'rejected'      => Registration::where('status', 'rejected')->count(),
            'news'          => News::count(),
            'alert'         => $pending > 0
                ? "Có <strong>{$pending}</strong> đơn đăng ký đang chờ duyệt!"
                : null,
        ]);
    }

    /** Dữ liệu biểu đồ: đơn đăng ký theo CLB */
    public function registrationsByClub(): JsonResponse
    {
        $data = Club::withCount([
            'registrations',
            'registrations as approved_count' => fn($q) => $q->where('status', 'approved'),
            'registrations as pending_count'  => fn($q) => $q->where('status', 'pending'),
            'members',
        ])->get()->map(fn($c) => [
            'name'     => $c->name,
            'total'    => $c->registrations_count,
            'approved' => $c->approved_count,
            'pending'  => $c->pending_count,
            'members'  => $c->members_count,
        ]);

        return response()->json($data);
    }

    /** Dữ liệu biểu đồ: đơn đăng ký 7 ngày gần nhất */
    public function registrationsTimeline(): JsonResponse
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $data[] = [
                'date'  => $date->format('d/m'),
                'count' => Registration::whereDate('created_at', $date->toDateString())->count(),
            ];
        }
        return response()->json($data);
    }

    /** Pending count cho badge notification */
    public function pendingCount(): JsonResponse
    {
        return response()->json([
            'pending' => Registration::where('status', 'pending')->count(),
        ]);
    }
}
