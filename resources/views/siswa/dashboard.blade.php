@extends('layouts.app')

@section('title', 'Dashboard Siswa - EngLearn')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Siswa</h1>
        <p class="text-xs text-slate-500">Rabu, 30 September 2026</p>
    </div>
    <div class="flex items-center space-x-4">
        <button class="text-slate-400 hover:text-slate-600">
            <i class="far fa-bell text-lg"></i>
        </button>
        <div class="flex items-center space-x-3">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Avatar" class="w-9 h-9 rounded-full object-cover">
            <div>
                <p class="text-sm font-bold text-slate-800 leading-none">Raka Pratama</p>
                <p class="text-[11px] text-slate-500">Siswa</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-blue-600 rounded-2xl p-6 text-white mb-8 relative overflow-hidden flex justify-between items-center shadow-lg shadow-blue-500/10">
    <div class="z-10 max-w-xl">
        <span class="inline-block bg-white/20 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider mb-3">SEMESTER GANJIL</span>
        <h2 class="text-2xl font-bold mb-2">Selamat datang kembali, Raka! 👋</h2>
        <p class="text-blue-100 text-sm mb-6">Lanjutkan progres Bahasa Inggris XI dan raih target minggu ini.</p>

        <div class="space-y-1.5">
            <div class="flex justify-between text-xs font-semibold">
                <span>Progres kurikulum</span>
                <span>68%</span>
            </div>
            <div class="w-full bg-blue-700/50 rounded-full h-2">
                <div class="bg-white h-2 rounded-full" style="width: 68%"></div>
            </div>
        </div>
    </div>
    <div class="hidden md:block opacity-20 pr-6">
        <i class="fas fa-book-open text-8xl"></i>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-base">Pengumuman</h3>
            <a href="#" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm space-y-1">
            <span class="inline-block bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-md uppercase">PENTING</span>
            <h4 class="font-bold text-slate-800 text-sm pt-1">Try Out TOEIC dilaksanakan Jumat</h4>
            <p class="text-xs text-slate-500">Persiapkan headset dan pastikan koneksi internet stabil.</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm space-y-1">
            <h4 class="font-bold text-slate-800 text-sm">Materi baru telah terbit</h4>
            <p class="text-xs text-slate-500">Analytical Exposition • Reading & Writing</p>
        </div>
    </div>

    <div class="space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-base">Tugas Mendatang</h3>
            <a href="#" class="text-xs font-semibold text-blue-600 hover:underline">Lihat agenda</a>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm space-y-2">
            <span class="inline-block bg-amber-50 text-amber-600 text-[10px] font-bold px-2 py-0.5 rounded-md">Besok, 23:59</span>
            <h4 class="font-bold text-slate-800 text-sm">Essay: Social Media</h4>
            <p class="text-xs text-slate-400">Bahasa Inggris • 20 poin</p>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm space-y-2">
            <span class="inline-block bg-blue-50 text-blue-600 text-[10px] font-bold px-2 py-0.5 rounded-md">25 Sep, 10:00</span>
            <h4 class="font-bold text-slate-800 text-sm">Quiz Offer & Suggestion</h4>
            <p class="text-xs text-slate-400">Bahasa Inggris • 20 poin</p>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm space-y-2">
            <span class="inline-block bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-md">27 Sep, 18:00</span>
            <h4 class="font-bold text-slate-800 text-sm">Speaking Practice</h4>
            <p class="text-xs text-slate-400">Bahasa Inggris • 20 poin</p>
        </div>
    </div>
</div>
@endsection
