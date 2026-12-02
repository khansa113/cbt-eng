<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function studentIndex()
    {
        $teacherId = auth()->user()->class?->teacher_id;
        $agendas = Agenda::where('teacher_id', $teacherId)
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->get();

        return view('siswa.agendas.index', compact('agendas'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agendas = Agenda::where('teacher_id', auth()->id())->orderBy('date')->get();

        return view('guru.agendas.index', compact('agendas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.agendas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'type' => ['required', 'in:exam,assignment,activity'],
            'description' => ['nullable', 'string'],
        ]);
        $data['teacher_id'] = auth()->id();
        $agenda = Agenda::create($data);
        ActivityLog::record('Membuat agenda: '.$agenda->title);

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $agenda = Agenda::where('teacher_id', auth()->id())->findOrFail($id);

        return view('guru.agendas.edit', compact('agenda'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $agenda = Agenda::where('teacher_id', auth()->id())->findOrFail($id);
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $agenda = Agenda::where('teacher_id', auth()->id())->findOrFail($id);
        $agenda->delete();
        ActivityLog::record('Menghapus agenda: '.$agenda->title);

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil dihapus.');
    }
}
