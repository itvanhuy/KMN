<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\News;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        $search   = $request->get('search');

        $clubs = Club::active()
            ->withCount('members')
            ->when($category, fn($q) => $q->where('category', $category))
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(9);

        $news = News::with('club')
            ->where('is_published', true)
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'clubs'   => Club::active()->count(),
            'members' => \App\Models\ClubMember::count(),
            'news'    => News::where('is_published', true)->count(),
        ];

        return view('home', compact('clubs', 'news', 'stats', 'category', 'search'));
    }

    public function show(Club $club)
    {
        $club->load([
            'news' => fn($q) => $q->where('is_published', true)->latest()->take(5),
        ]);

        $members = $club->members()->with('user')->latest()->take(10)->get();

        $userRegistration = null;
        if (auth()->check()) {
            $userRegistration = $club->registrations()
                ->where('user_id', auth()->id())
                ->first();
        }

        return view('clubs.show', compact('club', 'members', 'userRegistration'));
    }
}
