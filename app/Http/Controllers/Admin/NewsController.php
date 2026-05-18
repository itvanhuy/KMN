<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('club')->latest()->paginate(15);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $clubs = Club::active()->get();
        return view('admin.news.create', compact('clubs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'club_id'      => 'nullable|exists:clubs,id',
            'image'        => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $data['is_published'] = $request->boolean('is_published', true);
        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Đăng tin tức thành công!');
    }

    public function edit(News $news)
    {
        $clubs = Club::active()->get();
        return view('admin.news.edit', compact('news', 'clubs'));
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'club_id'      => 'nullable|exists:clubs,id',
            'image'        => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $data['is_published'] = $request->boolean('is_published', true);
        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Cập nhật tin tức thành công!');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Xóa tin tức thành công!');
    }
}
