<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\WritingDraft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WritingDraftController extends Controller
{
    public function index()
    {
        $drafts = WritingDraft::where('student_id', Auth::id())->latest()->get();

        return view('siswa.writing.index', ['drafts' => $drafts, 'draft' => null]);
    }

    public function edit(string $id)
    {
        $draft = WritingDraft::where('student_id', Auth::id())->findOrFail($id);
        $drafts = WritingDraft::where('student_id', Auth::id())->latest()->get();

        return view('siswa.writing.index', compact('drafts', 'draft'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:50000'],
        ]);
        $wordCount = str_word_count(trim($data['content'] ?? ''));
        $draft = WritingDraft::updateOrCreate(
            ['student_id' => Auth::id(), 'title' => $data['title']],
            ['content' => $data['content'] ?? '', 'word_count' => $wordCount]
        );

        if ($request->expectsJson()) {
            if ($request->boolean('manual_save')) {
                ActivityLog::record('Menyimpan draft tulisan: '.$draft->title);
            }

            return response()->json(['saved' => true, 'id' => $draft->id]);
        }

        ActivityLog::record('Menyimpan draft tulisan: '.$draft->title);

        return back()->with('success', 'Draft berhasil disimpan.');
    }

    public function update(Request $request, string $id)
    {
        $draft = WritingDraft::where('student_id', Auth::id())->findOrFail($id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:50000'],
        ]);
        $draft->update([
            'title' => $data['title'],
            'content' => $data['content'] ?? '',
            'word_count' => str_word_count(trim($data['content'] ?? '')),
        ]);

        if ($request->expectsJson()) {
            if ($request->boolean('manual_save')) {
                ActivityLog::record('Memperbarui draft tulisan: '.$draft->title);
            }

            return response()->json(['saved' => true, 'id' => $draft->id]);
        }

        ActivityLog::record('Memperbarui draft tulisan: '.$draft->title);

        return back()->with('success', 'Draft berhasil diperbarui.');
    }
}
