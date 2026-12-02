<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function studentIndex()
    {
        $announcements = Announcement::where('teacher_id', auth()->user()->class?->teacher_id)
            ->latest()
            ->get();

        return view('siswa.announcements.index', compact('announcements'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $announcements = Announcement::where('teacher_id', auth()->id())->latest()->get();

        return view('guru.announcements.index', compact('announcements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.announcements.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'label' => ['nullable', 'string', 'max:50'],
        ]);
        $data['teacher_id'] = auth()->id();
        $announcement = Announcement::create($data);
        ActivityLog::record('Membuat pengumuman: '.$announcement->title);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $announcement = Announcement::where('teacher_id', auth()->id())->findOrFail($id);

        return view('guru.announcements.show', compact('announcement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $announcement = Announcement::where('teacher_id', auth()->id())->findOrFail($id);

        return view('guru.announcements.edit', compact('announcement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $announcement = Announcement::where('teacher_id', auth()->id())->findOrFail($id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'label' => ['nullable', 'string', 'max:50'],
        ]);
        $announcement->update($data);
        ActivityLog::record('Memperbarui pengumuman: '.$announcement->title);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $announcement = Announcement::where('teacher_id', auth()->id())->findOrFail($id);
        $announcement->delete();
        ActivityLog::record('Menghapus pengumuman: '.$announcement->title);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
