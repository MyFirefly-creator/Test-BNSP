<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $newsList = News::orderBy('created_at', 'desc')->get();
        return view('admin.manage-news.manage-news', compact('newsList'));
    }

    public function news()
    {
        $perPage = 6;
        $newsList = News::orderBy('created_at', 'desc')->paginate($perPage);

        return view('news', compact('newsList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.manage-news.create-news');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'foto' => 'nullable|image|max:2048', // max 2MB
            'deskripsi' => 'required|string',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('news', 'public');
        }

        News::create($validated);

        return redirect()->route('manage-news.index')->with('success', 'Berita berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $news = News::findOrFail($id);

        $otherNews = News::where('id', '!=', $news->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('component.component-news.detail-news', compact('news', 'otherNews'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        return view('admin.manage-news.edit-news', compact('news'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'judul' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus file lama jika ada
            if ($news->foto) {
                Storage::disk('public')->delete($news->foto);
            }
            $validated['foto'] = $request->file('foto')->store('news', 'public');
        }

        $news->update($validated);

        return redirect()->route('manage-news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        if ($news->foto) {
            Storage::disk('public')->delete($news->foto);
        }

        $news->delete();

        return redirect()->route('manage-news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
