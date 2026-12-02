<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - EngLearn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,500&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/englearn-theme.css') }}">
</head>
<body class="auth-page min-h-screen flex items-center justify-center p-6">
    <div class="auth-card w-full max-w-md p-8">
        <div class="flex items-center gap-3 mb-7">
            <div style="width:38px;height:38px;border-radius:11px;background:var(--el-purple);display:grid;place-items:center;color:#fff;font-family:var(--el-font-display);font-weight:600;font-size:18px">E</div>
            <span style="font-family:var(--el-font-display);font-size:19px;font-weight:600;letter-spacing:-.02em">EngLearn</span>
        </div>

        <h1 class="text-2xl mb-1" style="font-family:var(--el-font-display);font-weight:600;letter-spacing:-.02em;color:var(--el-ink)">Daftar Siswa</h1>
        <p class="text-sm mb-6" style="color:var(--el-muted)">Buat akun siswa EngLearn.</p>

        @if ($errors->any())
            <div class="alert alert-danger mb-4"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span>{{ $errors->first() }}</span></div>
        @endif

        <form method="POST" action="{{ route('register.process') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-1.5">Nama</label>
                <input name="name" value="{{ old('name') }}" required class="field w-full">
            </div>
            <div>
                <label class="block mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="field w-full">
            </div>
            <div>
                <label class="block mb-1.5">NIS</label>
                <input name="nis_nip" value="{{ old('nis_nip') }}" required class="field w-full">
            </div>
            <div>
                <label class="block mb-1.5">Kelas</label>
                <select name="class_id" class="field w-full">
                    <option value="">Pilih kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block mb-1.5">Password</label>
                <input type="password" name="password" required minlength="8" maxlength="15" class="field w-full">
            </div>
            <div>
                <label class="block mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required minlength="8" maxlength="15" class="field w-full">
            </div>
            <button class="btn btn-primary w-full" style="min-height:46px">Daftar</button>
        </form>
        <p class="mt-5 text-center text-sm" style="color:var(--el-muted)">Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk</a></p>
    </div>
</body>
</html>
