<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function photo()
    {
        $path = Auth::user()->photo;
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return response()->file(Storage::disk('public')->path($path));
    }

    public function edit()
    {
        $user = Auth::user()->load(['class', 'teachingClasses']);

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'regex:/^[0-9]{10,13}$/'],
        ]);

        if ($request->hasFile('photo')) {
            $request->validate(['photo' => ['image', 'max:2048']]);
            $data['photo'] = $request->file('photo')->store('profiles', 'public');
        }

        $user->update($data);
        ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Memperbarui profil',
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'max:15', 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Mengubah password',
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
