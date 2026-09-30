<aside class="w-64 bg-[#1c293d] text-slate-300 flex flex-col justify-between h-screen sticky top-0 p-4">
    <div>
        <div class="flex items-center space-x-3 px-3 py-4 mb-4">
            <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center font-bold text-lg shadow-md">
                E
            </div>
            <div>
                <h1 class="text-white font-bold text-base leading-tight">EngLearn</h1>
                <p class="text-xs text-slate-400">English LMS • XI SMK</p>
            </div>
        </div>

        <nav class="space-y-1.5">
            <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold text-white bg-blue-600 shadow-lg shadow-blue-600/30">
                <i class="fas fa-th-large text-white w-5"></i>
                <span>Dashboard</span>
            </a>

            <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <i class="far fa-file-alt text-slate-400 w-5"></i>
                <span>Kelola Materi</span>
            </a>

            <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <i class="far fa-times-circle text-slate-400 w-5"></i>
                <span>Buat Kuis Bazar</span>
            </a>

            <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <i class="far fa-calendar-alt text-slate-400 w-5"></i>
                <span>Kelola Agenda</span>
            </a>

            <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <i class="fas fa-chart-bar text-slate-400 w-5"></i>
                <span>Rekap Nilai</span>
            </a>

            <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <i class="far fa-user text-slate-400 w-5"></i>
                <span>Profil</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="pt-2">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium text-red-400 hover:bg-red-500/10 hover:text-red-300 transition">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <div class="bg-slate-800/60 border border-slate-700/50 rounded-2xl p-4 mt-auto">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tahun Ajaran</p>
        <p class="text-white font-bold text-sm mb-1">2026 / 2027</p>
        <p class="text-xs text-slate-400">SMK Wikrama Bogor</p>
    </div>
</aside>
