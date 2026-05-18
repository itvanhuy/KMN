<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClubController extends Controller
{
    public function index(Request $request)
    {
        $clubs = Club::withCount(['registrations', 'members'])
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(10);

        return view('admin.clubs.index', compact('clubs'));
    }

    public function create()
    {
        return view('admin.clubs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:the_thao,hoc_thuat,nghe_thuat',
            'description' => 'required|string',
            'president'   => 'nullable|string|max:255',
            'advisor'     => 'nullable|string|max:255',
            'email'       => 'nullable|email',
            'phone'       => 'nullable|string|max:15',
            'image'       => 'nullable|image|max:2048',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . time();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('clubs', 'public');
        }

        Club::create($data);
        return redirect()->route('admin.clubs.index')->with('success', 'Thêm CLB thành công!');
    }

    public function edit(Club $club)
    {
        return view('admin.clubs.edit', compact('club'));
    }

    public function update(Request $request, Club $club)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:the_thao,hoc_thuat,nghe_thuat',
            'description' => 'required|string',
            'president'   => 'nullable|string|max:255',
            'advisor'     => 'nullable|string|max:255',
            'email'       => 'nullable|email',
            'phone'       => 'nullable|string|max:15',
            'is_active'   => 'boolean',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('clubs', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');
        $club->update($data);

        return redirect()->route('admin.clubs.index')->with('success', 'Cập nhật CLB thành công!');
    }

    public function destroy(Club $club)
    {
        $club->delete();
        return redirect()->route('admin.clubs.index')->with('success', 'Xóa CLB thành công!');
    }
}
