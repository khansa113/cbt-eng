@extends('layouts.app')
@section('title', 'Kelola Kelas')
@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Kelola Kelas</h1><a href="{{ route('classes.create') }}"
            class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white">Tambah Kelas</a>
    </div>
    <div class="overflow-x-auto rounded-2xl border bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b text-xs uppercase text-slate-400">
                <tr>
                    <th class="px-5 py-3">Nama Kelas</th>
                    <th class="px-5 py-3">Jadwal</th>
                    <th class="px-5 py-3">Ruangan</th>
                    <th class="px-5 py-3">Siswa</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $class)
                    <tr class="border-b">
                        <td class="px-5 py-4 font-semibold">{{ $class->name }}</td>
                        <td class="px-5 py-4">{{ $class->schedule ?? '-' }}</td>
                        <td class="px-5 py-4">{{ $class->room ?? '-' }}</td>
                        <td class="px-5 py-4">{{ $class->students_count }}</td>
                        <td class="px-5 py-4"><a href="{{ route('classes.edit', $class) }}"
                                class="mr-3 text-xs font-semibold text-blue-600">Edit</a>
                            <form method="POST" action="{{ route('classes.destroy', $class) }}" class="inline">@csrf
                                @method('DELETE')<button class="text-xs font-semibold text-red-600">Hapus</button></form>
                        </td>
                </tr>@empty<tr>
                        <td colspan="5" class="px-5 py-6 text-slate-500">Belum ada kelas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
