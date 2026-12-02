@extends('layouts.app')
@section('title', 'Hasil Kuis')
@section('content')
    <div class="mx-auto max-w-xl rounded-2xl border bg-white p-8 text-center">
        <p class="text-sm text-slate-500">Hasil {{ $attempt->quiz->title }}</p>
        <p class="mt-3 text-5xl font-bold text-blue-600">{{ $attempt->score }}</p>
        <p class="mt-4 text-sm text-slate-600">{{ $attempt->correct_answers }} dari {{ $attempt->total_questions }} jawaban
            benar</p><a href="{{ route('siswa.quizzes') }}"
            class="mt-6 inline-block rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Kembali ke daftar
            kuis</a>
    </div>
@endsection
