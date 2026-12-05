<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class StudentProgressController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        $assignments = Assignment::where('class_id', $student->class_id)->orderBy('deadline')->get();
        $submittedAssignmentIds = Submission::where('student_id', $student->id)
            ->whereIn('assignment_id', $assignments->modelKeys())
            ->distinct()
            ->pluck('assignment_id');
        $quizzes = Quiz::where('class_id', $student->class_id)
            ->where('status', 'published')
            ->where('schedule_at', '<=', now())
            ->orderBy('schedule_at')
            ->get();
        $completedQuizIds = QuizAttempt::where('student_id', $student->id)
            ->whereIn('quiz_id', $quizzes->modelKeys())
            ->whereNotNull('finished_at')
            ->distinct()
            ->pluck('quiz_id');
        $totalItems = $assignments->count() + $quizzes->count();
        $completedItems = $submittedAssignmentIds->count() + $completedQuizIds->count();
        $progress = $totalItems > 0 ? (int) round($completedItems / $totalItems * 100) : 0;

        return view('siswa.progress.index', compact(
            'assignments',
            'submittedAssignmentIds',
            'quizzes',
            'completedQuizIds',
            'progress'
        ));
    }
}
