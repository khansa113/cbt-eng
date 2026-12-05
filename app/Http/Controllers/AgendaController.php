<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    public function studentIndex()
    {
        $userClass = Auth::user()->class;
        $teacherId = $userClass ? $userClass->teacher_id : null;
        $agendas = Agenda::where('teacher_id', $teacherId)
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->get();

        return view('siswa.agendas.index', compact('agendas'));
    }

    // Menampilkan semua data.
    public function index()
    {
        $agendas = Agenda::where('teacher_id', Auth::id())->orderBy('date')->get();

        return view('guru.agendas.index', compact('agendas'));
    }

    // Menampilkan formulir untuk menambah data.
    public function create()
    {
        return view('guru.agendas.create');
    }

    // Menyimpan data baru.
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'type' => ['required', 'in:exam,assignment,activity'],
            'description' => ['nullable', 'string'],
        ]);
        $data['teacher_id'] = Auth::id();
        $agenda = Agenda::create($data);
        ActivityLog::record('Membuat agenda: '.$agenda->title);

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    // Menampilkan formulir untuk mengubah data.
    public function edit(string $id)
    {
        $agenda = Agenda::where('teacher_id', Auth::id())->findOrFail($id);

        return view('guru.agendas.edit', compact('agenda'));
    }

    // Memperbarui data.
    public function update(Request $request, string $id)
    {
        $agenda = Agenda::where('teacher_id', Auth::id())->findOrFail($id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'type' => ['required', 'in:exam,assignment,activity'],
            'description' => ['nullable', 'string'],
        ]);
        $agenda->update($data);
        ActivityLog::record('Memperbarui agenda: '.$agenda->title);

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    // Menghapus data.
    public function destroy(string $id)
    {
        $agenda = Agenda::where('teacher_id', Auth::id())->findOrFail($id);
        $agenda->delete();
        ActivityLog::record('Menghapus agenda: '.$agenda->title);

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil dihapus.');
    }
}
