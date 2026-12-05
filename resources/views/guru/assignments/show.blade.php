@extends('layouts.app')
@section('title', 'Detail Tugas')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <a href="{{ route('assignments.index') }}" class="link mb-3 inline-flex items-center gap-2 text-sm"><i
                    class="fas fa-arrow-left"></i> Kembali ke Kelola Tugas</a>
            <p class="eyebrow">Informasi Tugas</p>
            <h1 class="page-title mt-1.5 text-3xl">{{ $assignment->title }}</h1>
            <p class="page-lede mt-2 max-w-3xl">{{ $assignment->instruction }}</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="badge badge-accent">{{ $assignment->skill }}</span>
                <span class="badge">Deadline {{ $assignment->deadline->format('d M Y, H:i') }}</span>
                <span class="badge">Maks. {{ $assignment->max_attempt }} pengumpulan</span>
            </div>
        </div>
        <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-secondary"><i class="fas fa-pen"></i> Edit
            Tugas</a>
    </div>

    <div class="mb-5 grid gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase text-slate-400">Total pengumpulan</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ $assignment->submissions->count() }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase text-slate-400">Sudah dinilai</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">
                {{ $assignment->submissions->where('status', 'graded')->count() }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase text-slate-400">Menunggu penilaian</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">
                {{ $assignment->submissions->where('status', '!=', 'graded')->count() }}</p>
        </div>
    </div>

    <div class="mb-3 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-800">Pengumpulan Siswa</h2>
            <p class="text-sm text-slate-500">Halaman ini untuk memeriksa status dan berkas pengumpulan. Penilaian dikelola
                melalui menu Rekap Nilai.</p>
        </div>
        <a href="{{ route('grades.index', ['type' => 'assignment', 'skill' => $assignment->skill]) }}"
            class="link text-sm font-semibold">Buka Rekap Nilai {{ $assignment->skill }} <i
                class="fas fa-arrow-right ml-1"></i></a>
    </div>
    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
    <div class="card-soft overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b" style="border-color:var(--el-line)">
                <tr>
                    <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Siswa</th>
                    <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Waktu Pengumpulan</th>
                    <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Berkas</th>
                    <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Status</th>
                    <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Akses Remedial</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignment->submissions as $submission)
                    <tr class="border-b" style="border-color:var(--el-line)">
                        <td class="px-4 py-4 font-semibold" style="color:var(--el-ink)">{{ $submission->student->name }}
                        </td>
                        <td class="px-4 py-4">
                            {{ $submission->submitted_at ? $submission->submitted_at->format('d M Y, H:i') : '—' }}</td>
                        <td class="px-4 py-4">
                            @if ($submission->file_path)
                                <a href="{{ route('submissions.file', $submission) }}" target="_blank"
                                    rel="noopener noreferrer" class="link mr-2 text-xs">Lihat PDF</a>
                            @endif
                            @if ($submission->drive_link)
                                <a href="{{ $submission->drive_link }}" target="_blank" rel="noopener noreferrer"
                                    class="link text-xs">Google Drive</a>
                            @endif
                            @if (!$submission->file_path && !$submission->drive_link)
                                <span class="text-slate-400">Tidak ada berkas</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            @if ($submission->remedial_access)
                                <span class="badge badge-danger">Remedial Dibuka</span>
                            @elseif($submission->status === 'graded')
                                <span class="badge badge-success">Sudah Dinilai</span>
                            @else<span class="badge badge-warning">Menunggu Penilaian</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            @if ($submission->remedial_access)
                                <span class="text-xs text-slate-500">Sudah diberikan</span>
                            @else
                                <form method="POST" action="{{ route('submissions.remedial', $submission) }}"
                                    class="flex min-w-56 flex-wrap items-center gap-2">
                                    @csrf
                                    <input type="text" name="remedial_note" maxlength="500"
                                        placeholder="Catatan (opsional)" class="field text-xs"
                                        style="min-height:34px;padding:6px 10px;max-width:180px">
                                    <button class="btn btn-danger px-3 py-1.5 text-xs"
                                        onclick="return confirm('Beri akses remedial kepada siswa ini?')">Beri
                                        Akses</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada siswa yang
                            mengumpulkan tugas ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
