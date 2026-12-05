<?php

namespace App\Http\Controllers;

use App\Exports\GradesExport;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class GradeController extends Controller
{
    public function index()
    {
        // Mengambil filter dari halaman rekap nilai.
        $filters = request()->validate([
            'class_id' => ['nullable', 'integer'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'semester' => ['nullable', 'in:1,2'],
            'type' => ['nullable', 'in:assignment,quiz'],
            'skill' => ['nullable', 'in:Speaking,Listening,Writing'],
        ]);

        $type = $filters['type'] ?? 'assignment';
        $skill = $filters['skill'] ?? 'Speaking';

        // Mengambil kelas yang dimiliki guru yang sedang login.
        $classes = SchoolClass::where('teacher_id', Auth::id())
            ->orderBy('name')
            ->get();

        if (! empty($filters['class_id']) && ! $classes->contains('id', $filters['class_id'])) {
            abort(404);
        }

        // Mengambil siswa dari kelas yang diajar oleh guru.
        $students = User::where('role', 'student')
            ->whereIn('class_id', $classes->pluck('id'));

        if (! empty($filters['class_id'])) {
            $students->where('class_id', $filters['class_id']);
        }

        $students = $students->with('class')
            ->orderBy('name')
            ->get();

        $submissions = collect();
        $quizAttempts = collect();

        // Mengambil nilai tugas atau nilai kuis sesuai pilihan.
        if ($type === 'assignment') {
            $query = Submission::with(['student.class', 'assignment'])
                ->whereIn('student_id', $students->pluck('id'))
                ->whereHas('assignment', function (Builder $query) use ($skill) {
                    $query->where('teacher_id', Auth::id());
                    $query->where('skill', $skill);
                });

            if (isset($filters['year'])) {
                $query->whereYear('submitted_at', $filters['year']);
            }

            if (isset($filters['semester'])) {
                if ($filters['semester'] === '1') {
                    $query->whereMonth('submitted_at', '>=', 1);
                    $query->whereMonth('submitted_at', '<=', 6);
                } else {
                    $query->whereMonth('submitted_at', '>=', 7);
                    $query->whereMonth('submitted_at', '<=', 12);
                }
            }

            $submissions = $query->orderByDesc('submitted_at')->get();
        } else {
            $query = QuizAttempt::with(['student.class', 'quiz'])
                ->whereIn('student_id', $students->pluck('id'))
                ->whereHas('quiz', function (Builder $query) use ($skill) {
                    $query->where('teacher_id', Auth::id());
                    $query->where('skill', $skill);
                });

            if (isset($filters['year'])) {
                $query->whereYear('finished_at', $filters['year']);
            }

            if (isset($filters['semester'])) {
                if ($filters['semester'] === '1') {
                    $query->whereMonth('finished_at', '>=', 1);
                    $query->whereMonth('finished_at', '<=', 6);
                } else {
                    $query->whereMonth('finished_at', '>=', 7);
                    $query->whereMonth('finished_at', '<=', 12);
                }
            }

            $quizAttempts = $query->orderByDesc('finished_at')->get();
        }

        // Menghitung rata-rata nilai.
        if ($type === 'assignment') {
            $classAverage = $submissions->whereNotNull('score')->avg('score');
        } else {
            $classAverage = $quizAttempts->whereNotNull('score')->avg('score');
        }

        return view('guru.grades.index', compact(
            'classes',
            'students',
            'submissions',
            'quizAttempts',
            'classAverage',
            'filters',
            'type',
            'skill'
        ));
    }

    public function export()
    {
        // Mengambil filter untuk file Excel.
        $filters = request()->validate([
            'class_id' => ['nullable', 'integer'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'semester' => ['nullable', 'in:1,2'],
            'type' => ['nullable', 'in:assignment,quiz'],
            'skill' => ['nullable', 'in:Speaking,Listening,Writing'],
        ]);

        $type = $filters['type'] ?? 'assignment';
        $skill = $filters['skill'] ?? 'Speaking';

        $classIds = SchoolClass::where('teacher_id', Auth::id())->pluck('id');

        if (! empty($filters['class_id']) && ! $classIds->contains((int) $filters['class_id'])) {
            abort(404);
        }

        $students = User::where('role', 'student')
            ->whereIn('class_id', $classIds);

        if (! empty($filters['class_id'])) {
            $students->where('class_id', $filters['class_id']);
        }

        $studentIds = $students->pluck('id');

        if ($type === 'assignment') {
            $query = Submission::with(['student.class', 'assignment'])
                ->whereIn('student_id', $studentIds)
                ->whereHas('assignment', function (Builder $query) use ($skill) {
                    $query->where('teacher_id', Auth::id());
                    $query->where('skill', $skill);
                });

            if (isset($filters['year'])) {
                $query->whereYear('submitted_at', $filters['year']);
            }

            if (isset($filters['semester'])) {
                if ($filters['semester'] === '1') {
                    $query->whereMonth('submitted_at', '>=', 1);
                    $query->whereMonth('submitted_at', '<=', 6);
                } else {
                    $query->whereMonth('submitted_at', '>=', 7);
                    $query->whereMonth('submitted_at', '<=', 12);
                }
            }

            $records = $query->orderBy('submitted_at')->get();

            $rows = [[
                'Kategori',
                'Nama Tugas',
                'Nama Siswa',
                'NIS',
                'Kelas',
                'Tanggal Pengumpulan',
                'Nilai',
                'Umpan Balik',
                'Status',
            ]];

            foreach ($records as $record) {
                $className = $record->student->class
                    ? $record->student->class->name
                    : null;

                $submittedAt = $record->submitted_at
                    ? $record->submitted_at->format('d-m-Y H:i')
                    : null;

                $rows[] = [
                    $record->assignment->skill,
                    $record->assignment->title,
                    $record->student->name,
                    $record->student->nis_nip,
                    $className,
                    $submittedAt,
                    $record->score,
                    $record->feedback,
                    $record->status === 'graded' ? 'Dinilai' : 'Belum dinilai',
                ];
            }

            $filename = 'rekap-tugas-'.$skill.'.xlsx';
        } else {
            $query = QuizAttempt::with(['student.class', 'quiz'])
                ->whereIn('student_id', $studentIds)
                ->whereHas('quiz', function (Builder $query) use ($skill) {
                    $query->where('teacher_id', Auth::id());
                    $query->where('skill', $skill);
                });

            if (isset($filters['year'])) {
                $query->whereYear('finished_at', $filters['year']);
            }

            if (isset($filters['semester'])) {
                if ($filters['semester'] === '1') {
                    $query->whereMonth('finished_at', '>=', 1);
                    $query->whereMonth('finished_at', '<=', 6);
                } else {
                    $query->whereMonth('finished_at', '>=', 7);
                    $query->whereMonth('finished_at', '<=', 12);
                }
            }

            $records = $query->orderBy('finished_at')->get();

            $rows = [[
                'Kategori',
                'Nama Kuis',
                'Nama Siswa',
                'NIS',
                'Kelas',
                'Tanggal Pengerjaan',
                'Nilai',
                'Jawaban Benar',
                'Total Soal',
            ]];

            foreach ($records as $record) {
                $className = $record->student->class
                    ? $record->student->class->name
                    : null;

                $finishedAt = $record->finished_at
                    ? $record->finished_at->format('d-m-Y H:i')
                    : null;

                $rows[] = [
                    $record->quiz->skill,
                    $record->quiz->title,
                    $record->student->name,
                    $record->student->nis_nip,
                    $className,
                    $finishedAt,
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
