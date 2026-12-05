<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\SchoolClass;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AssignmentController extends Controller
{
    public function studentIndex()
    {
        $assignments = Assignment::where('class_id', Auth::user()->class_id)
            ->where('deadline', '>', now())
            ->with(['submissions' => function ($query) {
                $query->where('student_id', Auth::id());
                $query->latest();
            }])
            ->orderBy('deadline')
            ->get();

        return view('siswa.assignments.index', compact('assignments'));
    }

    public function studentShow(Assignment $assignment)
    {
        abort_if($assignment->class_id !== Auth::user()->class_id, 403);
        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', Auth::id())
            ->latest()
            ->first();
        $submissionCount = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', Auth::id())
            ->count();
        $hasSubmitted = (bool) $submission;
        $remedialOpen = false;
        if ($submission) {
            $remedialOpen = (bool) $submission->remedial_access;
        }
        $deadlinePassed = now()->greaterThan($assignment->deadline);
        $canSubmit = (! $hasSubmitted || $remedialOpen) && ! $deadlinePassed;

        return view('siswa.assignments.show', compact(
            'assignment', 'submission', 'submissionCount', 'hasSubmitted', 'remedialOpen', 'deadlinePassed', 'canSubmit'
        ));
    }

    // Menampilkan semua data.
    public function index()
    {
        $assignments = Assignment::where('teacher_id', Auth::id())->withCount('submissions')->latest()->get();

        return view('guru.assignments.index', compact('assignments'));
    }

    // Menampilkan formulir untuk menambah data.
    public function create()
    {
        $classes = SchoolClass::where('teacher_id', Auth::id())->get();

        return view('guru.assignments.create', compact('classes'));
    }

    // Menyimpan data baru.
    public function store(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', Auth::id())],
            'title' => ['required', 'string', 'max:100'],
            'skill' => ['required', 'in:Listening,Writing,Speaking'],
            'instruction' => ['required', 'string'],
            'deadline' => ['required', 'date', 'after:now'],
            'weight' => ['required', 'integer', 'min:1', 'max:100'],
            'max_attempt' => ['required', 'integer', 'min:1', 'max:10'],
        ]);
        $data['teacher_id'] = Auth::id();
        $assignment = Assignment::create($data);
        ActivityLog::record('Membuat tugas: '.$assignment->title);

        return redirect()->route('assignments.index')->with('success', 'Tugas berhasil dibuat.');
    }

    // Menampilkan detail data.
    public function show(string $id)
    {
        $assignment = Assignment::where('teacher_id', Auth::id())->with('submissions.student')->findOrFail($id);

        return view('guru.assignments.show', compact('assignment'));
    }

    // Menampilkan formulir untuk mengubah data.
    public function edit(string $id)
    {
        $assignment = Assignment::where('teacher_id', Auth::id())->findOrFail($id);
        $classes = SchoolClass::where('teacher_id', Auth::id())->get();

        return view('guru.assignments.edit', compact('assignment', 'classes'));
    }

    // Memperbarui data.
    public function update(Request $request, string $id)
    {
        $assignment = Assignment::where('teacher_id', Auth::id())->findOrFail($id);
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', Auth::id())],
            'title' => ['required', 'string', 'max:100'],
            'skill' => ['required', 'in:Listening,Writing,Speaking'],
            'instruction' => ['required', 'string'],
            'deadline' => ['required', 'date'],
            'weight' => ['required', 'integer', 'min:1', 'max:100'],
            'max_attempt' => ['required', 'integer', 'min:1', 'max:10'],
        ]);
        $assignment->update($data);
        ActivityLog::record('Memperbarui tugas: '.$assignment->title);

        return redirect()->route('assignments.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    // Menghapus data.
    public function destroy(string $id)
    {
        $assignment = Assignment::where('teacher_id', Auth::id())->findOrFail($id);
        $assignment->delete();
        ActivityLog::record('Menghapus tugas: '.$assignment->title);

        return redirect()->route('assignments.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
