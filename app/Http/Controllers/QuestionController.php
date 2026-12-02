<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function edit(string $id)
    {
        $question = Question::with('quiz')->findOrFail($id);
        abort_if($question->quiz->teacher_id !== auth()->id(), 403);

        return view('guru.quizzes.questions.edit', compact('question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $question = Question::with('quiz')->findOrFail($id);
        abort_if($question->quiz->teacher_id !== auth()->id(), 403);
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
            if ($question->media_file) {
                Storage::disk('local')->delete($question->media_file);
            }
            $data['media_file'] = $request->file('media_file')->store('quiz-media');
        }
        $question->update($data);
        $question->quiz->update([
            'total_questions' => $question->quiz->questions()->count(),
            'total_weight' => $question->quiz->questions()->sum('weight'),
        ]);
        ActivityLog::record('Memperbarui pertanyaan kuis: '.$question->quiz->title);

        return redirect()->route('quizzes.edit', $question->quiz)->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $question = Question::with('quiz')->findOrFail($id);
        abort_if($question->quiz->teacher_id !== auth()->id(), 403);
        if ($question->media_file) {
            Storage::disk('local')->delete($question->media_file);
        }
        $question->delete();

        $question->quiz->update([
            'total_questions' => $question->quiz->questions()->count(),
            'total_weight' => $question->quiz->questions()->sum('weight'),
        ]);
        ActivityLog::record('Menghapus pertanyaan kuis: '.$question->quiz->title);

        return back()->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
