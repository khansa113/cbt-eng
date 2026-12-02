@extends('layouts.app')
@section('title', 'Pengumuman')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6" data-animate>
    <div>
        <p class="eyebrow">Komunikasi</p>
        <h1 class="page-title text-3xl mt-1.5">Pengumuman</h1>
        <p class="page-lede mt-1">Sampaikan informasi penting kepada seluruh siswa di kelas Anda.</p>
    </div>
    <button type="button" class="btn btn-primary" data-open-modal="announcement-create-modal">
        <i class="fas fa-plus" aria-hidden="true"></i> Buat Pengumuman
    </button>
</div>
@if(session('success'))<div class="alert alert-success mb-4">{{ session('success') }}</div>@endif
<div class="space-y-3">
    @forelse($announcements as $announcement)
        <article class="row-item" data-animate>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-semibold" style="color:var(--el-ink)">{{ $announcement->title }}</h2>
                        @if ($announcement->label)
                            <span class="badge badge-accent">{{ $announcement->label }}</span>
                        @endif
                    </div>
                    <p class="mt-2 text-sm" style="color:var(--el-muted)">{{ $announcement->description }}</p>
                    <p class="mt-2 text-xs" style="color:var(--el-faint)">{{ $announcement->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="flex flex-none gap-3">
                    <button type="button" class="link text-xs font-semibold" data-edit-announcement
                        data-action="{{ route('announcements.update', $announcement) }}"
                        data-title="{{ $announcement->title }}" data-label="{{ $announcement->label }}"
                        data-description="{{ $announcement->description }}">Edit</button>
                    <form method="POST" action="{{ route('announcements.destroy', $announcement) }}">@csrf
                        @method('DELETE')<button class="text-xs font-semibold" style="color:var(--el-danger)">Hapus</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <p class="text-sm" style="color:var(--el-faint)">Belum ada pengumuman.</p>
    @endforelse
</div>

<div class="modal-backdrop" id="announcement-create-modal" role="dialog" aria-modal="true" aria-labelledby="announcement-create-title">
    <div class="modal-card">
        <div class="modal-head">
            <div>
                <h2 class="modal-title" id="announcement-create-title">Buat Pengumuman</h2>
                <p class="modal-sub">Pengumuman langsung tampil untuk seluruh siswa.</p>
            </div>
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup"><i class="fas fa-xmark" aria-hidden="true"></i></button>
        </div>
        <form method="POST" action="{{ route('announcements.store') }}" class="space-y-4">
            @csrf
            <div><label class="mb-1 block text-xs font-semibold">Judul</label><input name="title" required class="field w-full"></div>
            <div><label class="mb-1 block text-xs font-semibold">Label</label><input name="label" class="field w-full" placeholder="opsional"></div>
            <div><label class="mb-1 block text-xs font-semibold">Isi</label><textarea name="description" required rows="4" class="field w-full"></textarea></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" data-close-modal>Batal</button>
                <button class="btn btn-primary">Publikasikan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-backdrop" id="announcement-edit-modal" role="dialog" aria-modal="true" aria-labelledby="announcement-edit-title">
    <div class="modal-card">
        <div class="modal-head">
            <div>
                <h2 class="modal-title" id="announcement-edit-title">Edit Pengumuman</h2>
                <p class="modal-sub">Perbarui isi pengumuman yang sudah tayang.</p>
            </div>
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup"><i class="fas fa-xmark" aria-hidden="true"></i></button>
        </div>
        <form method="POST" action="" class="space-y-4" id="announcement-edit-form">
            @csrf @method('PUT')
            <div><label class="mb-1 block text-xs font-semibold">Judul</label><input name="title" id="announcement-edit-title-field" required class="field w-full"></div>
            <div><label class="mb-1 block text-xs font-semibold">Label</label><input name="label" id="announcement-edit-label-field" class="field w-full" placeholder="opsional"></div>
            <div><label class="mb-1 block text-xs font-semibold">Isi</label><textarea name="description" id="announcement-edit-description-field" required rows="4" class="field w-full"></textarea></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" data-close-modal>Batal</button>
                <button class="btn btn-primary">Perbarui</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.modal-backdrop').forEach(function (modal) {
        document.body.appendChild(modal);
    });

    const openModal = (modal) => { modal.classList.add('is-open'); document.body.classList.add('modal-open'); };
    const closeModal = (modal) => { modal.classList.remove('is-open'); document.body.classList.remove('modal-open'); };

    document.querySelectorAll('[data-open-modal]').forEach(function (button) {
        button.addEventListener('click', function () {
            const modal = document.getElementById(button.dataset.openModal);
            if (modal) openModal(modal);
        });
    });

    document.querySelectorAll('[data-edit-announcement]').forEach(function (button) {
        button.addEventListener('click', function () {
            const form = document.getElementById('announcement-edit-form');
            form.action = button.dataset.action;
            document.getElementById('announcement-edit-title-field').value = button.dataset.title;
            document.getElementById('announcement-edit-label-field').value = button.dataset.label;
            document.getElementById('announcement-edit-description-field').value = button.dataset.description;
            openModal(document.getElementById('announcement-edit-modal'));
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach(function (button) {
        button.addEventListener('click', function () { closeModal(button.closest('.modal-backdrop')); });
    });

    document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function (event) { if (event.target === backdrop) closeModal(backdrop); });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop.is-open').forEach(closeModal);
        }
    });
</script>
@endpush
@endsection
