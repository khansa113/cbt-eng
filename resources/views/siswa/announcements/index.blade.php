@extends('layouts.app')
@section('title', 'Pengumuman')
@section('content')
    <h1 class="mb-6 text-2xl font-bold">
        Pengumuman</h1>
    <div class="space-y-4">
        @forelse($announcements as $announcement)
            <article class="rounded-2xl border bg-white p-5">
                @if ($announcement->label)
                    <span
                        class="rounded-md bg-amber-100 px-2 py-1 text-[10px] font-bold uppercase text-amber-700">{{ $announcement->label }}</span>
                @endif
                <h2 class="mt-2 font-bold">
                    {{ $announcement->title }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $announcement->description }}</p>
                <p class="mt-3 text-xs text-slate-400">{{ $announcement->created_at->format('d M Y H:i') }}</p>
        </article>@empty<p class="text-sm text-slate-500">Belum ada pengumuman.</p>
        @endforelse
    </div>
@endsection
