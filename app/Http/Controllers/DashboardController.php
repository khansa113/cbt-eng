<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\ClassSchedule;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\Submission;
use App\Models\User;

class DashboardController extends Controller
{
    public function student()
    {
        $student = auth()->user();
        $assignments = Assignment::where('class_id', $student->class_id)
            ->where('deadline', '>=', now())
            ->orderBy('deadline')
            ->limit(5)
            ->get();
        $announcements = Announcement::where('teacher_id', $student->class?->teacher_id)
            ->latest()
            ->limit(5)
            ->get();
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
        $totalItems = $assignmentIds->count() + $publishedQuizIds->count();
        $progress = $totalItems > 0
            ? (int) round(($submittedAssignmentCount + $completedQuizCount) / $totalItems * 100)
            : 0;

        return view('siswa.dashboard', compact('student', 'assignments', 'announcements', 'progress'));
    }

    public function teacher()
    {
        $teacher = auth()->user();
        $classes = SchoolClass::where('teacher_id', $teacher->id)->withCount('students')->get();
        $studentCount = User::where('role', 'student')
            ->whereIn('class_id', $classes->pluck('id'))
            ->count();
        $toGrade = Submission::whereNull('score')
            ->whereHas('assignment', fn ($query) => $query->where('teacher_id', $teacher->id))
            ->count();
        $activeQuizzes = Quiz::where('teacher_id', $teacher->id)->where('status', 'published')->count();
        $schedules = ClassSchedule::whereIn('class_id', $classes->pluck('id'))
            ->whereDate('starts_at', today())
            ->orderBy('starts_at')
            ->get();

        return view('guru.dashboard', compact('teacher', 'classes', 'studentCount', 'toGrade', 'activeQuizzes', 'schedules'));
    }
}
