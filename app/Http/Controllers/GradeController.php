<?php

namespace App\Http\Controllers;

use App\Exports\GradesExport;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;

class GradeController extends Controller
{
    public function index()
    {
        $filters = request()->validate([
            'class_id' => ['nullable', 'integer'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'semester' => ['nullable', 'in:1,2'],
            'type' => ['nullable', 'in:assignment,quiz'],
            'skill' => ['nullable', 'in:Speaking,Listening,Writing'],
        ]);

        $type = $filters['type'] ?? 'assignment';
        $skill = $filters['skill'] ?? 'Speaking';
        $classes = SchoolClass::where('teacher_id', auth()->id())->orderBy('name')->get();
        abort_if(! empty($filters['class_id']) && ! $classes->contains('id', $filters['class_id']), 404);

        $students = User::where('role', 'student')
            ->whereIn('class_id', $classes->pluck('id'))
            ->when($filters['class_id'] ?? null, fn ($query, $classId) => $query->where('class_id', $classId))
            ->with('class')
            ->orderBy('name')
            ->get();

        $submissions = collect();
        $quizAttempts = collect();

        if ($type === 'assignment') {
            $submissions = Submission::with(['student.class', 'assignment'])
                ->whereIn('student_id', $students->pluck('id'))
                ->whereHas('assignment', function (Builder $query) use ($skill) {
                    $query->where('teacher_id', auth()->id())->where('skill', $skill);
                })
                ->when(isset($filters['year']), fn ($query) => $query->whereYear('submitted_at', $filters['year']))
                ->when(isset($filters['semester']), function ($query) use ($filters) {
                    $months = $filters['semester'] === '1' ? [1, 6] : [7, 12];
                    $query->whereMonth('submitted_at', '>=', $months[0])->whereMonth('submitted_at', '<=', $months[1]);
                })
                ->orderByDesc('submitted_at')
                ->get();
        } else {
            $quizAttempts = QuizAttempt::with(['student.class', 'quiz'])
                ->whereIn('student_id', $students->pluck('id'))
                ->whereHas('quiz', function (Builder $query) use ($skill) {
                    $query->where('teacher_id', auth()->id())->where('skill', $skill);
                })
                ->when(isset($filters['year']), fn ($query) => $query->whereYear('finished_at', $filters['year']))
                ->when(isset($filters['semester']), function ($query) use ($filters) {
                    $months = $filters['semester'] === '1' ? [1, 6] : [7, 12];
                    $query->whereMonth('finished_at', '>=', $months[0])->whereMonth('finished_at', '<=', $months[1]);
                })
                ->orderByDesc('finished_at')
                ->get();
        }

        $classAverage = $type === 'assignment'
            ? $submissions->whereNotNull('score')->avg('score')
            : $quizAttempts->whereNotNull('score')->avg('score');

        return view('guru.grades.index', compact(
            'classes', 'students', 'submissions', 'quizAttempts', 'classAverage', 'filters', 'type', 'skill'
        ));
    }

    public function export()
    {
        $filters = request()->validate([
            'class_id' => ['nullable', 'integer'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'semester' => ['nullable', 'in:1,2'],
            'type' => ['nullable', 'in:assignment,quiz'],
            'skill' => ['nullable', 'in:Speaking,Listening,Writing'],
        ]);

        $type = $filters['type'] ?? 'assignment';
        $skill = $filters['skill'] ?? 'Speaking';
        $classIds = SchoolClass::where('teacher_id', auth()->id())->pluck('id');
        abort_if(! empty($filters['class_id']) && ! $classIds->contains((int) $filters['class_id']), 404);
        $studentIds = User::where('role', 'student')->whereIn('class_id', $classIds)
            ->when($filters['class_id'] ?? null, fn ($query, $classId) => $query->where('class_id', $classId))
            ->pluck('id');

        if ($type === 'assignment') {
            $records = Submission::with(['student.class', 'assignment'])
                ->whereIn('student_id', $studentIds)
                ->whereHas('assignment', fn (Builder $query) => $query->where('teacher_id', auth()->id())->where('skill', $skill))
                ->when(isset($filters['year']), fn ($query) => $query->whereYear('submitted_at', $filters['year']))
                ->when(isset($filters['semester']), function ($query) use ($filters) {
                    $months = $filters['semester'] === '1' ? [1, 6] : [7, 12];
                    $query->whereMonth('submitted_at', '>=', $months[0])->whereMonth('submitted_at', '<=', $months[1]);
                })->orderBy('submitted_at')->get();

            $rows = [['Kategori', 'Nama Tugas', 'Nama Siswa', 'NIS', 'Kelas', 'Tanggal Pengumpulan', 'Nilai', 'Umpan Balik', 'Status']];
            foreach ($records as $record) {
                $rows[] = [
                    $record->assignment->skill,
                    $record->assignment->title,
                    $record->student->name,
                    $record->student->nis_nip,
                    $record->student->class?->name,
                    $record->submitted_at?->format('d-m-Y H:i'),
                    $record->score,
                    $record->feedback,
                    $record->status === 'graded' ? 'Dinilai' : 'Belum dinilai',
                ];
            }
            $filename = 'rekap-tugas-'.$skill.'.xlsx';
        } else {
            $records = QuizAttempt::with(['student.class', 'quiz'])
                ->whereIn('student_id', $studentIds)
                ->whereHas('quiz', fn (Builder $query) => $query->where('teacher_id', auth()->id())->where('skill', $skill))
                ->when(isset($filters['year']), fn ($query) => $query->whereYear('finished_at', $filters['year']))
                ->when(isset($filters['semester']), function ($query) use ($filters) {
                    $months = $filters['semester'] === '1' ? [1, 6] : [7, 12];
                    $query->whereMonth('finished_at', '>=', $months[0])->whereMonth('finished_at', '<=', $months[1]);
                })->orderBy('finished_at')->get();

            $rows = [['Kategori', 'Nama Kuis', 'Nama Siswa', 'NIS', 'Kelas', 'Tanggal Pengerjaan', 'Nilai', 'Jawaban Benar', 'Total Soal']];
            foreach ($records as $record) {
                $rows[] = [
                    $record->quiz->skill,
                    $record->quiz->title,
                    $record->student->name,
                    $record->student->nis_nip,
                    $record->student->class?->name,
                    $record->finished_at?->format('d-m-Y H:i'),
                    $record->score,
                    $record->correct_answers,
                    $record->total_questions,
                ];
            }
            $filename = 'rekap-kuis-'.$skill.'.xlsx';
        }

        return Excel::download(new GradesExport($rows), $filename);
    }
}
