<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ClassSchedule;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassScheduleController extends Controller
{
    public function studentIndex()
    {
        $schedules = ClassSchedule::where('class_id', auth()->user()->class_id)
            ->with('class')
            ->whereDate('starts_at', '>=', today())
            ->orderBy('starts_at')
            ->get();

        return view('siswa.schedules.index', compact('schedules'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = ClassSchedule::whereHas('class', fn ($query) => $query->where('teacher_id', auth()->id()))
            ->with('class')
            ->orderBy('starts_at')
            ->get();

        return view('guru.schedules.index', compact('schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = SchoolClass::where('teacher_id', auth()->id())->orderBy('name')->get();

        return view('guru.schedules.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', auth()->id())],
            'title' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);
        $schedule = ClassSchedule::create($data);
        ActivityLog::record('Membuat jadwal: '.$schedule->title);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $schedule = ClassSchedule::whereHas('class', fn ($query) => $query->where('teacher_id', auth()->id()))
            ->with('class')
            ->findOrFail($id);

        return view('guru.schedules.show', compact('schedule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $schedule = ClassSchedule::whereHas('class', fn ($query) => $query->where('teacher_id', auth()->id()))->findOrFail($id);
        $classes = SchoolClass::where('teacher_id', auth()->id())->orderBy('name')->get();

        return view('guru.schedules.edit', compact('schedule', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $schedule = ClassSchedule::whereHas('class', fn ($query) => $query->where('teacher_id', auth()->id()))->findOrFail($id);
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', auth()->id())],
            'title' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);
        $schedule->update($data);
        ActivityLog::record('Memperbarui jadwal: '.$schedule->title);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schedule = ClassSchedule::whereHas('class', fn ($query) => $query->where('teacher_id', auth()->id()))->findOrFail($id);
        $schedule->delete();
        ActivityLog::record('Menghapus jadwal: '.$schedule->title);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
