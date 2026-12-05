@extends('layouts.app')
@section('title', $material->title)
@section('content')
    <article class="mx-auto max-w-3xl rounded-2xl border bg-white p-6">
        <p class="text-xs font-semibold uppercase text-blue-600">{{ $material->category }} • {{ $material->class->name }}</p>
        <h1 class="mt-2 text-2xl font-bold">{{ $material->title }}</h1>
        <p class="mt-3 text-sm text-slate-600">{{ $material->description }}</p>
        <p class="mt-4 text-xs text-slate-500">Status: {{ ucfirst($material->status) }}</p>
        @if ($material->pdf_file)
            <a href="{{ route('materials.file', [$material, 'pdf']) }}" target="_blank"
                class="mt-4 inline-block text-sm font-semibold text-blue-600">Buka PDF</a>
            @endif@if ($material->audio_file)
                <audio controls src="{{ route('materials.file', [$material, 'audio']) }}" class="mt-4 w-full"></audio>
            @endif
    </article>
@endsection
