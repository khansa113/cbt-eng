@extends('layouts.app')
@section('title', 'Tugas Digital')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6" data-animate>
    <div>
        <p class="eyebrow">Tugas Digital</p>
        <h1 class="page-title text-3xl mt-1.5">Kerjakan tugas kelasmu</h1>
        <p class="page-lede mt-1">Pilih jenis keterampilan, lalu buka tugas yang diberikan guru.</p>
    </div>
</div>

<div class="chip-row mb-6" data-animate>
    <button type="button" data-task-filter="All" class="filter-chip is-active">Semua</button>
    <button type="button" data-task-filter="Listening" class="filter-chip">Listening</button>
    <button type="button" data-task-filter="Writing" class="filter-chip">Writing</button>
    <button type="button" data-task-filter="Speaking" class="filter-chip">Speaking</button>
</div>

<div class="grid gap-4 md:grid-cols-2">
    @forelse($assignments as $assignment)
        @php $latestSubmission = $assignment->submissions->first(); @endphp
        <a href="{{ route('siswa.assignments.show', $assignment) }}" data-task-skill="{{ $assignment->skill }}"
            class="row-item task-card block" data-animate>
            <div class="flex items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2">
                    <span class="badge badge-accent">{{ $assignment->skill }}</span>
                    @if (($latestSubmission && $latestSubmission->remedial_access))
                        <span class="badge badge-danger">Perlu Remedial</span>
                    @elseif ($latestSubmission)
                        <span class="badge badge-success"><i class="fas fa-check mr-1" aria-hidden="true"></i>Selesai</span>
                    @else
                        <span class="badge badge-neutral">Belum Dikumpulkan</span>
                    @endif
                </div>
                <span class="text-[11px] font-semibold" style="color:var(--el-coral)">Tenggat {{ $assignment->deadline->format('d M Y, H:i') }}</span>
            </div>
            <h2 class="mt-3 font-semibold text-base" style="color:var(--el-ink)">{{ $assignment->title }}</h2>
            <p class="mt-1.5 line-clamp-2 text-xs" style="color:var(--el-muted)">{{ $assignment->instruction }}</p>
            <span class="link text-xs inline-block mt-3">Buka tugas <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i></span>
        </a>
    @empty
        <div class="empty md:col-span-2">Belum ada tugas untuk kelas Anda.</div>
    @endforelse
</div>
<div id="task-empty" class="empty hidden">Tidak ada tugas untuk keterampilan ini.</div>

@push('scripts')
<script>
    document.querySelectorAll('[data-task-filter]').forEach(function (button) {
        button.addEventListener('click', function () {
            const selected = button.dataset.taskFilter;
            document.querySelectorAll('[data-task-filter]').forEach(function (item) {
                item.classList.toggle('is-active', item === button);
            });
            let visible = 0;
            document.querySelectorAll('.task-card').forEach(function (card) {
                const show = selected === 'All' || card.dataset.taskSkill === selected;
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            document.getElementById('task-empty').classList.toggle('hidden', visible > 0);
        });
    });
</script>
@endpush
@endsection
