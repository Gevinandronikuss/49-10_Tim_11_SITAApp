<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\RuangSidangController;
use App\Http\Controllers\TopikController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // MODUL A: Topik & Bidang Minat
    // Semua role bisa Lihat & Tambah; hanya Admin & Dosen yang bisa Edit & Hapus
    Route::get('topik', [TopikController::class, 'index'])->name('topik.index');
    Route::get('topik/create', [TopikController::class, 'create'])->name('topik.create');
    Route::post('topik', [TopikController::class, 'store'])->name('topik.store');
    Route::middleware('role:admin,dosen')->group(function () {
        Route::get('topik/{topik}/edit', [TopikController::class, 'edit'])->name('topik.edit');
        Route::put('topik/{topik}', [TopikController::class, 'update'])->name('topik.update');
        Route::delete('topik/{topik}', [TopikController::class, 'destroy'])->name('topik.destroy');
    });

    // MODUL B: Dosen Pembimbing
    // Semua role bisa Lihat; Admin & Dosen bisa Edit; hanya Admin yang bisa Tambah & Hapus
    Route::get('dosen', [DosenController::class, 'index'])->name('dosen.index');
    Route::middleware('role:admin,dosen')->group(function () {
        Route::get('dosen/{dosen}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
        Route::put('dosen/{dosen}', [DosenController::class, 'update'])->name('dosen.update');
    });
    Route::middleware('role:admin')->group(function () {
        Route::get('dosen/create', [DosenController::class, 'create'])->name('dosen.create');
        Route::post('dosen', [DosenController::class, 'store'])->name('dosen.store');
        Route::delete('dosen/{dosen}', [DosenController::class, 'destroy'])->name('dosen.destroy');
    });

    // MODUL C: Data Mahasiswa
    // Semua role bisa Lihat; hanya Admin yang bisa Tambah, Edit, & Hapus
    Route::get('mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::middleware('role:admin')->group(function () {
        Route::get('mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
        Route::post('mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
        Route::get('mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
        Route::put('mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
        Route::delete('mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
    });

    // MODUL D: Ruang & Fasilitas Sidang
    // Semua role bisa Lihat; Admin & Dosen bisa Tambah, Edit, & Hapus
    Route::get('/ruang-list', [RuangSidangController::class, 'index'])->name('ruang.index');
    Route::middleware('role:admin,dosen')->group(function () {
        Route::resource('/ruang', RuangSidangController::class)->names('ruang-sidang');
    });
});
Route::get('/api/topik', function () {
    return \App\Models\Topik::all();
});