@extends('layouts.app')
@section('title', 'Rekap Nilai')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Laporan Pembelajaran</p>
        <h1 class="page-title mt-1.5 text-3xl">Rekap Nilai</h1>
        <p class="page-lede mt-1">Pantau hasil tugas dan kuis siswa berdasarkan kategori keterampilan.</p>
    </div>
    <a href="{{ route('grades.export', request()->only('class_id', 'year', 'semester', 'type', 'skill')) }}" class="btn btn-primary">
        <i class="fas fa-file-excel" aria-hidden="true"></i> Export Excel
    </a>
</div>

<div class="mb-5 grid gap-3 sm:grid-cols-2">
    <a href="{{ route('grades.index', array_merge(request()->except('skill'), ['type' => 'assignment', 'skill' => $type === 'assignment' ? $skill : 'Speaking'])) }}"
       class="rounded-2xl border p-5 transition {{ $type === 'assignment' ? 'border-blue-500 bg-blue-50' : 'border-slate-200 bg-white' }}">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-blue-600"><i class="fas fa-file-lines"></i></span>
            <div><p class="font-bold text-slate-800">Rekap Tugas</p><p class="text-xs text-slate-500">Nilai setiap pengumpulan tugas</p></div>
        </div>
    </a>
    <a href="{{ route('grades.index', array_merge(request()->except('skill'), ['type' => 'quiz', 'skill' => $type === 'quiz' ? $skill : 'Speaking'])) }}"
       class="rounded-2xl border p-5 transition {{ $type === 'quiz' ? 'border-blue-500 bg-blue-50' : 'border-slate-200 bg-white' }}">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-violet-600"><i class="fas fa-clipboard-check"></i></span>
            <div><p class="font-bold text-slate-800">Rekap Kuis</p><p class="text-xs text-slate-500">Nilai setiap pengerjaan kuis</p></div>
        </div>
    </a>
</div>

<div class="mb-5 flex flex-wrap items-center gap-2">
    <span class="mr-1 text-sm font-semibold text-slate-600">Kategori:</span>
    @foreach(['Speaking', 'Listening', 'Writing'] as $category)
        <a href="{{ route('grades.index', array_merge(request()->except('skill'), ['type' => $type, 'skill' => $category])) }}"
           class="rounded-full border px-4 py-2 text-sm font-semibold {{ $skill === $category ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            {{ $category }}
        </a>
    @endforeach
</div>

<form method="GET" action="{{ route('grades.index') }}" class="mb-5 rounded-2xl border border-slate-200 bg-white p-4">
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="skill" value="{{ $skill }}">
    <div class="mb-3 flex items-center gap-2 text-sm font-bold text-slate-700"><i class="fas fa-filter text-slate-400"></i> Filter Rekap</div>
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <label class="text-xs font-semibold text-slate-500">Kelas
            <select name="class_id" class="field mt-1 w-full">
                <option value="">Semua kelas</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(($filters['class_id'] ?? '') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs font-semibold text-slate-500">Tahun
            <input type="number" name="year" min="2000" max="2100" value="{{ $filters['year'] ?? '' }}" placeholder="Semua tahun" class="field mt-1 w-full">
        </label>
        <label class="text-xs font-semibold text-slate-500">Semester
            <select name="semester" class="field mt-1 w-full">
                <option value="">Semua semester</option>
                <option value="1" @selected(($filters['semester'] ?? '') === '1')>Januari–Juni</option>
                <option value="2" @selected(($filters['semester'] ?? '') === '2')>Juli–Desember</option>
            </select>
        </label>
        <div class="flex items-end gap-2">
            <button class="btn btn-primary flex-1 justify-center">Terapkan</button>
            <a href="{{ route('grades.index', ['type' => $type, 'skill' => $skill]) }}" class="btn btn-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="mb-4 grid gap-3 sm:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-4">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Kategori aktif</p>
        <p class="mt-1 text-xl font-bold text-slate-800">{{ $skill }} · {{ $type === 'assignment' ? 'Tugas' : 'Kuis' }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-4">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Rata-rata nilai tampil</p>
        <p class="mt-1 text-xl font-bold text-slate-800">{{ $classAverage !== null ? number_format($classAverage, 2) : '—' }}</p>
    </div>
</div>

@if($type === 'assignment')
    <div class="mb-3"><h2 class="text-lg font-bold text-slate-800">Daftar Nilai Tugas {{ $skill }}</h2><p class="text-sm text-slate-500">Setiap baris merupakan satu pengumpulan tugas siswa, bukan nilai rata-rata gabungan.</p></div>
    <div class="card-soft overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b" style="border-color:var(--el-line)"><tr>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Siswa</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Kelas</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Nama Tugas</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Dikumpulkan</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Nilai</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Status</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($submissions as $submission)
                    <tr class="border-b" style="border-color:var(--el-line)">
                        <td class="px-4 py-4 font-semibold" style="color:var(--el-ink)">{{ $submission->student->name }}</td>
                        <td class="px-4 py-4">{{ ($submission->student->class ? $submission->student->class->name : '—') }}</td>
                        <td class="px-4 py-4">{{ $submission->assignment->title }}</td>
                        <td class="px-4 py-4">{{ ($submission->submitted_at ? $submission->submitted_at->format('d M Y, H:i') : '—') }}</td>
                        <td class="px-4 py-4 font-bold">{{ $submission->score !== null ? number_format($submission->score, 2) : '—' }}</td>
                        <td class="px-4 py-4">@if($submission->status === 'graded')<span class="badge badge-success">Dinilai</span>@else<span class="badge badge-warning">Belum dinilai</span>@endif</td>
                        <td class="px-4 py-4"><a href="{{ route('submissions.edit', $submission) }}?{{ http_build_query(request()->only('class_id', 'year', 'semester', 'type', 'skill')) }}" class="link text-xs font-semibold">{{ $submission->score !== null ? 'Ubah Nilai' : 'Beri Nilai' }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada pengumpulan tugas untuk kategori {{ $skill }} pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@else
    <div class="mb-3"><h2 class="text-lg font-bold text-slate-800">Daftar Nilai Kuis {{ $skill }}</h2><p class="text-sm text-slate-500">Setiap baris menunjukkan hasil satu pengerjaan kuis siswa.</p></div>
    <div class="card-soft overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b" style="border-color:var(--el-line)"><tr>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Siswa</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Kelas</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Nama Kuis</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Selesai</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Nilai</th>
                <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Jawaban Benar</th>
            </tr></thead>
            <tbody>
                @forelse($quizAttempts as $attempt)
                    <tr class="border-b" style="border-color:var(--el-line)">
                        <td class="px-4 py-4 font-semibold" style="color:var(--el-ink)">{{ $attempt->student->name }}</td>
                        <td class="px-4 py-4">{{ ($attempt->student->class ? $attempt->student->class->name : '—') }}</td>
                        <td class="px-4 py-4">{{ $attempt->quiz->title }}</td>
                        <td class="px-4 py-4">{{ ($attempt->finished_at ? $attempt->finished_at->format('d M Y, H:i') : '—') }}</td>
                        <td class="px-4 py-4 font-bold">{{ $attempt->score !== null ? number_format($attempt->score, 2) : '—' }}</td>
                        <td class="px-4 py-4">{{ $attempt->correct_answers }} / {{ $attempt->total_questions }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada hasil kuis untuk kategori {{ $skill }} pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
