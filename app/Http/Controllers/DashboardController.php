<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\ClassSchedule;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function student()
    {
        $student = Auth::user();
        $assignments = Assignment::where('class_id', $student->class_id)
            ->where('deadline', '>=', now())
            ->orderBy('deadline')
            ->limit(5)
            ->get();
        $studentClass = $student->class;
        $teacherId = $studentClass ? $studentClass->teacher_id : null;
        $assignmentIds = Assignment::where('class_id', $student->class_id)->pluck('id');
        $submittedAssignmentCount = Submission::where('student_id', $student->id)
            ->whereIn('assignment_id', $assignmentIds)
            ->distinct()
            ->count('assignment_id');
        $publishedQuizIds = Quiz::where('class_id', $student->class_id)
            ->where('status', 'published')
            ->where('schedule_at', '<=', now())
            ->pluck('id');
        $completedQuizCount = QuizAttempt::where('student_id', $student->id)
            ->whereIn('quiz_id', $publishedQuizIds)
            ->whereNotNull('finished_at')
            ->distinct('quiz_id')
            ->count('quiz_id');
        $totalAssignments = $assignmentIds->count();
        $totalQuizzes = $publishedQuizIds->count();
        $totalItems = $totalAssignments + $totalQuizzes;
        $progress = $totalItems > 0
            ? (int) round(($submittedAssignmentCount + $completedQuizCount) / $totalItems * 100)
            : 0;

        return view('siswa.dashboard', compact(
            'student', 'assignments', 'progress',
            'submittedAssignmentCount', 'completedQuizCount',
            'totalAssignments', 'totalQuizzes'
        ));
    }

    public function teacher()
    {
        $teacher = Auth::user();
        $classes = SchoolClass::where('teacher_id', $teacher->id)->withCount('students')->get();
        $studentCount = User::where('role', 'student')
            ->whereIn('class_id', $classes->pluck('id'))
            ->count();
        $toGrade = Submission::whereNull('score')
            ->whereHas('assignment', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->count();
        $activeQuizzes = Quiz::where('teacher_id', $teacher->id)->where('status', 'published')->count();
        $schedules = ClassSchedule::whereIn('class_id', $classes->pluck('id'))
            ->whereDate('starts_at', today())
            ->orderBy('starts_at')
            ->get();

        return view('guru.dashboard', compact(
            'teacher',
            'classes',
            'studentCount',
            'toGrade',
            'activeQuizzes',
            'schedules'
        ));
    }
}
