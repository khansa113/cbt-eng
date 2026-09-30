@extends('layouts.app')

@section('title', 'Dashboard Guru - EngLearn')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Guru</h1>
        <p class="text-xs text-slate-500">Ringkasan kelas Bahasa Inggris XI SMK</p>
    </div>
    <div class="flex items-center space-x-4">
        <button class="text-slate-400 hover:text-slate-600">
            <i class="far fa-bell text-lg"></i>
        </button>
        <div class="flex items-center space-x-3">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=100&auto=format&fit=crop&q=80" alt="Avatar" class="w-9 h-9 rounded-full object-cover">
            <div>
                <p class="text-sm font-bold text-slate-800 leading-none">Ria Aryalita</p>
                <p class="text-[11px] text-slate-500">Guru</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex justify-between items-start">
        <div>
            <div class="w-9 h-9 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-users text-sm"></i>
            </div>
            <p class="text-3xl font-bold text-slate-900">72</p>
            <p class="text-xs text-slate-400 mt-1">Total Siswa</p>
        </div>
        <span class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-md">2 kelas</span>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex justify-between items-start">
        <div>
            <div class="w-9 h-9 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-3">
                <i class="far fa-clipboard text-sm"></i>
            </div>
            <p class="text-3xl font-bold text-slate-900">18</p>
            <p class="text-xs text-slate-400 mt-1">Tugas Perlu Dinilai</p>
        </div>
        <span class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-md">+6 baru</span>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex justify-between items-start">
        <div>
            <div class="w-9 h-9 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-3">
                <i class="far fa-edit text-sm"></i>
            </div>
            <p class="text-3xl font-bold text-slate-900">4</p>
            <p class="text-xs text-slate-400 mt-1">Kuis Aktif</p>
        </div>
        <span class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-md">Berjalan</span>
    </div>
</div>

<div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm mb-6">
    <h3 class="font-bold text-slate-900 text-sm mb-4">Aksi Cepat</h3>
    <div class="flex flex-wrap gap-3">
        <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 flex items-center space-x-2 transition">
            <i class="fas fa-plus"></i>
            <span>Tambah Materi</span>
        </button>
        <button class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs px-4 py-2.5 rounded-xl flex items-center space-x-2 transition">
            <i class="far fa-edit"></i>
            <span>Buat Kuis</span>
        </button>
        <button class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs px-4 py-2.5 rounded-xl flex items-center space-x-2 transition">
            <i class="far fa-calendar-alt"></i>
            <span>Tambah Agenda</span>
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-slate-900 text-sm">Aktivitas Kelas</h3>
            <a href="#" class="text-xs font-semibold text-blue-600 hover:underline">Lihat laporan</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-2">Kelas</th>
                        <th class="py-2">Aktivitas</th>
                        <th class="py-2 text-right">Partisipasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr>
                        <td class="py-3 font-semibold text-slate-800">XI SMK 1</td>
                        <td class="py-3 text-slate-600">Kuis Offer & Suggestion</td>
                        <td class="py-3 text-right font-medium text-slate-700">32 / 36</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-semibold text-slate-800">XI SMK 2</td>
                        <td class="py-3 text-slate-600">Tugas Analytical Exposition</td>
                        <td class="py-3 text-right font-medium text-slate-700">28 / 36</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-semibold text-slate-800">XI SMK 1</td>
                        <td class="py-3 text-slate-600">Listening Practice</td>
                        <td class="py-3 text-right font-medium text-slate-700">30 / 36</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm space-y-4">
        <h3 class="font-bold text-slate-900 text-sm">Jadwal Hari Ini</h3>

        <div class="border-b border-slate-100 pb-3 space-y-1">
            <span class="inline-block bg-blue-50 text-blue-600 text-[10px] font-bold px-2 py-0.5 rounded-md">08:00 - 09:30</span>
            <h4 class="font-bold text-slate-800 text-xs pt-1">XI SMK 1 • Analytical Exposition</h4>
        </div>

        <div class="space-y-1">
            <span class="inline-block bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-md">10:15 - 11:45</span>
            <h4 class="font-bold text-slate-800 text-xs pt-1">XI SMK 2 • Speaking Practice</h4>
        </div>
    </div>
</div>
@endsection
