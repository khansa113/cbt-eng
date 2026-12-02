@extends('layouts.app')
@section('title', 'Detail Jadwal')
@section('content')
<article class="mx-auto max-w-xl rounded-2xl border bg-white p-6"><p class="text-sm text-slate-500">{{ $schedule->class->name }}</p><h1 class="mt-2 text-2xl font-bold">{{ $schedule->title }}</h1><p class="mt-4 text-sm">{{ $schedule->starts_at->format('d M Y H:i') }}–{{ $schedule->ends_at->format('H:i') }}</p><a href="{{ route('schedules.edit', $schedule) }}" class="mt-5 inline-block rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Edit Jadwal</a></article>
@endsection
