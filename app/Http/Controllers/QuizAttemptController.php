<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class QuizAttemptController extends Controller
{
    public function index()
    {
        $attempts = QuizAttempt::where('student_id', auth()->id())
            ->whereNotNull('finished_at')
            ->with('quiz')
            ->latest('finished_at')
            ->get();

        return view('siswa.quizzes.results', compact('attempts'));
    }

    public function start(string $quiz)
    {
        $quizModel = Quiz::where('class_id', auth()->user()->class_id)
            ->where('status', 'published')
            ->with('questions')
            ->findOrFail($quiz);

        abort_if(now()->lt($quizModel->schedule_at), 422, 'Kuis belum dimulai.');
        abort_if($quizModel->questions->isEmpty(), 422, 'Kuis belum memiliki pertanyaan.');

        $finishedAttempt = QuizAttempt::where('quiz_id', $quizModel->id)
            ->where('student_id', auth()->id())
            ->whereNotNull('finished_at')
            ->exists();

        if ($finishedAttempt) {
            return back()->withErrors(['kuis' => 'Anda sudah menyelesaikan kuis ini dan tidak dapat mengerjakannya ulang.']);
        }

        $attempt = QuizAttempt::where('quiz_id', $quizModel->id)
            ->where('student_id', auth()->id())
            ->whereNull('finished_at')
            ->latest()
            ->first();

        if (! $attempt) {
            $attempt = QuizAttempt::create([
                'quiz_id' => $quizModel->id,
                'student_id' => auth()->id(),
                'started_at' => now(),
                'total_questions' => $quizModel->questions->count(),
            ]);
        }

        return redirect()->route('quiz-attempts.create', [$quizModel, $attempt]);
    }

    public function create(string $quiz, string $attempt)
    {
        $quizModel = Quiz::where('class_id', auth()->user()->class_id)
            ->where('status', 'published')
            ->with('questions')
            ->findOrFail($quiz);

        $attemptModel = QuizAttempt::where('quiz_id', $quizModel->id)
            ->where('student_id', auth()->id())
            ->whereNull('finished_at')
            ->findOrFail($attempt);

        $deadline = $attemptModel->started_at->copy()->addMinutes($quizModel->timer);
        $remainingSeconds = max(0, $deadline->timestamp - now()->timestamp);

        return view('siswa.quizzes.attempt', compact('quizModel', 'attemptModel', 'remainingSeconds'));
    }

    public function store(Request $request, string $quiz, string $attempt)
    {
        $quizModel = Quiz::where('class_id', auth()->user()->class_id)
            ->where('status', 'published')
            ->with('questions')
            ->findOrFail($quiz);

        $attemptModel = QuizAttempt::where('quiz_id', $quizModel->id)
            ->where('student_id', auth()->id())
            ->whereNull('finished_at')
            ->findOrFail($attempt);

        $deadline = $attemptModel->started_at->copy()->addMinutes($quizModel->timer)->addSeconds(5);
        $expired = now()->greaterThan($deadline);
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

    public function show(string $id)
    {
        $attempt = QuizAttempt::where('student_id', auth()->id())
            ->whereNotNull('finished_at')
            ->with('quiz')
            ->findOrFail($id);

        return view('siswa.quizzes.result', compact('attempt'));
    }
}
