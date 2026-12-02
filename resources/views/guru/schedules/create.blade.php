@extends('layouts.app')
@section('title','Tambah Jadwal')
@section('content')
<div class="mx-auto max-w-xl"><h1 class="mb-6 text-2xl font-bold">Tambah Jadwal</h1><form method="POST" action="{{ route('schedules.store') }}" class="space-y-4 rounded-2xl border bg-white p-6">@csrf
<div><label class="mb-1 block text-xs font-semibold">Kelas</label><select name="class_id" required class="w-full rounded-xl border px-4 py-2.5 text-sm"><option value="">Pilih kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }}</option>@endforeach</select></div>
<div><label class="mb-1 block text-xs font-semibold">Materi/Jadwal</label><input name="title" required maxlength="255" class="w-full rounded-xl border px-4 py-2.5 text-sm"></div>
<div><label class="mb-1 block text-xs font-semibold">Mulai</label><input type="datetime-local" name="starts_at" required class="w-full rounded-xl border px-4 py-2.5 text-sm"></div>
<div><label class="mb-1 block text-xs font-semibold">Selesai</label><input type="datetime-local" name="ends_at" required class="w-full rounded-xl border px-4 py-2.5 text-sm"></div>
<button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Simpan Jadwal</button></form></div>
@endsection
