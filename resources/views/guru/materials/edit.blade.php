@extends('layouts.app')
@section('title', 'Edit Materi')
@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold text-slate-900">Edit Materi</h1>
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('materials.update', $material) }}" enctype="multipart/form-data"
            class="space-y-4 rounded-2xl border border-slate-100 bg-white p-6">
            @csrf @method('PUT')
            <div><label class="mb-1 block text-xs font-semibold">Judul</label><input name="title"
                    value="{{ old('title', $material->title) }}" required maxlength="100"
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div><label class="mb-1 block text-xs font-semibold">Deskripsi</label>
                <textarea name="description" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('description', $material->description) }}</textarea>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-xs font-semibold">Kelas</label><select name="class_id" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected($material->class_id === $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select></div>
                <div><label class="mb-1 block text-xs font-semibold">Kategori</label><input name="category"
                        value="{{ old('category', $material->category) }}" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-xs font-semibold">PDF Baru</label><input type="file" name="pdf_file"
                        accept=".pdf" class="w-full text-sm"></div>
                <div><label class="mb-1 block text-xs font-semibold">Audio Baru</label><input type="file"
                        name="audio_file" accept=".mp3,.wav" class="w-full text-sm"></div>
            </div>
            <div><label class="mb-1 block text-xs font-semibold">Transkrip</label>
                <textarea name="transcript" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('transcript', $material->transcript) }}</textarea>
            </div>
            <div><label class="mb-1 block text-xs font-semibold">Status</label><select name="status" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    <option value="draft" @selected($material->status === 'draft')>Draft</option>
                    <option value="published" @selected($material->status === 'published')>Publish</option>
                </select></div>
            <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Perbarui Materi</button>
        </form>
    </div>
@endsection
