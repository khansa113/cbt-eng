@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-xl">
        <h1 class="mb-6 text-2xl font-bold text-slate-900">Edit Agenda</h1>
        <form method="POST" action="{{ route('agendas.update', $agenda) }}"
            class="space-y-4 rounded-2xl border border-slate-100 bg-white p-6">@csrf @method('PUT')
            <div><label class="mb-1 block text-xs font-semibold">Judul</label><input name="title"
                    value="{{ $agenda->title }}" required maxlength="100"
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div><label class="mb-1 block text-xs font-semibold">Tanggal</label><input type="date" name="date"
                    value="{{ $agenda->date->format('Y-m-d') }}" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div><label class="mb-1 block text-xs font-semibold">Jenis</label><select name="type" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    <option value="exam" @selected($agenda->type === 'exam')>Ujian</option>
                    <option value="assignment" @selected($agenda->type === 'assignment')>Tugas</option>
                    <option value="activity" @selected($agenda->type === 'activity')>Kegiatan</option>
                </select></div>
            <div><label class="mb-1 block text-xs font-semibold">Deskripsi</label>
                <textarea name="description" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ $agenda->description }}</textarea>
            </div>
            <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Perbarui Agenda</button>
        </form>
    </div>
@endsection
