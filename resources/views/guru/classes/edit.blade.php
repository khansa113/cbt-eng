@extends('layouts.app')
@section('title', 'Edit Kelas')
@section('content')
    <div class="mx-auto max-w-xl">
        <h1 class="mb-6 text-2xl font-bold">Edit Kelas</h1>
        <form method="POST" action="{{ route('classes.update', $class) }}" class="space-y-4 rounded-2xl border bg-white p-6">
            @csrf @method('PUT')<div><label class="mb-1 block text-xs font-semibold">Nama Kelas</label><input
                    name="name" value="{{ $class->name }}" required maxlength="100"
                    class="w-full rounded-xl border px-4 py-2.5 text-sm"></div>
            <div><label class="mb-1 block text-xs font-semibold">Jadwal</label><input name="schedule"
                    value="{{ $class->schedule }}" class="w-full rounded-xl border px-4 py-2.5 text-sm"></div>
            <div><label class="mb-1 block text-xs font-semibold">Ruangan</label><input name="room"
                    value="{{ $class->room }}" maxlength="100" class="w-full rounded-xl border px-4 py-2.5 text-sm"></div>
            <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Perbarui Kelas</button>
        </form>
    </div>
@endsection
