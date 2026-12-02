@extends('layouts.app')
@section('title','Buat Pengumuman')
@section('content')
<div class="mx-auto max-w-xl"><h1 class="mb-6 text-2xl font-bold">Buat Pengumuman</h1><form method="POST" action="{{ route('announcements.store') }}" class="space-y-4 rounded-2xl border bg-white p-6">@csrf<div><label class="mb-1 block text-xs font-semibold">Judul</label><input name="title" required class="w-full rounded-xl border px-4 py-2.5 text-sm"></div><div><label class="mb-1 block text-xs font-semibold">Label</label><input name="label" class="w-full rounded-xl border px-4 py-2.5 text-sm"></div><div><label class="mb-1 block text-xs font-semibold">Isi</label><textarea name="description" required class="w-full rounded-xl border px-4 py-2.5 text-sm"></textarea></div><button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Publikasikan</button></form></div>
@endsection
