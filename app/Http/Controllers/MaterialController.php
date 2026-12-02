<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Material;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function studentIndex()
    {
        $materials = Material::where('class_id', auth()->user()->class_id)
            ->where('status', 'published')
            ->latest()
            ->get();

        return view('siswa.materials', compact('materials'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materials = Material::where('teacher_id', auth()->id())
            ->with('class')
            ->latest()
            ->get();

        return view('guru.materials.index', compact('materials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = SchoolClass::where('teacher_id', auth()->id())->get();

        return view('guru.materials.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', auth()->id())],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:draft,published'],
            'pdf_file' => [$request->status === 'published' ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:20480'],
            'audio_file' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/wav,audio/x-wav', 'max:30720'],
            'transcript' => ['nullable', 'string'],
        ]);

        $data['teacher_id'] = auth()->id();
        $data['pdf_file'] = $request->hasFile('pdf_file')
            ? $request->file('pdf_file')->store('materials/pdfs')
            : null;
        $data['audio_file'] = $request->hasFile('audio_file')
            ? $request->file('audio_file')->store('materials/audio')
            : null;

        $material = Material::create($data);
        ActivityLog::record('Membuat materi: '.$material->title);

        return redirect()->route('materials.index')->with('success', 'Materi berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $material = Material::where('teacher_id', auth()->id())->with('class')->findOrFail($id);

        return view('guru.materials.show', compact('material'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $material = Material::where('teacher_id', auth()->id())->findOrFail($id);
        $classes = SchoolClass::where('teacher_id', auth()->id())->get();

        return view('guru.materials.edit', compact('material', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $material = Material::where('teacher_id', auth()->id())->findOrFail($id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'class_id' => ['required', Rule::exists('classes', 'id')->where('teacher_id', auth()->id())],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:draft,published'],
            'pdf_file' => [$request->status === 'published' && ! $material->pdf_file ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:20480'],
            'audio_file' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/wav,audio/x-wav', 'max:30720'],
            'transcript' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('pdf_file')) {
            if ($material->pdf_file) {
                Storage::disk('local')->delete($material->pdf_file);
            }
            $data['pdf_file'] = $request->file('pdf_file')->store('materials/pdfs');
        }
        if ($request->hasFile('audio_file')) {
            if ($material->audio_file) {
                Storage::disk('local')->delete($material->audio_file);
            }
            $data['audio_file'] = $request->file('audio_file')->store('materials/audio');
        }

        $material->update($data);
        ActivityLog::record('Memperbarui materi: '.$material->title);

        return redirect()->route('materials.index')->with('success', 'Materi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $material = Material::where('teacher_id', auth()->id())->findOrFail($id);
        if ($material->pdf_file) {
            Storage::disk('local')->delete($material->pdf_file);
        }
        if ($material->audio_file) {
            Storage::disk('local')->delete($material->audio_file);
        }
        $material->delete();
        ActivityLog::record('Menghapus materi: '.$material->title);

        return redirect()->route('materials.index')->with('success', 'Materi berhasil dihapus.');
    }
}
