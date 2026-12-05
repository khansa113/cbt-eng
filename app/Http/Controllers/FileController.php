<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Question;
use App\Models\SpeakingRecording;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function material(Material $material, string $type)
    {
        $user = Auth::user();
        $isTeacher = $user->role === 'teacher' && $material->teacher_id === $user->id;
        $isStudent = $user->role === 'student'
            && $material->class_id === $user->class_id
            && $material->status === 'published';
        abort_unless($isTeacher || $isStudent, 404);

        $path = null;

        if ($type === 'pdf') {
            $path = $material->pdf_file;
        } elseif ($type === 'audio') {
            $path = $material->audio_file;
        }
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path));
    }

    public function submission(Submission $submission)
    {
        $submission->load('assignment');
        $user = Auth::user();
        $isOwner = $user->role === 'student' && $submission->student_id === $user->id;
        $isTeacher = $user->role === 'teacher' && $submission->assignment->teacher_id === $user->id;
        abort_unless($isOwner || $isTeacher, 404);
        abort_unless($submission->file_path && Storage::disk('local')->exists($submission->file_path), 404);

        return response()->file(Storage::disk('local')->path($submission->file_path));
    }

    public function speaking(SpeakingRecording $recording)
    {
        abort_unless($recording->student_id === Auth::id(), 404);
        abort_unless(Storage::disk('local')->exists($recording->audio_file), 404);

        return response()->file(Storage::disk('local')->path($recording->audio_file));
    }

    public function question(Question $question)
    {
        $question->load('quiz');
        $user = Auth::user();
        $isTeacher = $user->role === 'teacher' && $question->quiz->teacher_id === $user->id;
        $isStudent = $user->role === 'student'
            && $question->quiz->class_id === $user->class_id
            && $question->quiz->status === 'published';
        abort_unless($isTeacher || $isStudent, 404);
        abort_unless($question->media_file && Storage::disk('local')->exists($question->media_file), 404);

        return response()->file(Storage::disk('local')->path($question->media_file));
    }
}
