@extends('layouts.app')
@section('title', 'Kelola Agenda')
@section('content')
<div class="mb-6 flex items-center justify-between"><h1 class="text-2xl font-bold text-slate-900">Agenda Akademik</h1><a href="{{ route('agendas.create') }}" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white">Tambah Agenda</a></div>
@if (session('success'))<div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>@endif
<div class="overflow-x-auto rounded-2xl border border-slate-100 bg-white">
    <table class="w-full text-left text-sm"><thead class="border-b border-slate-100 text-xs uppercase text-slate-400"><tr><th class="px-5 py-3">Judul</th><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Jenis</th><th class="px-5 py-3"></th></tr></thead><tbody class="divide-y divide-slate-100">
    @foreach ($agendas as $agenda)<tr><td class="px-5 py-4 font-semibold text-slate-800">{{ $agenda->title }}</td><td class="px-5 py-4">{{ $agenda->date->format('d M Y') }}</td><td class="px-5 py-4">{{ ucfirst($agenda->type) }}</td><td class="px-5 py-4"><a href="{{ route('agendas.edit', $agenda) }}" class="mr-3 text-xs font-semibold text-blue-600">Edit</a><form class="inline" method="POST" action="{{ route('agendas.destroy', $agenda) }}">@csrf @method('DELETE')<button class="text-xs font-semibold text-red-600">Hapus</button></form></td></tr>@endforeach
    </tbody></table>
</div>
@endsection
