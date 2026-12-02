@extends('layouts.app')

@section('title', 'Dashboard Siswa - EngLearn')

@section('content')
<div class="mb-7" data-animate>
    <p class="eyebrow">Dashboard Siswa</p>
    <h1 class="page-title text-3xl mt-1.5">Halo, {{ $student->name }}</h1>
    <p class="page-lede mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
</div>

<div class="hero-panel mb-7" data-animate>
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-7">
        <div class="max-w-xl">
            <p class="hero-eyebrow">Progres belajar</p>
            <h2>Teruskan <em>langkahmu</em>.</h2>
            <p class="text-sm mt-3">Selesaikan tugas dan kuis untuk menaikkan progres belajarmu.</p>

            <div class="mt-6 max-w-sm">
                <div class="flex justify-between text-xs mb-2" style="color:#c9b8d6">
                    <span>Penyelesaian</span><span>{{ $progress }}%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" data-progress="{{ $progress }}" style="width: {{ $progress }}%"></div>
                </div>
                <a href="{{ route('siswa.progress') }}" class="hero-link text-xs inline-block mt-3 underline underline-offset-4">Lihat rincian progres</a>
            </div>
        </div>
        <div class="hidden md:block text-right">
            <div class="serif-display" style="font-size:64px;line-height:1;color:#e8dcf2">{{ $progress }}<span style="font-size:28px">%</span></div>
            <div class="text-[10px] uppercase tracking-[.18em] mt-2" style="color:#b7abbf">tingkat penyelesaian</div>
        </div>
    </div>
</div>

<div class="summary grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8" data-animate>
    <div class="summary-stat">
        <div class="label">Progres</div>
        <div class="value">{{ $progress }}<small>%</small></div>
    </div>
    <div class="summary-stat">
        <div class="label">Tugas mendatang</div>
        <div class="value">{{ $assignments->count() }}</div>
    </div>
    <div class="summary-stat">
        <div class="label">Pengumuman</div>
        <div class="value">{{ $announcements->count() }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="section-title">Pengumuman</h3>
            <a href="{{ route('siswa.announcements') }}" class="link text-xs">Lihat semua</a>
        </div>

        @forelse ($announcements as $announcement)
            <div class="row-item space-y-1.5" data-animate>
                @if ($announcement->label)
                    <span class="badge badge-warning uppercase tracking-wide">{{ $announcement->label }}</span>
                @endif
                <h4 class="font-semibold text-sm pt-1" style="color:var(--el-ink)">{{ $announcement->title }}</h4>
                <p class="text-xs" style="color:var(--el-muted)">{{ $announcement->description }}</p>
            </div>
        @empty
            <div class="empty" data-animate>Belum ada pengumuman.</div>
        @endforelse
    </div>

    <div class="space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="section-title">Tugas Mendatang</h3>
            <a href="{{ route('siswa.agendas') }}" class="link text-xs">Lihat agenda</a>
        </div>

        @forelse ($assignments as $assignment)
            <div class="row-item space-y-2" data-animate>
                <span class="badge badge-warning">{{ $assignment->deadline->format('d M Y, H:i') }}</span>
                <h4 class="font-semibold text-sm" style="color:var(--el-ink)">{{ $assignment->title }}</h4>
                <p class="text-xs" style="color:var(--el-faint)">Bobot {{ $assignment->weight }} poin</p>
            </div>
        @empty
            <div class="empty" data-animate>Tidak ada tugas mendatang.</div>
        @endforelse
    </div>
</div>
@endsection
