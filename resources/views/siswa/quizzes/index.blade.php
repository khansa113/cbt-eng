@extends('layouts.app')
@section('title', 'Kuis Interaktif')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6" data-animate>
    <div>
        <p class="eyebrow">Asesmen</p>
        <h1 class="page-title text-3xl mt-1.5">Kuis Interaktif</h1>
        <p class="page-lede mt-1">Pilih kuis yang tersedia dan uji pemahaman bahasa Inggrismu.</p>
    </div>
    <a href="{{ route('quiz-attempts.index') }}" class="btn btn-secondary"><i class="fas fa-chart-simple" aria-hidden="true"></i> Lihat hasil kuis</a>
</div>

<div class="chip-row mb-6" data-animate>
    <button type="button" data-skill-filter="All" class="filter-chip is-active">Semua</button>
    <button type="button" data-skill-filter="Listening" class="filter-chip">Listening</button>
    <button type="button" data-skill-filter="Writing" class="filter-chip">Writing</button>
    <button type="button" data-skill-filter="Speaking" class="filter-chip">Speaking</button>
</div>

<div class="grid gap-4 md:grid-cols-2">
    @forelse($quizzes as $quiz)
        <article data-skill="{{ $quiz->skill }}" class="row-item quiz-card" data-animate>
            <div class="flex items-center justify-between gap-3">
                <span class="badge badge-accent">{{ $quiz->skill }} • {{ $quiz->difficulty }}</span>
                <i class="fas fa-circle-question" style="color:var(--el-purple)" aria-hidden="true"></i>
            </div>
            <h2 class="mt-3 font-semibold text-base" style="color:var(--el-ink)">{{ $quiz->title }}</h2>
            @if ($quiz->description)
                <p class="mt-1.5 line-clamp-2 text-xs" style="color:var(--el-muted)">{{ $quiz->description }}</p>
            @endif
            <p class="mt-2 text-xs" style="color:var(--el-faint)">{{ $quiz->questions_count }} pertanyaan • {{ $quiz->timer }} menit</p>
            @php $finishedAttempt = $quiz->attempts->first(function ($attempt) {
                return $attempt->finished_at !== null;
            }); @endphp
            @if ($finishedAttempt)
                <div class="mt-4 flex flex-wrap items-center gap-3 rounded-xl px-3 py-2.5" style="background:var(--el-success-tint)">
                    <span class="badge badge-success"><i class="fas fa-check mr-1" aria-hidden="true"></i>Selesai</span>
                    <span class="text-xs font-semibold" style="color:var(--el-success)">Nilai: {{ $finishedAttempt->score ?? 0 }}</span>
                    <a href="{{ route('quiz-attempts.show', $finishedAttempt) }}" class="link text-xs">Lihat hasil</a>
                </div>
            @elseif (now()->greaterThanOrEqualTo($quiz->schedule_at))
                <form method="POST" action="{{ route('quiz-attempts.start', $quiz) }}" class="mt-4">
                    @csrf
                    <button class="btn btn-primary text-xs">Mulai Kuis</button>
                </form>
            @else
                <p class="mt-4 text-xs" style="color:var(--el-faint)">Mulai {{ $quiz->schedule_at->format('d M Y H:i') }}</p>
            @endif
        </article>
    @empty
        <p class="text-sm" style="color:var(--el-faint)">Belum ada kuis untuk kelas Anda.</p>
    @endforelse
</div>

@push('scripts')
<script>
    document.querySelectorAll('[data-skill-filter]').forEach(function (button) {
        button.addEventListener('click', function () {
            const selectedSkill = button.dataset.skillFilter;
            document.querySelectorAll('[data-skill-filter]').forEach(function (item) {
                item.classList.toggle('is-active', item === button);
            });
            document.querySelectorAll('.quiz-card').forEach(function (card) {
                card.style.display = selectedSkill === 'All' || card.dataset.skill === selectedSkill ? '' : 'none';
            });
        });
    });
</script>
@endpush
@endsection
