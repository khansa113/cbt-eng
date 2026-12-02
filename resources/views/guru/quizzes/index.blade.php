@extends('layouts.app')
@section('title', 'Kelola Kuis')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6" data-animate>
    <div>
        <p class="eyebrow">Asesmen</p>
        <h1 class="page-title text-3xl mt-1.5">Kelola Kuis</h1>
        <p class="page-lede mt-1">Susun kuis, pantau pengerjaan, dan pantau integritas siswa.</p>
    </div>
    <a href="{{ route('quizzes.create') }}" class="btn btn-primary"><i class="fas fa-plus" aria-hidden="true"></i> Buat Kuis</a>
</div>
@if(session('success'))<div class="alert alert-success mb-4">{{ session('success') }}</div>@endif
<div class="card-soft overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="border-b" style="border-color:var(--el-line)">
            <tr>
                <th class="px-5 py-3 text-xs uppercase" style="color:var(--el-faint)">Judul</th>
                <th class="px-5 py-3 text-xs uppercase" style="color:var(--el-faint)">Skill</th>
                <th class="px-5 py-3 text-xs uppercase" style="color:var(--el-faint)">Pertanyaan</th>
                <th class="px-5 py-3 text-xs uppercase" style="color:var(--el-faint)">Status</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($quizzes as $quiz)
                <tr class="border-b" style="border-color:var(--el-line)">
                    <td class="px-5 py-4 font-semibold" style="color:var(--el-ink)">
                        <i class="fas fa-circle-question mr-2" style="color:var(--el-purple)" aria-hidden="true"></i>{{ $quiz->title }}
                    </td>
                    <td class="px-5 py-4"><span class="badge badge-accent">{{ $quiz->skill }}</span></td>
                    <td class="px-5 py-4">{{ $quiz->questions_count }}</td>
                    <td class="px-5 py-4">
                        <span class="badge {{ $quiz->status === 'published' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($quiz->status) }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <a href="{{ route('quizzes.show', $quiz) }}" class="link mr-3 text-xs">Detail</a>
                        <a href="{{ route('quizzes.edit', $quiz) }}" class="mr-3 text-xs font-semibold" style="color:var(--el-ink)">Kelola</a>
                        @if ($quiz->status !== 'published')
                            @if ($quiz->questions_count > 0)
                                <form method="POST" action="{{ route('quizzes.publish', $quiz) }}" class="inline">@csrf
                                    <button class="btn btn-success px-3 py-1.5 text-xs" onclick="return confirm('Selesaikan dan publikasikan kuis ini?')">
                                        <i class="fas fa-circle-check" aria-hidden="true"></i> Selesaikan
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-secondary px-3 py-1.5 text-xs">
                                    <i class="fas fa-plus" aria-hidden="true"></i> Tambah Pertanyaan
                                </a>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-6 text-sm" style="color:var(--el-faint)">Belum ada kuis.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
