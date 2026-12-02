@extends('layouts.app')
@section('title', 'Agenda Akademik')
@section('content')
    <h1 class="mb-6 text-2xl font-bold">
        Agenda Akademik</h1>
    <div class="space-y-3">
        @forelse($agendas as $agenda)
            <article
                class="rounded-2xl border-l-4 bg-white p-5 shadow-sm {{ $agenda->type === 'exam' ? 'border-red-500' : ($agenda->type === 'assignment' ? 'border-amber-400' : 'border-emerald-500') }}">
                <p class="text-xs font-semibold uppercase text-slate-500">{{ $agenda->date->format('d M Y') }} •
                    {{ ucfirst($agenda->type) }}</p>
                <h2 class="mt-2 font-bold">{{ $agenda->title }}</h2>
                @if ($agenda->description)
                    <p class="mt-2 text-sm text-slate-500">{{ $agenda->description }}</p>
                @endif
            </article>
        @empty<p class="text-sm text-slate-500">Belum ada agenda.</p>
        @endforelse
    </div>
@endsection
