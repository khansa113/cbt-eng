@extends('layouts.app')
@section('title', 'Edit Tugas')
@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Edit Tugas</h1>
        <form method="POST" action="{{ route('assignments.update', $assignment) }}"
            class="space-y-4 rounded-2xl border bg-white p-6">@csrf @method('PUT')
            <div><label class="mb-1 block text-xs font-semibold">Judul</label><input name="title"
                    value="{{ $assignment->title }}" required maxlength="100"
                    class="field w-full"></div>
            <div><label class="mb-1 block text-xs font-semibold">Jenis Tugas</label><select name="skill" required
                    class="field w-full">
                    @foreach (['Listening', 'Writing', 'Speaking'] as $skill)
                        <option value="{{ $skill }}" @selected($assignment->skill === $skill)>{{ $skill }}</option>
                    @endforeach
                </select></div>
            <div><label class="mb-1 block text-xs font-semibold">Instruksi</label>
                <textarea name="instruction" required class="field w-full">{{ $assignment->instruction }}</textarea>
            </div>
            <div><label class="mb-1 block text-xs font-semibold">Kelas</label><select name="class_id" required
                    class="field w-full">
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected($assignment->class_id == $class->id)>{{ $class->name }}</option>
                    @endforeach
                </select></div>
            <div class="grid gap-4 md:grid-cols-3">
                <div><label class="mb-1 block text-xs font-semibold">Deadline</label><input type="datetime-local"
                        name="deadline" value="{{ $assignment->deadline->format('Y-m-d\TH:i') }}" required
                        class="field w-full"></div>
                <div><label class="mb-1 block text-xs font-semibold">Bobot</label><input type="number" name="weight"
                        value="{{ $assignment->weight }}" min="1" max="100" required
                        class="field w-full"></div>
                <div><label class="mb-1 block text-xs font-semibold">Percobaan</label><input type="number"
                        name="max_attempt" value="{{ $assignment->max_attempt }}" min="1" max="10" required
                        class="field w-full"></div>
            </div>
            <button class="btn btn-primary">Perbarui Tugas</button>
        </form>
    </div>
@endsection
