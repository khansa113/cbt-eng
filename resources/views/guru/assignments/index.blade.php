@extends('layouts.app')
@section('title', 'Kelola Tugas')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6" data-animate>
    <div>
        <p class="eyebrow">Penilaian</p>
        <h1 class="page-title text-3xl mt-1.5">Kelola Tugas</h1>
        <p class="page-lede mt-1">Buat tugas Listening, Writing, dan Speaking untuk kelas Anda.</p>
    </div>
    <a href="{{ route('assignments.create') }}" class="btn btn-primary"><i class="fas fa-plus" aria-hidden="true"></i> Tambah Tugas</a>
</div>
@if(session('success'))<div class="alert alert-success mb-4">{{ session('success') }}</div>@endif
<div class="card-soft overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="border-b" style="border-color:var(--el-line)">
            <tr>
                <th class="px-5 py-3 text-xs uppercase" style="color:var(--el-faint)">Judul</th>
                <th class="px-5 py-3 text-xs uppercase" style="color:var(--el-faint)">Jenis</th>
                <th class="px-5 py-3 text-xs uppercase" style="color:var(--el-faint)">Deadline</th>
                <th class="px-5 py-3 text-xs uppercase" style="color:var(--el-faint)">Pengumpulan</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $assignment)
                <tr class="border-b" style="border-color:var(--el-line)">
                    <td class="px-5 py-4 font-semibold" style="color:var(--el-ink)">{{ $assignment->title }}</td>
                    <td class="px-5 py-4"><span class="badge badge-accent">{{ $assignment->skill }}</span></td>
                    <td class="px-5 py-4">{{ $assignment->deadline->format('d M Y H:i') }}</td>
                    <td class="px-5 py-4">{{ $assignment->submissions_count }}</td>
                    <td class="px-5 py-4">
                        <a href="{{ route('assignments.show', $assignment) }}" class="link mr-3 text-xs">Nilai Siswa </a>
                        <a href="{{ route('assignments.edit', $assignment) }}" class="mr-3 text-xs font-semibold" style="color:var(--el-ink)">Edit</a>
                        <form method="POST" action="{{ route('assignments.destroy', $assignment) }}" class="inline">@csrf @method('DELETE')
                            <button class="text-xs font-semibold" style="color:var(--el-danger)">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-6 text-sm" style="color:var(--el-faint)">Belum ada tugas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
