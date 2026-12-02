@extends('layouts.app')
@section('title', 'Mengerjakan ' . $quizModel->title)
@section('content')
    <form id="quiz-form" method="POST" action="{{ route('quiz-attempts.store', [$quizModel, $attemptModel]) }}"
        class="mx-auto max-w-3xl">
        @csrf
        <div class="mb-4 card-soft p-4" data-animate>
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h1 class="font-semibold" style="color:var(--el-ink)">{{ $quizModel->title }}</h1>
                    <p class="mt-1 text-xs" style="color:var(--el-faint)">{{ $quizModel->skill }} • {{ $quizModel->difficulty }}</p>
                </div>
                <span id="timer" class="rounded-lg px-3 py-2 text-sm font-bold" style="background:var(--el-danger-tint);color:var(--el-danger)"></span>
            </div>
            @if ($quizModel->description)
                <p class="mt-3 rounded-xl px-3 py-2 text-xs" style="background:var(--el-warning-tint);color:var(--el-warning)">{{ $quizModel->description }}</p>
            @endif
        </div>
        @foreach ($quizModel->questions as $index => $question)
            <section class="mb-4 card-soft p-5" data-animate>
                <p class="font-semibold" style="color:var(--el-ink)">{{ $index + 1 }}. {{ $question->question_text }}</p>
                @if ($question->media_file)
                    <div class="mt-3">
                        @if (str_ends_with(strtolower($question->media_file), '.mp3') ||
                                str_ends_with(strtolower($question->media_file), '.wav'))
                            <audio controls src="{{ route('questions.media', $question) }}"></audio>
                        @else
                            <img src="{{ route('questions.media', $question) }}" class="max-h-64 rounded-xl">
                        @endif
                    </div>
                @endif
                <div class="mt-4 grid gap-2">
                    @foreach (['A', 'B', 'C', 'D'] as $letter)
                        <label class="option-row rounded-xl border px-4 py-3 text-sm" style="border-color:var(--el-line)">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $letter }}" class="mr-2">
                            {{ $letter }}. {{ $question->{'option_' . strtolower($letter)} }}
                        </label>
                    @endforeach
                </div>
            </section>
        @endforeach
        <button class="btn btn-primary w-full py-3">Kumpulkan Jawaban</button>
    </form>
    @push('scripts')
        <script>
            let seconds = {{ $remainingSeconds }};
            const timer = document.getElementById('timer');
            const form = document.getElementById('quiz-form');

            function updateTimer() {
                const minutes = Math.floor(seconds / 60);
                const remaining = seconds % 60;
                timer.textContent = String(minutes).padStart(2, '0') + ':' + String(remaining).padStart(2, '0');
                if (seconds <= 0) {
                    form.submit();
                    return;
                }
                seconds--;
                window.setTimeout(updateTimer, 1000);
            }
            updateTimer();
        </script>
    @endpush
@endsection
