<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'EngLearn CBT') }} — Platform Belajar Bahasa Inggris</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,500&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/englearn-theme.css') }}">
</head>
<body class="landing">
    <div class="landing-wrap">
        <header class="landing-nav">
            <a href="{{ url('/') }}" class="landing-logo" aria-label="EngLearn beranda">
                <span class="mark" aria-hidden="true">E</span>
                <span class="name">EngLearn</span>
            </a>
            <nav class="nav-actions">
                @auth
                    <a href="{{ auth()->user()->role === 'teacher' ? route('guru.dashboard') : route('siswa.dashboard') }}" class="btn btn-secondary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                    @endif
                @endauth
            </nav>
        </header>

        <section class="hero">
            <div class="hero-copy">
                <p class="kicker" data-animate>English Learning Space</p>
                <h1 class="hero-title" data-animate>
                    Bahasa Inggris yang <em>terarah</em>, bukan sekadar hafalan.
                </h1>
                <p class="hero-lede" data-animate>
                    Satu ruang kelas digital untuk membaca materi, mengumpulkan tugas,
                    dan mengerjakan kuis — dengan progres yang bisa dilihat kapan saja.
                </p>
                <div class="hero-cta" data-animate>
                    @auth
                        <a href="{{ auth()->user()->role === 'teacher' ? route('guru.dashboard') : route('siswa.dashboard') }}" class="btn btn-primary">Buka dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Mulai belajar</a>
                        <a href="{{ route('register') }}" class="btn btn-secondary">Daftar sebagai siswa</a>
                    @endauth
                </div>
                <div class="hero-meta" data-animate>
                    <div class="stat"><div class="n" data-count="4">4</div><div class="l">Keterampilan</div></div>
                    <div class="stat"><div class="n" data-count="3">3</div><div class="l">Tingkat kesulitan</div></div>
                    <div class="stat"><div class="n">CBT</div><div class="l">Ujian berbasis komputer</div></div>
                </div>
            </div>

            <div class="hero-art" data-animate aria-hidden="true">
                <span class="art-label">Reading · Writing · Speaking</span>
                <div class="art-bars"><span></span><span></span><span></span></div>
                <p class="art-quote">Practice makes <em>fluent</em>.</p>
            </div>
        </section>

        <section class="skills">
            <div class="skills-head">
                <h2 class="skills-title" data-animate>Empat keterampilan,<br>satu alur belajar.</h2>
                <p class="skills-sub" data-animate>Materi dan latihan disusun mengikuti cara bahasa benar-benar dipakai.</p>
            </div>

            <div class="skill-row" data-animate>
                <span class="idx">01</span>
                <div>
                    <div class="name">Listening</div>
                    <div class="desc">Menyimak percakapan dan audio pendek, lalu menjawab pertanyaan pemahaman.</div>
                </div>
                <span class="tag">Audio</span>
            </div>
            <div class="skill-row" data-animate>
                <span class="idx">02</span>
                <div>
                    <div class="name">Writing</div>
                    <div class="desc">Menulis draf singkat dengan umpan balik, dari paragraf hingga esai pendek.</div>
                </div>
                <span class="tag">Teks</span>
            </div>
            <div class="skill-row" data-animate>
                <span class="idx">03</span>
                <div>
                    <div class="name">Speaking</div>
                    <div class="desc">Merekam latihan lisan dan meninjau kemajuan pengucapan dari waktu ke waktu.</div>
                </div>
                <span class="tag">Rekaman</span>
            </div>
            <div class="skill-row" data-animate>
                <span class="idx">04</span>
                <div>
                    <div class="name">Reading &amp; Kuis</div>
                    <div class="desc">Kuis pilihan ganda dengan timer, tingkat Easy, Medium, dan Hard.</div>
                </div>
                <span class="tag">CBT</span>
            </div>
        </section>

        <section class="steps">
            <h2 class="skills-title" data-animate>Tiga langkah untuk mulai.</h2>
            <div class="steps-grid">
                <div class="step" data-animate>
                    <span class="n">Langkah satu</span>
                    <h3>Masuk ke kelas</h3>
                    <p>Gunakan akun sekolah. Siswa otomatis masuk ke kelas yang ditetapkan guru.</p>
                </div>
                <div class="step" data-animate>
                    <span class="n">Langkah dua</span>
                    <h3>Kerjakan materi &amp; tugas</h3>
                    <p>Baca materi, unggah tugas, dan pantau tenggat dari dashboard yang sama.</p>
                </div>
                <div class="step" data-animate>
                    <span class="n">Langkah tiga</span>
                    <h3>Lihat progres</h3>
                    <p>Nilai kuis dan rekap tugas tersusun rapi, mudah dibaca dan dipindai.</p>
                </div>
            </div>
        </section>

        <footer class="landing-footer">
            <span class="wordmark">EngLearn CBT</span>
            <span>&copy; {{ date('Y') }} English Learning Space · Kelas XI</span>
        </footer>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('js/englearn-motion.js') }}"></script>
</body>
</html>
