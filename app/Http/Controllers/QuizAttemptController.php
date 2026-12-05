<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizAttemptController extends Controller
{
    public function index(): View
    {
        $attempts = QuizAttempt::where('student_id', Auth::id())
            ->whereNotNull('finished_at')
            ->with('quiz')
            ->latest('finished_at')
            ->get();

        return view('siswa.quizzes.results', compact('attempts'));
    }

    public function start(string $quiz): RedirectResponse
    {
        $quizModel = Quiz::where('class_id', Auth::user()->class_id)
            ->where('status', 'published')
            ->with('questions')
            ->findOrFail($quiz);

        if ($quizModel->schedule_at->isFuture()) {
            abort(422, 'Kuis belum dimulai.');
        }

        if ($quizModel->questions->isEmpty()) {
            abort(422, 'Kuis belum memiliki pertanyaan.');
        }

        $finishedAttempt = QuizAttempt::where('quiz_id', $quizModel->id)
            ->where('student_id', Auth::id())
            ->whereNotNull('finished_at')
            ->exists();

        if ($finishedAttempt) {
            return back()->withErrors([
                'kuis' => 'Anda sudah menyelesaikan kuis ini dan tidak dapat mengerjakannya ulang.',
            ]);
        }

        $attempt = QuizAttempt::where('quiz_id', $quizModel->id)
            ->where('student_id', Auth::id())
            ->whereNull('finished_at')
            ->latest()
            ->first();

        if (! $attempt) {
            $attempt = QuizAttempt::create([
                'quiz_id' => $quizModel->id,
                'student_id' => Auth::id(),
                'started_at' => now(),
                'total_questions' => $quizModel->questions->count(),
            ]);
        }

        return redirect()->route('quiz-attempts.create', [$quizModel, $attempt]);
    }

    public function create(string $quiz, string $attempt): View
    {
        $quizModel = Quiz::where('class_id', Auth::user()->class_id)
            ->where('status', 'published')
            ->with('questions')
            ->findOrFail($quiz);

        $attemptModel = QuizAttempt::where('quiz_id', $quizModel->id)
            ->where('student_id', Auth::id())
            ->whereNull('finished_at')
            ->findOrFail($attempt);

        $deadline = $attemptModel->started_at->copy()->addMinutes($quizModel->timer);
        $remainingSeconds = max(0, $deadline->timestamp - now()->timestamp);

        return view('siswa.quizzes.attempt', compact('quizModel', 'attemptModel', 'remainingSeconds'));
    }

    public function store(Request $request, string $quiz, string $attempt): RedirectResponse
    {
        $quizModel = Quiz::where('class_id', Auth::user()->class_id)
            ->where('status', 'published')
            ->with('questions')
            ->findOrFail($quiz);

        $attemptModel = QuizAttempt::where('quiz_id', $quizModel->id)
            ->where('student_id', Auth::id())
            ->whereNull('finished_at')
            ->findOrFail($attempt);

        $deadline = $attemptModel->started_at->copy()->addMinutes($quizModel->timer)->addSeconds(5);
        $expired = $deadline->isPast();
        $questionIds = $quizModel->questions->modelKeys();
        $answers = $request->input('answers', []);
        $cleanAnswers = [];

        if (! $expired && is_array($answers)) {
            foreach ($answers as $questionId => $answer) {
                if (in_array((int) $questionId, $questionIds, true) && in_array($answer, ['A', 'B', 'C', 'D'], true)) {
                    $cleanAnswers[(string) $questionId] = $answer;
                }
            }
        }

        $correctAnswers = 0;
        $earnedWeight = 0;
        $totalWeight = 0;

        foreach ($quizModel->questions as $question) {
            $totalWeight += $question->weight;

            if (($cleanAnswers[(string) $question->id] ?? null) === $question->answer_key) {
                $correctAnswers++;
                $earnedWeight += $question->weight;
            }
        }

        $attemptModel->update([
            'answers' => $cleanAnswers,
            'score' => $totalWeight > 0 ? round(($earnedWeight / $totalWeight) * 100, 2) : 0,
            'correct_answers' => $correctAnswers,
            'total_questions' => $quizModel->questions->count(),
            'finished_at' => now(),
        ]);
        ActivityLog::record('Menyelesaikan kuis: '.$quizModel->title);

        return redirect()->route('quiz-attempts.show', $attemptModel);
    }

    public function show(string $id): View
    {
        $attempt = QuizAttempt::where('student_id', Auth::id())
            ->whereNotNull('finished_at')
            ->with('quiz')
            ->findOrFail($id);

        return view('siswa.quizzes.result', compact('attempt'));
    }
}
