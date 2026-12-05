@extends('layouts.app')
@section('title', $assignment->title)
@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6" data-animate>
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge badge-accent">{{ $assignment->skill }}</span>
                @if ($remedialOpen)
                    <span class="badge badge-danger">Perlu Remedial</span>
                @elseif ($hasSubmitted)
                    <span class="badge badge-success"><i class="fas fa-check mr-1" aria-hidden="true"></i>Selesai</span>
                @else
                    <span class="badge badge-neutral">Belum Dikumpulkan</span>
                @endif
            </div>
            <h1 class="page-title text-2xl mt-3">{{ $assignment->title }}</h1>
            <p class="page-lede mt-2">{{ $assignment->instruction }}</p>
            <p class="mt-3 text-xs font-semibold" style="color:var(--el-coral)">Tenggat:
                {{ $assignment->deadline->format('d M Y H:i') }}</p>
        </div>

        @if ($remedialOpen)
            <div class="alert alert-danger mb-5" data-animate>
                <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
                <span>
                    <strong>Kesempatan remedial dibuka.</strong>
                    @if (($submission && $submission->remedial_note))
                        Catatan guru: {{ $submission->remedial_note }}
                    @else
                        Guru memberi Anda kesempatan mengumpulkan ulang tugas ini.
                    @endif
                </span>
            </div>
        @endif

        @if ($submission)
            <div class="card-soft p-5 mb-5" data-animate>
                <p class="font-semibold" style="color:var(--el-ink)">
                    Pengumpulan terakhir: {{ ($submission->submitted_at ? $submission->submitted_at->format('d M Y H:i') : '-') }}
                </p>
                <p class="mt-1 text-xs" style="color:var(--el-faint)">Status: {{ ucfirst($submission->status) }}</p>
                @if ($submission->file_path)
                    <a href="{{ route('submissions.file', $submission) }}" target="_blank" class="link mt-2 inline-block text-sm">
                        Buka file yang dikumpulkan</a>
                @endif
                @if ($submission->drive_link)
                    <a href="{{ $submission->drive_link }}" target="_blank" rel="noopener noreferrer"
                        class="link mt-2 inline-block text-sm">Buka tautan pengumpulan</a>
                @endif
                <p class="mt-2 text-sm" style="color:var(--el-muted)">
                    @if ($submission->score !== null)
                        Nilai: {{ $submission->score }}
                    @else
                        Menunggu penilaian
                    @endif
                </p>
                @if ($submission->feedback)
                    <p class="mt-2 text-sm">Umpan balik: {{ $submission->feedback }}</p>
                @endif
            </div>
        @endif

        @if ($hasSubmitted && ! $remedialOpen)
            <p class="text-sm font-semibold" style="color:var(--el-success)">
                <i class="fas fa-circle-check mr-1" aria-hidden="true"></i>
                Tugas sudah selesai dikumpulkan. Anda tidak dapat mengumpulkan ulang kecuali guru memberi akses remedial.
            </p>
        @endif

        @if ($canSubmit)
            <form method="POST" action="{{ route('submissions.store', $assignment) }}" enctype="multipart/form-data"
                class="card-soft p-6 space-y-4" data-animate>
                @csrf
                <p class="text-sm font-semibold" style="color:var(--el-ink)">
                    {{ $remedialOpen ? 'Kumpulkan Ulang Tugas' : 'Kumpulkan Tugas' }}
                </p>
                <p class="text-xs" style="color:var(--el-faint)">Percobaan ke-{{ $submissionCount + 1 }}</p>
                <div><label class="mb-1 block text-xs font-semibold">Unggah PDF (maks. 10 MB)</label><input type="file"
                        name="file" accept=".pdf" class="field w-full"></div>
                <div class="text-center text-xs" style="color:var(--el-faint)">atau</div>
                <div><label class="mb-1 block text-xs font-semibold">Tautan Google Drive</label><input type="url"
                        name="drive_link" class="field w-full"></div>
                <button class="btn btn-primary">{{ $remedialOpen ? 'Kumpulkan Ulang' : 'Kumpulkan Tugas' }}</button>
            </form>
        @elseif (! $hasSubmitted && $deadlinePassed)
            <p class="mt-5 text-sm font-semibold" style="color:var(--el-danger)">Batas waktu pengumpulan telah berakhir.</p>
        @endif
    </div>
@endsection
