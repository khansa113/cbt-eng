<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = SchoolClass::where('teacher_id', auth()->id())->withCount('students')->latest()->get();

        return view('guru.classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.classes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:100'],
        ]);
        $data['teacher_id'] = auth()->id();
        $class = SchoolClass::create($data);
        ActivityLog::record('Membuat kelas: '.$class->name);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $class = SchoolClass::where('teacher_id', auth()->id())->findOrFail($id);

        return view('guru.classes.edit', compact('class'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $class = SchoolClass::where('teacher_id', auth()->id())->findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:100'],
        ]);
        $class->update($data);
        ActivityLog::record('Memperbarui kelas: '.$class->name);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $class = SchoolClass::where('teacher_id', auth()->id())->findOrFail($id);
        $class->delete();
        ActivityLog::record('Menghapus kelas: '.$class->name);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
