@extends('layouts.app')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Hasil Kuis Saya</h1>
    <div class="overflow-x-auto rounded-2xl border bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b text-xs uppercase text-slate-400">
                <tr>
                    <th class="px-5 py-3">Kuis</th>
                    <th class="px-5 py-3">Skor</th>
                    <th class="px-5 py-3">Benar</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($attempts as $attempt)
                    <tr class="border-b">
                        <td class="px-5 py-4 font-semibold">{{ $attempt->quiz->title }}</td>
                        <td class="px-5 py-4">{{ $attempt->score }}</td>
                        <td class="px-5 py-4">{{ $attempt->finished_at->format('d M Y H:i') }}</td>
                        <td class="px-5 py-4"><a href="{{ route('quiz-attempts.show', $attempt) }}"
                                class="text-xs font-semibold text-blue-600">Lihat</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-6 text-sm text-slate-500">Belum ada hasil kuis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
