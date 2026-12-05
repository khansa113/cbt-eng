@extends('layouts.app')
@section('title','Latihan Speaking')
@section('content')
<h1 class="mb-6 text-2xl font-bold">Latihan Speaking</h1>
<div class="grid gap-6 lg:grid-cols-2">
    <form id="speaking-form" method="POST" action="{{ route('speaking.store') }}" enctype="multipart/form-data" class="space-y-4 rounded-2xl border bg-white p-6">
        @csrf
        <div class="space-x-2">
            <button type="button" id="record-start" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Mulai Rekam</button>
            <button type="button" id="record-stop" disabled class="rounded-xl bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-500">Berhenti</button>
        </div>
        <p id="record-status" class="text-sm text-slate-500">Atau unggah rekaman maksimal 2 menit.</p>
        <audio id="record-preview" controls class="hidden w-full"></audio>
        <div><label class="mb-1 block text-xs font-semibold">File Audio</label><input id="audio-file" type="file" name="audio" accept=".mp3,.wav,.webm,.m4a" required></div>
        <input id="audio-duration" type="hidden" name="duration" value="1">
        <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Simpan Rekaman</button>
    </form>
    <div><h2 class="mb-4 font-bold">Rekaman Saya</h2>@forelse($recordings as $recording)<div class="mb-3 rounded-2xl border bg-white p-4"><audio controls src="{{ route('speaking.file',$recording) }}" class="w-full"></audio><p class="mt-2 text-xs text-slate-500">{{ $recording->duration }} detik</p></div>@empty<p class="text-sm text-slate-500">Belum ada rekaman.</p>@endforelse</div>
</div>
@push('scripts')
<script>
    const startButton = document.getElementById('record-start');
    const stopButton = document.getElementById('record-stop');
    const audioInput = document.getElementById('audio-file');
    const preview = document.getElementById('record-preview');
    const status = document.getElementById('record-status');
    let recorder;
    let chunks = [];
    let startedAt;
    let stopTimer;

    startButton.addEventListener('click', async function () {
        try {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || !window.MediaRecorder) {
                throw new Error('Browser ini belum mendukung perekaman audio. Silakan unggah file audio.');
            }
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            recorder = new MediaRecorder(stream);
        chunks = [];
        recorder.addEventListener('dataavailable', event => chunks.push(event.data));
        recorder.addEventListener('error', event => {
            status.textContent = event.error?.message || 'Terjadi kesalahan saat merekam audio.';
            startButton.disabled = false;
            stopButton.disabled = true;
            stream.getTracks().forEach(track => track.stop());
        });
        recorder.addEventListener('stop', () => {
            const blob = new Blob(chunks, { type: recorder.mimeType });
            const file = new File([blob], 'speaking.webm', { type: recorder.mimeType });
            const transfer = new DataTransfer();
            transfer.items.add(file);
            audioInput.files = transfer.files;
            preview.src = URL.createObjectURL(blob);
            preview.classList.remove('hidden');
            document.getElementById('audio-duration').value = Math.max(1, Math.min(120, Math.ceil((Date.now() - startedAt) / 1000)));
            status.textContent = 'Rekaman siap disimpan.';
            startButton.disabled = false;
            stopButton.disabled = true;
            stream.getTracks().forEach(track => track.stop());
        });
        recorder.start();
        startedAt = Date.now();
        startButton.disabled = true;
        stopButton.disabled = false;
        status.textContent = 'Sedang merekam… maksimum 2 menit.';
            stopTimer = window.setTimeout(() => {
                if (recorder && recorder.state === 'recording') recorder.stop();
            }, 120000);
        } catch (error) {
            status.textContent = error.message || 'Mikrofon tidak dapat diakses. Periksa izin browser atau unggah file audio.';
            startButton.disabled = false;
            stopButton.disabled = true;
        }
    });

    stopButton.addEventListener('click', function () {
        window.clearTimeout(stopTimer);
        if (recorder && recorder.state === 'recording') {
            recorder.stop();
        }
    });

</script>
@endpush
@endsection
