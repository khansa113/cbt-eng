@extends('layouts.app')
@section('title','Edit Pengumuman')
@section('content')
<div class="mx-auto max-w-xl">
    <h1 class="mb-6 text-2xl font-bold">Edit Pengumuman</h1>
    <form method="POST" action="{{ route('announcements.update',$announcement) }}" class="space-y-4 rounded-2xl border bg-white p-6">
        @csrf @method('PUT')
        <div><label class="mb-1 block text-xs font-semibold">Judul</label><input name="title" value="{{ $announcement->title }}" required class="w-full rounded-xl border px-4 py-2.5 text-sm"></div>
        <div><label class="mb-1 block text-xs font-semibold">Label</label><input name="label" value="{{ $announcement->label }}" class="w-full rounded-xl border px-4 py-2.5 text-sm"></div>
        <div><label class="mb-1 block text-xs font-semibold">Isi</label><textarea name="description" required class="w-full rounded-xl border px-4 py-2.5 text-sm">{{ $announcement->description }}</textarea></div>
        <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Perbarui Pengumuman</button>
    </form>
</div>
@endsection
