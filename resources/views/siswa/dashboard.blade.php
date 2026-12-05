@extends('layouts.app')

@section('title', 'Dashboard Siswa - EngLearn')

@section('content')
<div class="ref-page-heading">
    <div>
        <h1>Dashboard Siswa</h1>
        <p>{{ $student->class?->name ?? 'Kelas belum ditentukan' }} <span>·</span> {{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
</div>

<div class="ref-stat-grid">
    <section class="ref-stat-card">
        <div class="ref-stat-icon"><i class="fas fa-chart-pie"></i></div>
        <span>Progres Belajar</span>
        <strong>{{ $progress }}<small>%</small></strong>
        <em>{{ $submittedAssignmentCount + $completedQuizCount }} aktivitas selesai</em>
    </section>
    <section class="ref-stat-card">
        <div class="ref-stat-icon"><i class="far fa-clipboard"></i></div>
        <span>Tugas Dikumpulkan</span>
        <strong>{{ $submittedAssignmentCount }}<small> / {{ $totalAssignments }}</small></strong>
        <em>Dari seluruh tugas kelas</em>
    </section>
    <section class="ref-stat-card">
        <div class="ref-stat-icon"><i class="far fa-circle-check"></i></div>
        <span>Kuis Diselesaikan</span>
        <strong>{{ $completedQuizCount }}<small> / {{ $totalQuizzes }}</small></strong>
        <em>Dari kuis yang tersedia</em>
    </section>
</div>

<div class="ref-panel ref-quick-actions">
    <h2>Akses Cepat</h2>
    <div>
        <a href="{{ route('siswa.materials') }}"><i class="far fa-file-alt"></i> Materi Interaktif</a>
        <a href="{{ route('siswa.assignments') }}"><i class="far fa-clipboard"></i> Tugas Digital</a>
        <a href="{{ route('siswa.quizzes') }}"><i class="far fa-circle-question"></i> Kuis Interaktif</a>
    </div>
</div>

<div class="ref-dashboard-grid">
    <section class="ref-panel">
        <div class="ref-panel-heading">
            <div><h2>Ringkasan Progres</h2><p>Aktivitas belajar yang telah diselesaikan</p></div>
            <a href="{{ route('siswa.progress') }}">Lihat rincian</a>
        </div>
        <div class="ref-chart-area"><canvas id="studentDashboardProgress"></canvas></div>
    </section>
    <section class="ref-panel">
        <div class="ref-panel-heading">
            <div><h2>Tugas Mendatang</h2><p>Tenggat pengumpulan terdekat</p></div>
            <a href="{{ route('siswa.assignments') }}">Semua tugas</a>
        </div>
        <div class="ref-activity-list">
            @forelse ($assignments as $assignment)
                <a href="{{ route('siswa.assignments.show', $assignment) }}" class="ref-activity-row">
                    <span class="ref-date"><b>{{ $assignment->deadline->format('d') }}</b><small>{{ $assignment->deadline->translatedFormat('M') }}</small></span>
                    <span class="ref-activity-copy"><b>{{ $assignment->title }}</b><small>{{ $assignment->deadline->format('H:i') }} · {{ $assignment->weight }} poin</small></span>
                    <i class="fas fa-chevron-right"></i>
                </a>
            @empty
                <p class="ref-empty">Belum ada tugas mendatang.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
const studentProgressCanvas = document.getElementById('studentDashboardProgress');
if (studentProgressCanvas && window.Chart) {
    new Chart(studentProgressCanvas, {
        type: 'bar',
        data: {
            labels: ['Tugas', 'Kuis'],
            datasets: [
                { label: 'Selesai', data: [{{ $submittedAssignmentCount }}, {{ $completedQuizCount }}], backgroundColor: '#2864dc', borderRadius: 3, barThickness: 22 },
                { label: 'Belum selesai', data: [{{ max(0, $totalAssignments - $submittedAssignmentCount) }}, {{ max(0, $totalQuizzes - $completedQuizCount) }}], backgroundColor: '#e3e9f1', borderRadius: 3, barThickness: 22 }
            ]
        },
        options: {
            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 7, color: '#69788d', padding: 18 } } },
            scales: {
                x: { stacked: true, beginAtZero: true, ticks: { precision: 0, color: '#7b8798' }, grid: { color: '#edf1f5' } },
                y: { stacked: true, ticks: { color: '#42516a' }, grid: { display: false } }
            }
        }
    });
}
</script>
@endpush
