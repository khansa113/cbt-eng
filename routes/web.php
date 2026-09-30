<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    if ($request->role === 'guru') {
        return redirect()->route('guru.dashboard');
    }

    return redirect()->route('siswa.dashboard');
})->name('login.process');

Route::get('/siswa/dashboard', function () {
    return view('siswa.dashboard');
})->name('siswa.dashboard');

Route::get('/guru/dashboard', function () {
    return view('guru.dashboard');
})->name('guru.dashboard');

Route::post('/logout', function () {
    return redirect()->route('login');
})->name('logout');
