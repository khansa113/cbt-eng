<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\SpeakingRecording;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpeakingRecordingController extends Controller
{
    public function index()
    {
        $recordings = SpeakingRecording::where('student_id', Auth::id())->latest()->get();

        return view('siswa.speaking.index', compact('recordings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'audio' => ['required', 'file', 'mimetypes:audio/mpeg,audio/wav,audio/mp4,audio/webm', 'max:30720'],
            'duration' => ['required', 'integer', 'min:1', 'max:120'],
        ]);
        SpeakingRecording::create([
            'student_id' => Auth::id(),
            'audio_file' => $request->file('audio')->store('speaking'),
            'duration' => $data['duration'],
        ]);
        ActivityLog::record('Menyimpan rekaman latihan speaking');

        return back()->with('success', 'Rekaman speaking berhasil disimpan.');
    }
}
