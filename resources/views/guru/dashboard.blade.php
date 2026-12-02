@extends('layouts.app')

@section('title', 'Dashboard Guru - EngLearn')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-7" data-animate>
    <div>
        <p class="eyebrow">Dashboard Guru</p>
        <h1 class="page-title text-3xl mt-1.5">Halo, {{ $teacher->name }}</h1>
        <p class="page-lede mt-1">Ringkasan kelas dan aktivitas belajar hari ini.</p>
    </div>
    <a href="{{ route('materials.create') }}" class="btn btn-primary self-start sm:self-auto">
        <i class="fas fa-plus" aria-hidden="true"></i>
        <span>Tambah Materi</span>
    </a>
</div>

<div class="summary grid grid-cols-1 md:grid-cols-3 gap-4 mb-7" data-animate>
    <div class="summary-stat">
        <div class="flex items-start justify-between">
            <div class="label">Total Siswa</div>
            <span class="badge badge-success">{{ $classes->count() }} kelas</span>
        </div>
        <div class="value" data-count="{{ $studentCount }}">{{ $studentCount }}</div>
    </div>
    <div class="summary-stat">
        <div class="label">Tugas Perlu Dinilai</div>
        <div class="value" data-count="{{ $toGrade }}">{{ $toGrade }}</div>
    </div>
    <div class="summary-stat">
        <div class="label">Kuis Aktif</div>
        <div class="value" data-count="{{ $activeQuizzes }}">{{ $activeQuizzes }}</div>
    </div>
</div>

<div class="card mb-7" data-animate>
    <h3 class="section-title mb-4">Aksi Cepat</h3>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('materials.create') }}" class="btn btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i>
            <span>Tambah Materi</span>
        </a>
        <a href="{{ route('quizzes.create') }}" class="btn btn-secondary">
            <i class="far fa-pen-to-square" aria-hidden="true"></i>
            <span>Buat Kuis</span>
        </a>
        <a href="{{ route('agendas.create') }}" class="btn btn-secondary">
            <i class="far fa-calendar-plus" aria-hidden="true"></i>
            <span>Tambah Agenda</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 card" data-animate>
        <div class="card-header">
            <h3 class="section-title">Kelas Saya</h3>
            <a href="{{ route('grades.index') }}" class="link text-xs">Lihat laporan</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-2">Kelas</th>
                        <th class="py-2">Aktivitas</th>
                        <th class="py-2 text-right">Partisipasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($classes as $class)
                    <tr>
                        <td class="py-3 font-semibold" style="color:var(--el-ink)">{{ $class->name }}</td>
                        <td class="py-3" style="color:var(--el-muted)">{{ $class->room ?? 'Belum ada ruangan' }}</td>
                        <td class="py-3 text-right font-medium" style="color:var(--el-ink)">{{ $class->students_count }} siswa</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="py-4 text-sm" style="color:var(--el-muted)">Belum ada kelas yang ditugaskan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card space-y-4" data-animate>
        <h3 class="section-title">Jadwal Hari Ini</h3>

        @forelse ($schedules as $schedule)
        <div class="border-b border-slate-100 pb-3 space-y-1.5 last:border-0 last:pb-0">
            <span class="badge badge-accent">{{ $schedule->starts_at->format('H:i') }} – {{ $schedule->ends_at->format('H:i') }}</span>
            <h4 class="font-semibold text-xs pt-1" style="color:var(--el-ink)">{{ $schedule->class->name }} · {{ $schedule->title }}</h4>
        </div>
        @empty
        <p class="text-xs" style="color:var(--el-muted)">Tidak ada jadwal hari ini.</p>
        @endforelse
    </div>
</div>
@endsection
