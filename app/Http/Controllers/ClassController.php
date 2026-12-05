<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    // Menampilkan semua data.
    public function index()
    {
        $classes = SchoolClass::where('teacher_id', Auth::id())->withCount('students')->latest()->get();

        return view('guru.classes.index', compact('classes'));
    }

    // Menampilkan formulir untuk menambah data.
    public function create()
    {
        return view('guru.classes.create');
    }

    // Menyimpan data baru.
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:100'],
        ]);
        $data['teacher_id'] = Auth::id();
        $class = SchoolClass::create($data);
        ActivityLog::record('Membuat kelas: '.$class->name);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    // Menampilkan formulir untuk mengubah data.
    public function edit(string $id)
    {
        $class = SchoolClass::where('teacher_id', Auth::id())->findOrFail($id);

        return view('guru.classes.edit', compact('class'));
    }

    // Memperbarui data.
    public function update(Request $request, string $id)
    {
        $class = SchoolClass::where('teacher_id', Auth::id())->findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:100'],
        ]);
        $class->update($data);
        ActivityLog::record('Memperbarui kelas: '.$class->name);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    // Menghapus data.
    public function destroy(string $id)
    {
        $class = SchoolClass::where('teacher_id', Auth::id())->findOrFail($id);
        $class->delete();
        ActivityLog::record('Menghapus kelas: '.$class->name);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
