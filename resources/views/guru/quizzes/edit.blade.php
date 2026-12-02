@extends('layouts.app')
@section('title', 'Kelola Pertanyaan')
@section('content')
<div class="mb-6" data-animate>
    <p class="eyebrow">Kelola Kuis</p>
    <h1 class="page-title text-2xl mt-1.5">{{ $quiz->title }}</h1>
    <p class="page-lede mt-1">Atur detail kuis dan susun pertanyaan. Tekan Selesai jika kuis siap dipublikasikan.</p>
</div>
<div class="grid gap-6 lg:grid-cols-2">
    <div>
        <form method="POST" action="{{ route('quizzes.update', $quiz) }}" class="mb-5 space-y-3 card-soft p-5" data-animate>
            @csrf @method('PUT')
            <div><label class="mb-1 block text-xs font-semibold">Judul</label><input name="title" value="{{ $quiz->title }}" required maxlength="100" class="field w-full"></div>
            <div><label class="mb-1 block text-xs font-semibold">Deskripsi / Header Kuis</label><textarea name="description" maxlength="500" rows="2" class="field w-full">{{ $quiz->description }}</textarea></div>
            <div><label class="mb-1 block text-xs font-semibold">Kelas</label><select name="class_id" required class="field w-full">@foreach($classes as $class)<option value="{{ $class->id }}" @selected($quiz->class_id == $class->id)>{{ $class->name }}</option>@endforeach</select></div>
            <div class="grid gap-3 md:grid-cols-3">
                <select name="skill" required class="field">@foreach(['Listening','Writing','Speaking'] as $skill)<option value="{{ $skill }}" @selected($quiz->skill==$skill)>{{ $skill }}</option>@endforeach</select>
                <select name="difficulty" required class="field">@foreach(['Easy','Medium','Hard'] as $difficulty)<option value="{{ $difficulty }}" @selected($quiz->difficulty==$difficulty)>{{ $difficulty }}</option>@endforeach</select>
                <input type="number" name="timer" min="1" value="{{ $quiz->timer }}" required class="field">
            </div>
            <div><label class="mb-1 block text-xs font-semibold">Jadwal Mulai</label><input type="datetime-local" name="schedule_at" value="{{ $quiz->schedule_at ? $quiz->schedule_at->format('Y-m-d\TH:i') : '' }}" required class="field w-full"></div>
            <select name="status" required class="field w-full"><option value="draft" @selected($quiz->status=='draft')>Draft</option><option value="published" @selected($quiz->status=='published')>Publish</option></select>
            <div class="flex flex-wrap gap-2 pt-1">
                <button class="btn btn-secondary">Simpan Perubahan</button>
            </div>
            <div class="rounded-xl p-4" style="background:var(--el-success-tint)">
                <p class="text-sm font-semibold" style="color:var(--el-success)">Kuis sudah siap dipublikasikan?</p>
                <button name="action" value="done" class="btn btn-success w-full py-3 mt-3 text-sm" onclick="return confirm('Selesaikan dan publikasikan kuis ini ke siswa?')">
                    <i class="fas fa-circle-check" aria-hidden="true"></i> Selesaikan &amp; Publikasikan Kuis
                </button>
                <p class="mt-2 text-xs" style="color:var(--el-success)">Bisa langsung dipublikasikan tanpa menyimpan draft lebih dulu. Pastikan minimal ada 1 pertanyaan.</p>
            </div>
        </form>
        <form method="POST" action="{{ route('quizzes.questions.store', $quiz) }}" enctype="multipart/form-data" class="space-y-3 card-soft p-5" data-animate>
            @csrf
            <h2 class="font-semibold" style="color:var(--el-ink)">Tambah Pertanyaan</h2>
            <textarea name="question_text" required placeholder="Teks pertanyaan" class="field w-full"></textarea>
            @foreach(['a'=>'A','b'=>'B','c'=>'C','d'=>'D'] as $key=>$letter)
                <input name="option_{{ $key }}" required placeholder="Pilihan {{ $letter }}" class="field w-full">
            @endforeach
            <div class="grid gap-3 md:grid-cols-2">
                <select name="answer_key" required class="field"><option>A</option><option>B</option><option>C</option><option>D</option></select>
                <input type="number" name="weight" min="1" max="100" value="1" required class="field" placeholder="Bobot (maks 100)">
            </div>
            <input type="file" name="media_file" accept=".jpg,.jpeg,.png,.mp3,.wav" class="text-sm">
            <button class="btn btn-primary">Tambah Pertanyaan</button>
        </form>
    </div>
    <div data-animate>
        <h2 class="mb-4 text-lg font-semibold" style="color:var(--el-ink)">Daftar Pertanyaan</h2>
        <div class="space-y-3">
            @forelse($quiz->questions as $question)
                <div class="row-item">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold" style="color:var(--el-ink)">{{ $question->question_text }}</p>
                            <p class="mt-2 text-xs" style="color:var(--el-faint)">Jawaban: {{ $question->answer_key }} • Bobot: {{ $question->weight }}</p>
                            <a href="{{ route('questions.edit', $question) }}" class="link mt-2 inline-block text-xs">Edit</a>
                        </div>
                        <form method="POST" action="{{ route('questions.destroy', $question) }}">@csrf @method('DELETE')
                            <button class="text-xs font-semibold" style="color:var(--el-danger)">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm" style="color:var(--el-faint)">Belum ada pertanyaan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
