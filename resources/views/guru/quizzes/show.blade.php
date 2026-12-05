@extends('layouts.app')
@section('title', 'Detail Kuis')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6" data-animate>
    <div>
        <p class="eyebrow">Detail Kuis</p>
        <h1 class="page-title text-2xl mt-1.5">{{ $quiz->title }}</h1>
        @if ($quiz->description)
            <p class="page-lede mt-2 max-w-2xl">{{ $quiz->description }}</p>
        @endif
        <div class="mt-3 flex flex-wrap gap-2">
            <span class="badge badge-accent">{{ $quiz->skill }}</span>
            <span class="badge">{{ $quiz->difficulty }}</span>
            <span class="badge">{{ $quiz->timer }} menit</span>
            <span class="badge {{ $quiz->status === 'published' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($quiz->status) }}</span>
        </div>
    </div>
    <div class="flex flex-col gap-2">
        <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-secondary"><i class="fas fa-pen" aria-hidden="true"></i> Kelola Pertanyaan</a>
        @if ($quiz->status !== 'published' && $quiz->questions->isNotEmpty())
            <form method="POST" action="{{ route('quizzes.publish', $quiz) }}">@csrf
                <button class="btn btn-success w-full" onclick="return confirm('Selesaikan dan publikasikan kuis ini?')">
                    <i class="fas fa-circle-check" aria-hidden="true"></i> Selesaikan &amp; Publikasikan
                </button>
            </form>
        @endif
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <div data-animate>
        <h2 class="mb-4 text-lg font-semibold" style="color:var(--el-ink)">Pertanyaan</h2>
        <div class="space-y-3">
            @forelse($quiz->questions as $question)
                <div class="row-item">
                    <p class="font-semibold" style="color:var(--el-ink)">{{ $question->question_text }}</p>
                    <p class="mt-2 text-xs" style="color:var(--el-faint)">Jawaban benar: {{ $question->answer_key }} • Bobot: {{ $question->weight }}</p>
                </div>
            @empty
                <p class="text-sm" style="color:var(--el-faint)">Belum ada pertanyaan.</p>
            @endforelse
        </div>
    </div>
    <div data-animate>
        <h2 class="mb-4 text-lg font-semibold" style="color:var(--el-ink)">Aktivitas Siswa</h2>
        <div class="card-soft overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b" style="border-color:var(--el-line)">
                    <tr>
                        <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Siswa</th>
                        <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Status</th>
                        <th class="px-4 py-3 text-xs uppercase" style="color:var(--el-faint)">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quiz->attempts as $attempt)
                        <tr class="border-b" style="border-color:var(--el-line)">
                            <td class="px-4 py-3 font-semibold" style="color:var(--el-ink)">{{ ($attempt->student ? $attempt->student->name : 'Siswa') }}</td>
                            <td class="px-4 py-3">
                                @if ($attempt->finished_at)
                                    <span class="badge badge-success">Selesai</span>
                                @else
                                    <span class="badge badge-warning">Mengerjakan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $attempt->finished_at ? $attempt->score : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-5 text-sm" style="color:var(--el-faint)">Belum ada siswa yang mengerjakan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
