@extends('layouts.app')
@section('title', 'Jadwal Kelas')
@section('content')
<h1 class="mb-6 text-2xl font-bold">Jadwal Kelas</h1>
<div class="overflow-x-auto rounded-2xl border bg-white"><table class="w-full text-left text-sm"><thead class="border-b text-xs uppercase text-slate-400"><tr><th class="px-5 py-3">Jadwal</th><th class="px-5 py-3">Kelas</th><th class="px-5 py-3">Materi</th><th class="px-5 py-3">Waktu</th></tr></thead><tbody>@forelse($schedules as $schedule)<tr class="border-b"><td class="px-5 py-4">{{ $schedule->starts_at->format('d M Y') }}</td><td class="px-5 py-4">{{ $schedule->class->name }}</td><td class="px-5 py-4">{{ $schedule->title }}</td><td class="px-5 py-4">{{ $schedule->starts_at->format('H:i') }}–{{ $schedule->ends_at->format('H:i') }}</td></tr>@empty<tr><td colspan="4" class="px-5 py-6 text-slate-500">Belum ada jadwal kelas.</td></tr>@endforelse</tbody></table></div>
@endsection
