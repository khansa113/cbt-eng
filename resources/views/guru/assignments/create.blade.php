@extends('layouts.app')
@section('title', 'Buat Tugas')
@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Buat Tugas</h1>
        <form method="POST" action="{{ route('assignments.store') }}"
            class="space-y-4 rounded-2xl border border-slate-100 bg-white p-6">@csrf
            <div><label class="mb-1 block text-xs font-semibold">Judul</label><input name="title" required maxlength="100"
                    class="field w-full"></div>
            <div><label class="mb-1 block text-xs font-semibold">Jenis Tugas</label><select name="skill" required
                    class="field w-full">
                    @foreach (['Listening', 'Writing', 'Speaking'] as $skill)
                        <option value="{{ $skill }}">{{ $skill }}</option>
                    @endforeach
                </select></div>
            <div><label class="mb-1 block text-xs font-semibold">Instruksi</label>
                <textarea name="instruction" required class="field w-full"></textarea>
            </div>
            <div><label class="mb-1 block text-xs font-semibold">Kelas</label><select name="class_id" required
                    class="field w-full">
                    <option value="">Pilih kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select></div>
            <div class="grid gap-4 md:grid-cols-3">
                <div><label class="mb-1 block text-xs font-semibold">Deadline</label><input type="datetime-local"
                        name="deadline" required class="field w-full"></div>
                <div><label class="mb-1 block text-xs font-semibold">Bobot</label><input type="number" name="weight"
                        value="100" min="1" max="100" required
                        class="field w-full"></div>
                <div><label class="mb-1 block text-xs font-semibold">Percobaan</label><input type="number"
                        name="max_attempt" value="1" min="1" max="10" required
                        class="field w-full"></div>
            </div>
            <button class="btn btn-primary">Simpan Tugas</button>
        </form>
    </div>
@endsection
