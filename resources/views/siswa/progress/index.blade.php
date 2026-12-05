@extends('layouts.app')
@section('title', 'Progres Belajar - EngLearn')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">RUANG BELAJAR / SISWA</p>
        <h1 class="page-title">Progres Belajar</h1>
        <p class="page-lede">Ringkasan penyelesaian tugas dan kuis kelas Anda.</p>
    </div>
</div>

<div class="progress-summary panel">
    <div>
        <span class="stat-label">Penyelesaian keseluruhan</span>
        <strong>{{ $progress }}%</strong>
        <p>{{ $submittedAssignmentIds->count() + $completedQuizIds->count() }} dari {{ $assignments->count() + $quizzes->count() }} aktivitas selesai</p>
    </div>
    <div class="summary-chart"><canvas id="overallProgressChart" aria-label="Grafik penyelesaian keseluruhan"></canvas></div>
</div>

<div class="progress-chart-grid">
    <section class="panel">
        <div class="panel-heading"><div><h2>Penyelesaian Tugas</h2><p>Status pengumpulan tugas kelas</p></div></div>
        <div class="progress-bar-chart"><canvas id="assignmentProgressChart"></canvas></div>
    </section>
    <section class="panel">
        <div class="panel-heading"><div><h2>Penyelesaian Kuis</h2><p>Status pengerjaan kuis yang tersedia</p></div></div>
        <div class="progress-bar-chart"><canvas id="quizProgressChart"></canvas></div>
    </section>
</div>

<div class="progress-lists">
    <section class="panel">
        <div class="panel-heading"><div><h2>Riwayat Tugas</h2><p>Status setiap tugas</p></div></div>
        <div class="status-list">
            @forelse($assignments as $assignment)
                <div class="status-row">
                    <div><strong>{{ $assignment->title }}</strong><small>Batas: {{ $assignment->deadline->format('d M Y, H:i') }}</small></div>
                    <span class="status-pill {{ $submittedAssignmentIds->contains($assignment->id) ? 'is-done' : 'is-pending' }}">{{ $submittedAssignmentIds->contains($assignment->id) ? 'Dikumpulkan' : 'Belum dikumpulkan' }}</span>
                </div>
            @empty
                <p class="empty-state">Belum ada tugas.</p>
            @endforelse
        </div>
    </section>
    <section class="panel">
        <div class="panel-heading"><div><h2>Riwayat Kuis</h2><p>Status setiap kuis</p></div></div>
        <div class="status-list">
            @forelse($quizzes as $quiz)
                <div class="status-row">
                    <div><strong>{{ $quiz->title }}</strong><small>{{ $quiz->schedule_at->format('d M Y, H:i') }}</small></div>
                    <span class="status-pill {{ $completedQuizIds->contains($quiz->id) ? 'is-done' : 'is-pending' }}">{{ $completedQuizIds->contains($quiz->id) ? 'Selesai' : 'Belum dikerjakan' }}</span>
                </div>
            @empty
                <p class="empty-state">Belum ada kuis tersedia.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const chartText = '#64748b';
    const chartBlue = '#2563eb';
    const chartGray = '#e8edf4';
    const chartFont = { family: 'Arial, sans-serif' };
    const makeDoughnut = (id, done, total) => {
        const canvas = document.getElementById(id);
        if (!canvas || !window.Chart) return;
        new Chart(canvas, {
            type: 'doughnut',
            data: { labels: ['Selesai', 'Belum selesai'], datasets: [{ data: [done, Math.max(0, total - done)], backgroundColor: [chartBlue, chartGray], borderWidth: 0, cutout: '75%' }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });
    };
    const makeBar = (id, done, total) => {
        const canvas = document.getElementById(id);
        if (!canvas || !window.Chart) return;
        new Chart(canvas, {
            type: 'bar',
            data: { labels: ['Selesai', 'Belum selesai'], datasets: [{ data: [done, Math.max(0, total - done)], backgroundColor: [chartBlue, chartGray], borderRadius: 3, barThickness: 30 }] },
            options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0, color: chartText }, grid: { color: '#edf1f6' } }, y: { ticks: { color: chartText }, grid: { display: false } } } }
        });
    };
    makeDoughnut('overallProgressChart', {{ $submittedAssignmentIds->count() + $completedQuizIds->count() }}, {{ $assignments->count() + $quizzes->count() }});
    makeBar('assignmentProgressChart', {{ $submittedAssignmentIds->count() }}, {{ $assignments->count() }});
    makeBar('quizProgressChart', {{ $completedQuizIds->count() }}, {{ $quizzes->count() }});
</script>
@endpush
