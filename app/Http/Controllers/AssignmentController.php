<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\SchoolClass;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssignmentController extends Controller
{
    public function studentIndex()
    {
        $assignments = Assignment::where('class_id', auth()->user()->class_id)
            ->where('deadline', '>', now())
            ->with(['submissions' => fn ($query) => $query->where('student_id', auth()->id())->latest()])
            ->orderBy('deadline')
            ->get();

        return view('siswa.assignments.index', compact('assignments'));
    }

    public function studentShow(Assignment $assignment)
    {
        abort_if($assignment->class_id !== auth()->user()->class_id, 403);
        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', auth()->id())
            ->latest()
            ->first();
        $submissionCount = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', auth()->id())
            ->count();
        $hasSubmitted = (bool) $submission;
        $remedialOpen = (bool) $submission?->remedial_access;
        $deadlinePassed = now()->greaterThan($assignment->deadline);
        $canSubmit = (! $hasSubmitted || $remedialOpen) && ! $deadlinePassed;

        return view('siswa.assignments.show', compact(
            'assignment', 'submission', 'submissionCount', 'hasSubmitted', 'remedialOpen', 'deadlinePassed', 'canSubmit'
        ));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assignments = Assignment::where('teacher_id', auth()->id())->withCount('submissions')->latest()->get();

        return view('guru.assignments.index', compact('assignments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = SchoolClass::where('teacher_id', auth()->id())->get();

        return view('guru.assignments.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', auth()->id())],
            'title' => ['required', 'string', 'max:100'],
            'skill' => ['required', 'in:Listening,Writing,Speaking'],
            'instruction' => ['required', 'string'],
            'deadline' => ['required', 'date', 'after:now'],
            'weight' => ['required', 'integer', 'min:1', 'max:100'],
            'max_attempt' => ['required', 'integer', 'min:1', 'max:10'],
        ]);
        $data['teacher_id'] = auth()->id();
        $assignment = Assignment::create($data);
        ActivityLog::record('Membuat tugas: '.$assignment->title);

        return redirect()->route('assignments.index')->with('success', 'Tugas berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $assignment = Assignment::where('teacher_id', auth()->id())->with('submissions.student')->findOrFail($id);

        return view('guru.assignments.show', compact('assignment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $assignment = Assignment::where('teacher_id', auth()->id())->findOrFail($id);
        $classes = SchoolClass::where('teacher_id', auth()->id())->get();

        return view('guru.assignments.edit', compact('assignment', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $assignment = Assignment::where('teacher_id', auth()->id())->findOrFail($id);
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', auth()->id())],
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $assignment = Assignment::where('teacher_id', auth()->id())->findOrFail($id);
        $assignment->delete();
        ActivityLog::record('Menghapus tugas: '.$assignment->title);

        return redirect()->route('assignments.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
