<aside id="primary-sidebar" class="app-sidebar flex flex-col justify-between">
    <div>
        <div class="sidebar-brand flex items-center gap-3 px-2 pb-2 mb-2">
            <div class="brand-mark" aria-hidden="true"><i class="fas fa-graduation-cap"></i></div>
            <div class="min-w-0">
                <h1 class="text-white text-[17px] leading-tight">EngLearn</h1>
                <p class="brand-sub text-[11px] leading-tight">Platform belajar bahasa Inggris</p>
            </div>
        </div>

        <p class="nav-group-label">Ruang Belajar</p>

        <nav>
            <a href="{{ auth()->user()->role === 'teacher' ? route('guru.dashboard') : route('siswa.dashboard') }}" class="flex items-center gap-3 text-sm">
                <i class="fas fa-th-large w-5" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>

            @if (auth()->user()->role === 'teacher')
            <a href="{{ route('materials.index') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-file-alt w-5" aria-hidden="true"></i>
                <span>Kelola Materi</span>
            </a>

            <a href="{{ route('quizzes.index') }}" class="flex items-center gap-3 text-sm">
                <i class="fas fa-circle-question w-5" aria-hidden="true"></i>
                <span>Kelola Kuis</span>
            </a>

            <a href="{{ route('agendas.index') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-calendar-alt w-5" aria-hidden="true"></i>
                <span>Kelola Agenda</span>
            </a>

            <a href="{{ route('classes.index') }}" class="flex items-center gap-3 text-sm">
                <i class="fas fa-school w-5" aria-hidden="true"></i>
                <span>Kelola Kelas</span>
            </a>
            <a href="{{ route('schedules.index') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-clock w-5" aria-hidden="true"></i>
                <span>Kelola Jadwal</span>
            </a>

            <a href="{{ route('assignments.index') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-clipboard w-5" aria-hidden="true"></i>
                <span>Kelola Tugas</span>
            </a>

            <a href="{{ route('announcements.index') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-bell w-5" aria-hidden="true"></i>
                <span>Pengumuman</span>
            </a>

            <a href="{{ route('grades.index') }}" class="flex items-center gap-3 text-sm">
                <i class="fas fa-chart-bar w-5" aria-hidden="true"></i>
                <span>Rekap Nilai</span>
            </a>
            @else
            <a href="{{ route('siswa.materials') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-file-alt w-5" aria-hidden="true"></i>
                <span>Materi Interaktif</span>
            </a>
            <a href="{{ route('siswa.assignments') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-clipboard w-5" aria-hidden="true"></i>
                <span>Tugas Digital</span>
            </a>
            <a href="{{ route('siswa.quizzes') }}" class="flex items-center gap-3 text-sm">
                <i class="fas fa-circle-question w-5" aria-hidden="true"></i>
                <span>Kuis Interaktif</span>
            </a>
            <a href="{{ route('siswa.announcements') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-bell w-5" aria-hidden="true"></i>
                <span>Pengumuman</span>
            </a>
            <a href="{{ route('siswa.agendas') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-calendar-alt w-5" aria-hidden="true"></i>
                <span>Agenda</span>
            </a>
            <a href="{{ route('siswa.schedules') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-clock w-5" aria-hidden="true"></i>
                <span>Jadwal Kelas</span>
            </a>
            <a href="{{ route('siswa.progress') }}" class="flex items-center gap-3 text-sm">
                <i class="fas fa-chart-line w-5" aria-hidden="true"></i>
                <span>Progres Belajar</span>
            </a>
            @endif

            <p class="nav-group-label">Akun</p>

            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 text-sm">
                <i class="far fa-user w-5" aria-hidden="true"></i>
                <span>Profil</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="pt-1">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 text-sm" style="color:#e08b93 !important">
                    <i class="fas fa-arrow-right-from-bracket w-5" aria-hidden="true"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <div class="account-panel mt-6">
        <p class="acct-label mb-1">Akun aktif</p>
        <p class="text-sm font-semibold">{{ auth()->user()->role === 'teacher' ? 'Guru' : 'Siswa' }}</p>
        @if (auth()->user()->role === 'student')
            <p class="mt-1 text-xs" style="color:#9c90a4">{{ auth()->user()->class?->name ?? 'Belum ditempatkan di kelas' }}</p>
        @endif
    </div>
</aside>
