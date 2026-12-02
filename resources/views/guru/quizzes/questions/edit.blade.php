@extends('layouts.app')
@section('title', 'Edit Pertanyaan')
@section('content')
<div class="mx-auto max-w-2xl"><h1 class="mb-2 text-2xl font-bold">Edit Pertanyaan</h1><p class="mb-6 text-sm text-slate-500">{{ $question->quiz->title }}</p>
<form method="POST" action="{{ route('questions.update', $question) }}" enctype="multipart/form-data" class="space-y-4 rounded-2xl border bg-white p-6">@csrf @method('PATCH')
<div><label class="mb-1 block text-xs font-semibold">Pertanyaan</label><textarea name="question_text" required class="w-full rounded-xl border px-4 py-2.5 text-sm">{{ $question->question_text }}</textarea></div>
@if($question->media_file)<a href="{{ route('questions.media', $question) }}" target="_blank" class="text-sm font-semibold text-blue-600">Lihat media saat ini</a>@endif
<div><label class="mb-1 block text-xs font-semibold">Ganti Media (opsional)</label><input type="file" name="media_file" accept=".jpg,.jpeg,.png,.mp3,.wav" class="text-sm"></div>
@foreach(['a'=>'A','b'=>'B','c'=>'C','d'=>'D'] as $key=>$letter)<div><label class="mb-1 block text-xs font-semibold">Pilihan {{ $letter }}</label><input name="option_{{ $key }}" value="{{ $question->{'option_'.$key} }}" required class="w-full rounded-xl border px-4 py-2.5 text-sm"></div>@endforeach
<div class="grid gap-3 md:grid-cols-2"><div><label class="mb-1 block text-xs font-semibold">Kunci Jawaban</label><select name="answer_key" required class="w-full rounded-xl border px-3 py-2.5 text-sm">@foreach(['A','B','C','D'] as $answer)<option value="{{ $answer }}" @selected($question->answer_key === $answer)>{{ $answer }}</option>@endforeach</select></div><div><label class="mb-1 block text-xs font-semibold">Bobot</label><input type="number" name="weight" value="{{ $question->weight }}" min="1" max="100" required class="w-full rounded-xl border px-3 py-2.5 text-sm"></div></div>
<button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Simpan Pertanyaan</button> <a href="{{ route('quizzes.edit', $question->quiz) }}" class="ml-3 text-sm font-semibold text-slate-600">Kembali</a>
</form></div>
@endsection
