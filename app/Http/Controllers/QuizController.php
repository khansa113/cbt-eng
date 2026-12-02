<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuizController extends Controller
{
    public function studentIndex()
    {
        $quizzes = Quiz::where('class_id', auth()->user()->class_id)
            ->where('status', 'published')
            ->withCount('questions')
            ->with(['attempts' => fn ($query) => $query->where('student_id', auth()->id())->latest('finished_at')])
            ->orderBy('schedule_at')
            ->get();

        return view('siswa.quizzes.index', compact('quizzes'));
    }

    public function storeQuestion(Request $request, string $quizId)
    {
        $quiz = Quiz::where('teacher_id', auth()->id())->findOrFail($quizId);
        $data = $request->validate([
            'question_text' => ['required', 'string'],
            'media_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,mp3,wav', 'max:30720'],
            'option_a' => ['required', 'string'],
            'option_b' => ['required', 'string'],
            'option_c' => ['required', 'string'],
            'option_d' => ['required', 'string'],
            'answer_key' => ['required', 'in:A,B,C,D'],
            'weight' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
        if ($request->hasFile('media_file')) {
            $data['media_file'] = $request->file('media_file')->store('quiz-media');
        }
        $data['quiz_id'] = $quiz->id;
        Question::create($data);
        ActivityLog::record('Menambahkan pertanyaan pada kuis: '.$quiz->title);
        $quiz->update([
            'total_questions' => $quiz->questions()->count(),
            'total_weight' => $quiz->questions()->sum('weight'),
        ]);

        return back()->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quizzes = Quiz::where('teacher_id', auth()->id())->withCount('questions')->latest()->get();

        return view('guru.quizzes.index', compact('quizzes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = SchoolClass::where('teacher_id', auth()->id())->get();

        return view('guru.quizzes.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', auth()->id())],
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'skill' => ['required', 'in:Listening,Writing,Speaking'],
            'difficulty' => ['required', 'in:Easy,Medium,Hard'],
            'timer' => ['required', 'integer', 'min:1'],
            'schedule_at' => ['required', 'date', 'after:now'],
        ]);
        $data['teacher_id'] = auth()->id();
        $data['status'] = 'draft';
        $quiz = Quiz::create($data);
        ActivityLog::record('Membuat kuis: '.$quiz->title);

        return redirect()->route('quizzes.edit', $quiz)->with('success', 'Kuis dibuat sebagai draft. Tambahkan pertanyaan sebelum dipublikasikan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $quiz = Quiz::where('teacher_id', auth()->id())->with(['questions', 'attempts.student'])->findOrFail($id);

        return view('guru.quizzes.show', compact('quiz'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $quiz = Quiz::where('teacher_id', auth()->id())->with('questions')->findOrFail($id);
        $classes = SchoolClass::where('teacher_id', auth()->id())->get();

        return view('guru.quizzes.edit', compact('quiz', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $quiz = Quiz::where('teacher_id', auth()->id())->findOrFail($id);
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', auth()->id())],
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'skill' => ['required', 'in:Listening,Writing,Speaking'],
            'difficulty' => ['required', 'in:Easy,Medium,Hard'],
            'timer' => ['required', 'integer', 'min:1'],
            'schedule_at' => ['required', 'date'],
            'status' => ['required', 'in:draft,published'],
        ]);
        if ($request->input('action') === 'done') {
            abort_if($quiz->questions()->doesntExist(), 422, 'Tambahkan minimal satu pertanyaan sebelum menyelesaikan kuis.');
            $data['status'] = 'published';
        }
        if ($data['status'] === 'published') {
            abort_if($quiz->questions()->doesntExist(), 422, 'Tambahkan minimal satu pertanyaan sebelum mempublikasikan kuis.');
        }
        $quiz->update($data);
        ActivityLog::record('Memperbarui kuis: '.$quiz->title);

        if ($request->input('action') === 'done') {
            return redirect()->route('quizzes.index')->with('success', 'Kuis selesai dan sudah dipublikasikan.');
        }

        return redirect()->route('quizzes.index')->with('success', 'Kuis berhasil diperbarui.');
    }

    public function publish(string $id)
    {
        $quiz = Quiz::where('teacher_id', auth()->id())->withCount('questions')->findOrFail($id);
        abort_if($quiz->questions_count < 1, 422, 'Tambahkan minimal satu pertanyaan sebelum mempublikasikan kuis.');
        $quiz->update(['status' => 'published']);
        ActivityLog::record('Mempublikasikan kuis: '.$quiz->title);

        return back()->with('success', 'Kuis berhasil dipublikasikan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $quiz = Quiz::where('teacher_id', auth()->id())->findOrFail($id);
        $quiz->delete();
        ActivityLog::record('Menghapus kuis: '.$quiz->title);

        return redirect()->route('quizzes.index')->with('success', 'Kuis berhasil dihapus.');
    }
}
