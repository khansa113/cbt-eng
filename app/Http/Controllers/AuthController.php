<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:student,teacher,guru,siswa'],
        ]);

        $role = in_array($credentials['role'], ['guru', 'teacher'], true) ? 'teacher' : 'student';
        $success = Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => $role,
        ], $request->boolean('remember'));

        if (! $success) {
            return back()
                ->withErrors(['email' => 'Email, password, atau peran tidak sesuai.'])
                ->withInput($request->only('email', 'role'));
        }

        $request->session()->regenerate();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Login ke aplikasi',
        ]);

        return redirect()->route($role === 'teacher' ? 'guru.dashboard' : 'siswa.dashboard');
    }

    public function registerForm()
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('auth.register', compact('classes'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'nis_nip' => ['required', 'string', 'max:30', 'unique:users,nis_nip'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'password' => ['required', 'string', 'min:8', 'max:15', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'nis_nip' => $data['nis_nip'],
            'password' => $data['password'],
            'role' => 'student',
            'class_id' => $data['class_id'] ?? null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Registrasi akun siswa',
        ]);

        return redirect()->route('siswa.dashboard');
    }

    public function forgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::sendResetLink($request->only('email'));

        return back()->with('status', 'Jika email terdaftar, tautan reset telah dikirim.');
    }

    public function resetPasswordForm(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'max:15', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Password berhasil diubah.')
            : back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.']);
    }

    public function logout(Request $request)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Logout dari aplikasi',
        ]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
