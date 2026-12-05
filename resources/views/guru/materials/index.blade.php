@extends('layouts.app')

@section('title', 'Kelola Materi')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Kelola Materi</h1>
        <a href="{{ route('materials.create') }}"
            class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white">Tambah Materi</a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto rounded-2xl border border-slate-100 bg-white">
        <table id="materials-table" class="w-full text-left text-sm">
            <thead class="border-b border-slate-100 text-xs uppercase text-slate-400">
                <tr>
                    <th class="px-5 py-3">Judul</th>
                    <th class="px-5 py-3">Kelas</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($materials as $material)
                    <tr>
                        <td class="px-5 py-4 font-semibold text-slate-800">{{ $material->title }}</td>
                        <td class="px-5 py-4 text-slate-600">{{ $material->class->name }}</td>
                        <td class="px-5 py-4 text-slate-600">{{ $material->category }}</td>
                        <td class="px-5 py-4"><span
                                class="rounded-md px-2 py-1 text-xs {{ $material->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ ucfirst($material->status) }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <a href="{{ route('materials.edit', $material) }}"
                                class="mr-3 text-xs font-semibold text-blue-600">Edit</a>
                            <form method="POST" action="{{ route('materials.destroy', $material) }}"
                                onsubmit="return confirm('Hapus materi ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-semibold text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
