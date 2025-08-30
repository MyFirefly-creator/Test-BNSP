<?php

namespace App\Http\Controllers;

use App\Models\activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class activityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activityList = activity::orderBy('created_at', 'desc')->get();
        return view('admin.manage-activity.manage-activity', compact('activityList'));
    }

    public function activity()
    {
        $activityList = activity::orderBy('created_at', 'desc')->get();
        return view('activity', compact('activityList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.manage-activity.create-activity');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'foto' => 'nullable|image|max:2048',
            'deskripsi' => 'required|string',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('activity', 'public');
        }

        activity::create($validated);

        return redirect()->route('manage-activity.index')->with('success', 'Berita berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Activity $activity)
    {
        return view('component.component-activity.detail-activity', compact('activity'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Activity $activity)
    {
        return view('admin.manage-activity.edit-activity', compact('activity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'foto' => 'nullable|image|max:2048',
            'deskripsi' => 'required|string',
        ]);

        if ($request->hasFile('foto')) {
            if ($activity->foto) {
                Storage::disk('public')->delete($activity->foto);
            }
            $validated['foto'] = $request->file('foto')->store('activity', 'public');
        }

        $activity->update($validated);

        return redirect()->route('manage-activity.index')->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activity $activity)
    {
        if ($activity->foto) {
            Storage::disk('public')->delete($activity->foto);
        }

        $activity->delete();

        return redirect()->route('manage-activity.index')->with('success', 'Berita berhasil dihapus.');
    }
}
