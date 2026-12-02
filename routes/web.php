<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ClassScheduleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudentProgressController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->role === 'teacher' ? 'guru.dashboard' : 'siswa.dashboard');
    }

    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    Route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:student')->get('/siswa/dashboard', [DashboardController::class, 'student'])->name('siswa.dashboard');
    Route::middleware('role:student')->get('/siswa/materials', [MaterialController::class, 'studentIndex'])->name('siswa.materials');
    Route::middleware('role:student')->get('/siswa/announcements', [AnnouncementController::class, 'studentIndex'])->name('siswa.announcements');
    Route::middleware('role:student')->get('/siswa/agendas', [AgendaController::class, 'studentIndex'])->name('siswa.agendas');
    Route::middleware('role:student')->get('/siswa/schedules', [ClassScheduleController::class, 'studentIndex'])->name('siswa.schedules');
    Route::middleware('role:student')->get('/siswa/progress', [StudentProgressController::class, 'index'])->name('siswa.progress');
    Route::middleware('role:student')->get('/siswa/assignments', [AssignmentController::class, 'studentIndex'])->name('siswa.assignments');
    Route::middleware('role:student')->get('/siswa/assignments/{assignment}', [AssignmentController::class, 'studentShow'])->name('siswa.assignments.show');
    Route::middleware('role:student')->post('/siswa/assignments/{assignment}/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::middleware('role:student')->get('/siswa/quizzes', [QuizController::class, 'studentIndex'])->name('siswa.quizzes');
    Route::middleware('role:student')->post('/siswa/quizzes/{quiz}/attempt', [QuizAttemptController::class, 'start'])->name('quiz-attempts.start');
    Route::middleware('role:student')->get('/siswa/quizzes/{quiz}/attempt/{attempt}', [QuizAttemptController::class, 'create'])->name('quiz-attempts.create');
    Route::middleware('role:student')->post('/siswa/quizzes/{quiz}/attempt/{attempt}', [QuizAttemptController::class, 'store'])->name('quiz-attempts.store');
    Route::middleware('role:student')->get('/siswa/quiz-results', [QuizAttemptController::class, 'index'])->name('quiz-attempts.index');
    Route::middleware('role:student')->get('/siswa/quiz-results/{attempt}', [QuizAttemptController::class, 'show'])->name('quiz-attempts.show');

    Route::middleware('role:teacher')->get('/guru/dashboard', [DashboardController::class, 'teacher'])->name('guru.dashboard');
    Route::middleware('role:teacher')->resource('/guru/materials', MaterialController::class)->names('materials');
    Route::middleware('role:teacher')->resource('/guru/agendas', AgendaController::class)->except(['show'])->names('agendas');
    Route::middleware('role:teacher')->resource('/guru/classes', ClassController::class)->except(['show'])->names('classes');
    Route::middleware('role:teacher')->resource('/guru/schedules', ClassScheduleController::class)->names('schedules');
    Route::middleware('role:teacher')->resource('/guru/assignments', AssignmentController::class)->names('assignments');
    Route::middleware('role:teacher')->get('/guru/submissions/{submission}/grade', [SubmissionController::class, 'edit'])->name('submissions.edit');
    Route::middleware('role:teacher')->patch('/guru/submissions/{submission}/grade', [SubmissionController::class, 'update'])->name('submissions.update');
    Route::middleware('role:teacher')->post('/guru/submissions/{submission}/remedial', [SubmissionController::class, 'grantRemedial'])->name('submissions.remedial');
    Route::middleware('role:teacher')->resource('/guru/quizzes', QuizController::class)->names('quizzes');
    Route::middleware('role:teacher')->post('/guru/quizzes/{quiz}/publish', [QuizController::class, 'publish'])->name('quizzes.publish');
    Route::middleware('role:teacher')->post('/guru/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::middleware('role:teacher')->get('/guru/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::middleware('role:teacher')->patch('/guru/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::middleware('role:teacher')->delete('/guru/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    Route::middleware('role:teacher')->resource('/guru/announcements', AnnouncementController::class)->names('announcements');
    Route::middleware('role:teacher')->get('/guru/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::middleware('role:teacher')->get('/guru/grades/export', [GradeController::class, 'export'])->name('grades.export');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/photo', [ProfileController::class, 'photo'])->name('profile.photo');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/materials/{material}/file/{type}', [FileController::class, 'material'])->name('materials.file');
    Route::get('/submissions/{submission}/file', [FileController::class, 'submission'])->name('submissions.file');
    Route::get('/quiz-questions/{question}/media', [FileController::class, 'question'])->name('questions.media');
});
