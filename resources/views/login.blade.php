<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - EngLearn CBT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-0">

    <div class="flex w-full min-h-screen">
        <div class="hidden lg:flex lg:w-1/2 bg-[#1c293d] text-white p-12 flex-col justify-between">
            <div>
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-8 shadow-md">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4l7 3.82 7-3.82v-4L12 17l-7-3.82z"/>
                    </svg>
                </div>

                <h1 class="text-4xl font-bold leading-tight mb-4">
                    Belajar Bahasa Inggris,<br>lebih terarah.
                </h1>
                <p class="text-slate-400 text-lg">
                    Pembelajaran Bahasa Inggris Kelas XI
                </p>
            </div>

            <div class="space-y-4 mb-8">
                <div class="flex items-center space-x-3 text-slate-300">
                    <i class="far fa-check-circle text-blue-400 text-lg"></i>
                    <span>Materi interaktif 4 skills</span>
                </div>
                <div class="flex items-center space-x-3 text-slate-300">
                    <i class="far fa-check-circle text-blue-400 text-lg"></i>
                    <span>Tugas & kuis terintegrasi</span>
                </div>
                <div class="flex items-center space-x-3 text-slate-300">
                    <i class="far fa-check-circle text-blue-400 text-lg"></i>
                    <span>Evaluasi belajar real-time</span>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 bg-slate-50">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 w-full max-w-md">
                <h2 class="text-2xl font-bold text-center text-slate-900 mb-1">Masuk</h2>
                <p class="text-sm text-center text-slate-500 mb-6">
                    Belum punya akun? <a href="#" class="text-blue-600 font-medium hover:underline">Daftar</a>
                </p>

                <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="role" id="role-input" value="siswa">

                    <div class="bg-slate-100 p-1 rounded-xl flex mb-6">
                        <button type="button" id="btn-siswa" onclick="setRole('siswa')" class="w-1/2 py-2 text-sm font-semibold text-blue-600 bg-white rounded-lg shadow-sm text-center">
                            Siswa
                        </button>
                        <button type="button" id="btn-guru" onclick="setRole('guru')" class="w-1/2 py-2 text-sm font-medium text-slate-500 hover:text-slate-900 text-center">
                            Guru
                        </button>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" required placeholder="raka@smkwikrama.sch.id"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                        <input type="password" name="password" required placeholder="••••••••••••"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>

                    <div class="text-center pt-1">
                        <a href="#" class="text-xs font-semibold text-blue-600 hover:underline">Lupa password?</a>
                    </div>

                    <div class="space-y-2 pt-2">
                        <button type="submit" id="btn-submit"
                            class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md shadow-blue-500/20 transition">
                            Login sebagai Siswa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function setRole(role) {
            document.getElementById('role-input').value = role;
            const btnSiswa = document.getElementById('btn-siswa');
            const btnGuru = document.getElementById('btn-guru');
            const btnSubmit = document.getElementById('btn-submit');

            if (role === 'siswa') {
                btnSiswa.className = "w-1/2 py-2 text-sm font-semibold text-blue-600 bg-white rounded-lg shadow-sm text-center";
                btnGuru.className = "w-1/2 py-2 text-sm font-medium text-slate-500 hover:text-slate-900 text-center";
                btnSubmit.innerText = "Login sebagai Siswa";
                btnSubmit.className = "w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md shadow-blue-500/20 transition";
            } else {
                btnGuru.className = "w-1/2 py-2 text-sm font-semibold text-blue-600 bg-white rounded-lg shadow-sm text-center";
                btnSiswa.className = "w-1/2 py-2 text-sm font-medium text-slate-500 hover:text-slate-900 text-center";
                btnSubmit.innerText = "Login sebagai Guru";
                btnSubmit.className = "w-full py-3 bg-[#1c293d] hover:bg-slate-800 text-white font-semibold text-sm rounded-xl transition";
            }
        }
    </script>

</body>
</html>
