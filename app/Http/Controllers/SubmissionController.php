<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function store(Request $request)
    {
        $assignment = Assignment::findOrFail($request->route('assignment'));
        abort_if($assignment->class_id !== Auth::user()->class_id, 403);
        abort_if(now()->greaterThan($assignment->deadline), 422, 'Batas waktu pengumpulan telah berakhir.');

        $latestSubmission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', Auth::id())
            ->latest()
            ->first();
        $remedialOpen = false;
        if ($latestSubmission) {
            $remedialOpen = (bool) $latestSubmission->remedial_access;
        }

        abort_if(
            $latestSubmission && ! $remedialOpen,
            422,
            'Tugas sudah dikumpulkan. Tunggu akses remedial dari guru.'
        );

        if (! $remedialOpen) {
            $attemptCount = Submission::where('assignment_id', $assignment->id)
                ->where('student_id', Auth::id())
                ->count();
            abort_if(
                $attemptCount >= $assignment->max_attempt,
                422,
                'Jumlah percobaan pengumpulan sudah mencapai batas.'
            );
        }

        $data = $request->validate([
            'file' => [
                'nullable',
                'required_without:drive_link',
                'prohibits:drive_link',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
            'drive_link' => ['nullable', 'required_without:file', 'prohibits:file', 'url'],
        ]);

        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => Auth::id(),
            'file_path' => $request->hasFile('file') ? $request->file('file')->store('submissions') : null,
            'drive_link' => $data['drive_link'] ?? null,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);
        ActivityLog::record('Mengumpulkan tugas: '.$assignment->title);

        return redirect()->route('siswa.assignments')->with('success', 'Tugas berhasil dikumpulkan dan sudah selesai.');
    }

    public function grantRemedial(Request $request, string $id)
    {
        $submission = Submission::with(['assignment', 'student'])->findOrFail($id);
        abort_if($submission->assignment->teacher_id !== Auth::id(), 403);
        $data = $request->validate([
            'remedial_note' => ['nullable', 'string', 'max:500'],
        ]);
        $submission->update([
            'remedial_access' => true,
            'remedial_note' => $data['remedial_note'] ?? null,
        ]);
        ActivityLog::record('Membuka akses remedial untuk: '.$submission->student->name);

        return back()->with('success', 'Akses remedial diberikan. Siswa dapat mengumpulkan ulang tugas ini.');
    }

    public function edit(string $id)
    {
        $submission = Submission::with(['assignment', 'student'])->findOrFail($id);
        abort_if($submission->assignment->teacher_id !== Auth::id(), 403);

        return view('guru.submissions.grade', compact('submission'));
    }

    public function update(Request $request, string $id)
    {
        $submission = Submission::with('assignment')->findOrFail($id);
        abort_if($submission->assignment->teacher_id !== Auth::id(), 403);
        $data = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string', 'max:500'],
        ]);
        $submission->update([
            'score' => $data['score'],
            'feedback' => $data['feedback'] ?? null,
            'status' => 'graded',
        ]);
        ActivityLog::record('Menilai tugas siswa: '.$submission->student->name);

        return redirect()->route(
            'grades.index',
            $request->only('class_id', 'year', 'semester', 'type', 'skill')
        )->with('success', 'Penilaian tersimpan.');
    }
}
