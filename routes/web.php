<?php

use App\Http\Controllers\AgendaController;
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
use App\Http\Controllers\SpeakingRecordingController;
use App\Http\Controllers\WritingDraftController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'teacher') {
            return redirect()->route('guru.dashboard');
        }

        return redirect()->route('siswa.dashboard');
    }

    return view('welcome');
});

// Rute sebelum pengguna login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'registerForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    Route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordForm'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

// Rute setelah pengguna login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Rute khusus siswa
    Route::middleware('role:student')->group(function () {
        Route::get('/siswa/dashboard', [DashboardController::class, 'student'])
            ->name('siswa.dashboard');

        Route::get('/siswa/materials', [MaterialController::class, 'studentIndex'])
            ->name('siswa.materials');

        Route::get('/siswa/agendas', [AgendaController::class, 'studentIndex'])
            ->name('siswa.agendas');

        Route::get('/siswa/schedules', [ClassScheduleController::class, 'studentIndex'])
            ->name('siswa.schedules');

        Route::get('/siswa/progress', [StudentProgressController::class, 'index'])
            ->name('siswa.progress');

        Route::get('/siswa/assignments', [AssignmentController::class, 'studentIndex'])
            ->name('siswa.assignments');

        Route::get('/siswa/assignments/{assignment}', [AssignmentController::class, 'studentShow'])
            ->name('siswa.assignments.show');

        Route::post('/siswa/assignments/{assignment}/submissions', [SubmissionController::class, 'store'])
            ->name('submissions.store');

        Route::get('/siswa/quizzes', [QuizController::class, 'studentIndex'])
            ->name('siswa.quizzes');

        Route::post('/siswa/quizzes/{quiz}/attempt', [QuizAttemptController::class, 'start'])
            ->name('quiz-attempts.start');

        Route::get('/siswa/quizzes/{quiz}/attempt/{attempt}', [QuizAttemptController::class, 'create'])
            ->name('quiz-attempts.create');

        Route::post('/siswa/quizzes/{quiz}/attempt/{attempt}', [QuizAttemptController::class, 'store'])
            ->name('quiz-attempts.store');

        Route::get('/siswa/writing', [WritingDraftController::class, 'index'])->name('writing.index');
        Route::post('/siswa/writing', [WritingDraftController::class, 'store'])->name('writing.store');
        Route::get('/siswa/writing/{draft}/edit', [WritingDraftController::class, 'edit'])->name('writing.edit');
        Route::patch('/siswa/writing/{draft}', [WritingDraftController::class, 'update'])->name('writing.update');

        Route::get('/siswa/speaking', [SpeakingRecordingController::class, 'index'])->name('speaking.index');
        Route::post('/siswa/speaking', [SpeakingRecordingController::class, 'store'])->name('speaking.store');

        Route::get('/siswa/quiz-results', [QuizAttemptController::class, 'index'])
            ->name('quiz-attempts.index');

        Route::get('/siswa/quiz-results/{attempt}', [QuizAttemptController::class, 'show'])
            ->name('quiz-attempts.show');
    });

    // Rute khusus guru
    Route::middleware('role:teacher')->group(function () {
        Route::get('/guru/dashboard', [DashboardController::class, 'teacher'])
            ->name('guru.dashboard');

        Route::resource('/guru/materials', MaterialController::class)
            ->names('materials');

        Route::resource('/guru/agendas', AgendaController::class)
            ->except(['show'])
            ->names('agendas');

        Route::resource('/guru/classes', ClassController::class)
            ->except(['show'])
            ->names('classes');

        Route::resource('/guru/schedules', ClassScheduleController::class)
            ->names('schedules');

        Route::resource('/guru/assignments', AssignmentController::class)
            ->names('assignments');

        Route::get('/guru/submissions/{submission}/grade', [SubmissionController::class, 'edit'])
            ->name('submissions.edit');

        Route::patch('/guru/submissions/{submission}/grade', [SubmissionController::class, 'update'])
            ->name('submissions.update');

        Route::post('/guru/submissions/{submission}/remedial', [SubmissionController::class, 'grantRemedial'])
            ->name('submissions.remedial');

        Route::resource('/guru/quizzes', QuizController::class)
            ->names('quizzes');

        Route::post('/guru/quizzes/{quiz}/publish', [QuizController::class, 'publish'])
            ->name('quizzes.publish');

        Route::post('/guru/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])
            ->name('quizzes.questions.store');

        Route::get('/guru/questions/{question}/edit', [QuestionController::class, 'edit'])
            ->name('questions.edit');

        Route::patch('/guru/questions/{question}', [QuestionController::class, 'update'])
            ->name('questions.update');

        Route::delete('/guru/questions/{question}', [QuestionController::class, 'destroy'])
            ->name('questions.destroy');


        Route::get('/guru/grades', [GradeController::class, 'index'])
            ->name('grades.index');

        Route::get('/guru/grades/export', [GradeController::class, 'export'])
            ->name('grades.export');
    });

    // Rute profil dan file
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::get('/profile/photo', [ProfileController::class, 'photo'])
        ->name('profile.photo');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    Route::get('/materials/{material}/file/{type}', [FileController::class, 'material'])
        ->name('materials.file');

    Route::get('/speaking-recordings/{recording}/file', [FileController::class, 'speaking'])
        ->name('speaking.file');

    Route::get('/submissions/{submission}/file', [FileController::class, 'submission'])
        ->name('submissions.file');

    Route::get('/quiz-questions/{question}/media', [FileController::class, 'question'])
        ->name('questions.media');
});
