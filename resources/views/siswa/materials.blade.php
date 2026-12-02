@extends('layouts.app')
@section('title', 'Materi Pembelajaran')
@section('content')
<h1 class="mb-6 text-2xl font-bold text-slate-900">Materi Pembelajaran</h1>
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    @forelse ($materials as $material)
        <article class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <span class="rounded-md bg-blue-50 px-2 py-1 text-[10px] font-bold uppercase text-blue-600">{{ $material->category }}</span>
            <h2 class="mt-3 font-bold text-slate-900">{{ $material->title }}</h2>
            <p class="mt-2 text-sm text-slate-500">{{ $material->description }}</p>
            @if ($material->pdf_file)<a href="{{ route('materials.file', [$material, 'pdf']) }}" target="_blank" class="mt-4 inline-block text-xs font-semibold text-blue-600">Buka PDF</a>@endif
            @if ($material->audio_file)<audio class="mt-4 w-full" controls src="{{ route('materials.file', [$material, 'audio']) }}"></audio>@endif
        </article>
    @empty
        <p class="text-sm text-slate-500">Belum ada materi untuk kelas Anda.</p>
    @endforelse
</div>
@endsection
