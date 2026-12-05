<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ClassSchedule;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ClassScheduleController extends Controller
{
    public function studentIndex()
    {
        $schedules = ClassSchedule::where('class_id', Auth::user()->class_id)
            ->with('class')
            ->whereDate('starts_at', '>=', today())
            ->orderBy('starts_at')
            ->get();

        return view('siswa.schedules.index', compact('schedules'));
    }

    // Menampilkan semua data.
    public function index()
    {
        $schedules = ClassSchedule::whereHas('class', function ($query) {
                $query->where('teacher_id', Auth::id());
            })
            ->with('class')
            ->orderBy('starts_at')
            ->get();

        return view('guru.schedules.index', compact('schedules'));
    }

    // Menampilkan formulir untuk menambah data.
    public function create()
    {
        $classes = SchoolClass::where('teacher_id', Auth::id())->orderBy('name')->get();

        return view('guru.schedules.create', compact('classes'));
    }

    // Menyimpan data baru.
    public function store(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', Auth::id())],
            'title' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);
        $schedule = ClassSchedule::create($data);
        ActivityLog::record('Membuat jadwal: '.$schedule->title);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    // Menampilkan detail data.
    public function show(string $id)
    {
        $schedule = ClassSchedule::whereHas('class', function ($query) {
                $query->where('teacher_id', Auth::id());
            })
            ->with('class')
            ->findOrFail($id);

        return view('guru.schedules.show', compact('schedule'));
    }

    // Menampilkan formulir untuk mengubah data.
    public function edit(string $id)
    {
        $schedule = ClassSchedule::whereHas('class', function ($query) {
                $query->where('teacher_id', Auth::id());
            })->findOrFail($id);
        $classes = SchoolClass::where('teacher_id', Auth::id())->orderBy('name')->get();

        return view('guru.schedules.edit', compact('schedule', 'classes'));
    }

    // Memperbarui data.
    public function update(Request $request, string $id)
    {
        $schedule = ClassSchedule::whereHas('class', function ($query) {
                $query->where('teacher_id', Auth::id());
            })->findOrFail($id);
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', Auth::id())],
            'title' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);
        $schedule->update($data);
        ActivityLog::record('Memperbarui jadwal: '.$schedule->title);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    // Menghapus data.
    public function destroy(string $id)
    {
        $schedule = ClassSchedule::whereHas('class', function ($query) {
                $query->where('teacher_id', Auth::id());
            })->findOrFail($id);
        $schedule->delete();
        ActivityLog::record('Menghapus jadwal: '.$schedule->title);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
