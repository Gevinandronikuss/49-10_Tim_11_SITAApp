@extends('layouts.app')

@section('title', 'Dashboard — SITA Team 11')
@section('page-title', 'Dashboard Utama')
@section('page-subtitle', 'Ringkasan Modul Sistem Informasi Tugas Akhir & Skripsi')

@section('content')
@php
    $role = Auth::user()->role;
    $countTopik = \App\Models\Topik::count();
    $countDosen = \App\Models\Dosen::count();
    $countMahasiswa = \App\Models\Mahasiswa::count();
    $countRuang = \App\Models\RuangSidang::count();
@endphp

<div class="card card-formal p-4 mb-4 border-start border-4" style="border-left-color: #4C1D95 !important;">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h5>
            <p class="text-muted mb-0 small">
                @if($role === 'admin')
                    Anda masuk sebagai <strong>Administrator</strong> (Akses Penuh CRUD untuk seluruh Modul A, B, C, dan D).
                @elseif($role === 'dosen')
                    Anda masuk sebagai <strong>Dosen</strong> (Kelola Topik & Ruang Sidang, edit data Dosen, dan lihat data Mahasiswa).
                @else
                    Anda masuk sebagai <strong>Mahasiswa</strong> (Ajukan Topik Riset baru, serta lihat data Dosen Pembimbing, Mahasiswa, dan Ruang Sidang).
                @endif
            </p>
        </div>
        <span class="badge px-3 py-2 text-uppercase" style="background-color: #EDE9FE; color: #4C1D95;">
            Hak Akses: {{ $role }}
        </span>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-3">
        <div class="card card-formal p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-3 d-inline-flex p-3" style="background-color: #EDE9FE; color: #4C1D95;">
                    <i class="bi bi-journal-bookmark-fill fs-4"></i>
                </div>
                <span class="fs-4 fw-bold" style="color: #4C1D95;">{{ $countTopik }}</span>
            </div>
            <h6 class="fw-bold">Modul A: Topik & Minat</h6>
            <p class="text-muted small mb-2">Taksonomi topik riset, rumpun ilmu, dan kata kunci penelitian.</p>
            <span class="badge bg-light text-dark border mb-3" style="width: fit-content;">
                {{ $role === 'mahasiswa' ? 'Lihat & Tambah' : 'Full CRUD' }}
            </span>
            <a href="{{ route('topik.index') }}" class="btn btn-sm btn-purple mt-auto">Buka Modul</a>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card card-formal p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-3 d-inline-flex p-3" style="background-color: #EDE9FE; color: #4C1D95;">
                    <i class="bi bi-person-badge-fill fs-4"></i>
                </div>
                <span class="fs-4 fw-bold" style="color: #4C1D95;">{{ $countDosen }}</span>
            </div>
            <h6 class="fw-bold">Modul B: Dosen Pembimbing</h6>
            <p class="text-muted small mb-2">Profil dosen pembimbing, NIDN, jabatan fungsional, dan kepakaran.</p>
            <span class="badge bg-light text-dark border mb-3" style="width: fit-content;">
                {{ $role === 'admin' ? 'Full CRUD' : ($role === 'dosen' ? 'Lihat & Edit' : 'Lihat Saja') }}
            </span>
            <a href="{{ route('dosen.index') }}" class="btn btn-sm btn-purple mt-auto">Buka Modul</a>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card card-formal p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-3 d-inline-flex p-3" style="background-color: #EDE9FE; color: #4C1D95;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <span class="fs-4 fw-bold" style="color: #4C1D95;">{{ $countMahasiswa }}</span>
            </div>
            <h6 class="fw-bold">Modul C: Data Mahasiswa</h6>
            <p class="text-muted small mb-2">Biodata mahasiswa peserta TA, NIM, angkatan, SKS, dan status.</p>
            <span class="badge bg-light text-dark border mb-3" style="width: fit-content;">
                {{ $role === 'admin' ? 'Full CRUD' : 'Lihat Saja' }}
            </span>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-purple mt-auto">Buka Modul</a>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card card-formal p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-3 d-inline-flex p-3" style="background-color: #EDE9FE; color: #4C1D95;">
                    <i class="bi bi-building-fill fs-4"></i>
                </div>
                <span class="fs-4 fw-bold" style="color: #4C1D95;">{{ $countRuang }}</span>
            </div>
            <h6 class="fw-bold">Modul D: Ruang Sidang</h6>
            <p class="text-muted small mb-2">Master ruang ujian/sidang, nomor gedung, dan fasilitas PC/proyektor.</p>
            <span class="badge bg-light text-dark border mb-3" style="width: fit-content;">
                {{ in_array($role, ['admin', 'dosen']) ? 'Full CRUD' : 'Lihat Saja' }}
            </span>
            <a href="{{ route('ruang.index') }}" class="btn btn-sm btn-purple mt-auto">Buka Modul</a>
        </div>
    </div>
</div>
@endsection