<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - EngLearn CBT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,500&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/englearn-theme.css') }}">
</head>
<body class="auth-page">
    <div class="auth-shell">
        <div class="auth-panel hidden lg:flex lg:w-1/2 p-12 flex-col justify-between">
            <div data-animate>
                <div class="flex items-center gap-3 mb-14">
                    <div class="brand-mark" style="width:42px;height:42px;border-radius:12px;background:var(--el-purple);display:grid;place-items:center;color:#fff;font-family:var(--el-font-display);font-weight:600;font-size:20px">E</div>
                    <span class="wordmark text-white">EngLearn</span>
                </div>

                <p class="hero-eyebrow" style="color:#c9b8d6;letter-spacing:.2em;font-size:10px;text-transform:uppercase;font-weight:600">English Learning Space</p>
                <h1 class="auth-quote text-white mt-4">
                    Belajar bahasa Inggris,<br><em>lebih terarah.</em>
                </h1>
                <p class="auth-sub text-lg mt-5">
                    Ruang kelas digital untuk Kelas XI — materi, tugas, dan kuis dalam satu tempat.
                </p>
            </div>

            <div class="space-y-4 mb-4" data-animate>
                <div class="auth-feature flex items-center gap-3">
                    <i class="far fa-circle-check" aria-hidden="true"></i>
                    <span>Materi interaktif empat keterampilan</span>
                </div>
                <div class="auth-feature flex items-center gap-3">
                    <i class="far fa-circle-check" aria-hidden="true"></i>
                    <span>Tugas dan kuis terintegrasi</span>
                </div>
                <div class="auth-feature flex items-center gap-3">
                    <i class="far fa-circle-check" aria-hidden="true"></i>
                    <span>Evaluasi belajar yang jelas</span>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-6">
            <div class="auth-card w-full max-w-md p-8 md:p-9" data-animate>
                <div class="flex items-center gap-3 mb-8 lg:hidden">
                    <div style="width:38px;height:38px;border-radius:11px;background:var(--el-purple);display:grid;place-items:center;color:#fff;font-family:var(--el-font-display);font-weight:600;font-size:18px">E</div>
                    <span style="font-family:var(--el-font-display);font-size:19px;font-weight:600;letter-spacing:-.02em">EngLearn</span>
                </div>

                <h2 class="text-2xl" style="font-family:var(--el-font-display);font-weight:600;letter-spacing:-.02em;color:var(--el-ink)">Masuk</h2>
                <p id="register-link" class="text-sm mt-1 mb-6" style="color:var(--el-muted)">
                    Belum punya akun? <a href="{{ route('register') }}" class="link">Daftar sebagai Siswa</a>
                </p>

                @if ($errors->any())
                    <div role="alert" class="alert alert-danger mb-4"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span>{{ $errors->first() }}</span></div>
                @endif
                @if (session('status'))
                    <div role="status" class="alert alert-success mb-4"><i class="fas fa-circle-check" aria-hidden="true"></i><span>{{ session('status') }}</span></div>
                @endif

                <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="role" id="role-input" value="{{ old('role', 'siswa') }}">

                    <div class="role-switch mb-6">
                        <button type="button" id="btn-siswa" onclick="setRole('siswa')" class="is-active">
                            Siswa
                        </button>
                        <button type="button" id="btn-guru" onclick="setRole('guru')">
                            Guru
                        </button>
                    </div>

                    <div>
                        <label for="login-email" class="block mb-1.5">Email</label>
                        <input id="login-email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="field w-full">
                    </div>

                    <div>
                        <label for="login-password" class="block mb-1.5">Password</label>
                        <input id="login-password" type="password" name="password" required placeholder="••••••••••••" class="field w-full">
                    </div>

                    <div class="text-right pt-1">
                        <a href="{{ route('password.request') }}" class="link text-xs">Lupa password?</a>
                    </div>

                    <div class="pt-2">
                        <button type="submit" id="btn-submit" class="btn btn-primary w-full" style="min-height:46px">
                            Login sebagai Siswa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('js/englearn-motion.js') }}"></script>
    <script>
        function setRole(role) {
            document.getElementById('role-input').value = role;
            const btnSiswa = document.getElementById('btn-siswa');
            const btnGuru = document.getElementById('btn-guru');
            const btnSubmit = document.getElementById('btn-submit');

            if (role === 'siswa') {
                document.getElementById('register-link').style.display = 'block';
                btnSiswa.classList.add('is-active');
                btnGuru.classList.remove('is-active');
                btnSubmit.innerText = 'Login sebagai Siswa';
                btnSubmit.classList.add('btn-primary');
                btnSubmit.style.background = '';
            } else {
                document.getElementById('register-link').style.display = 'none';
                btnGuru.classList.add('is-active');
                btnSiswa.classList.remove('is-active');
                btnSubmit.innerText = 'Login sebagai Guru';
                btnSubmit.classList.remove('btn-primary');
                btnSubmit.style.background = 'var(--el-ink)';
                btnSubmit.style.color = '#fff';
            }
        }

        setRole(document.getElementById('role-input').value);
    </script>
</body>
</html>
