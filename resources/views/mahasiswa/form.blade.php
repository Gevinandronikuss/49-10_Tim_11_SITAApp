@extends('layouts.app')

@php
    $isEdit = isset($mahasiswa) && $mahasiswa->exists;
@endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Mahasiswa — SITA Team 11')
@section('page-title', 'Modul C: Data Mahasiswa')
@section('page-subtitle', $isEdit ? 'Perbarui biodata dan status kelulusan SKS mahasiswa' : 'Formulir pendaftaran data mahasiswa peserta Tugas Akhir')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-formal p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom">
                {{ $isEdit ? 'Edit Data Mahasiswa' : 'Tambah Data Mahasiswa Baru' }}
            </h6>

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $isEdit ? route('mahasiswa.update', $mahasiswa->id) : route('mahasiswa.store') }}" method="POST">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Ade Lina Nabila" value="{{ old('nama', $mahasiswa->nama ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">NIM</label>
                    <input type="text" name="nim" class="form-control" placeholder="Contoh: 102022500369" value="{{ old('nim', $mahasiswa->nim ?? '') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Angkatan</label>
                        <select name="angkatan" class="form-select" required>
                            @for ($tahun = date('Y'); $tahun >= 2020; $tahun--)
                                <option value="{{ $tahun }}" {{ old('angkatan', $mahasiswa->angkatan ?? 2025) == $tahun ? 'selected' : '' }}>
                                    {{ $tahun }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">SKS Lulus</label>
                        <input type="number" name="sks" class="form-control" min="0" max="160" value="{{ old('sks', $mahasiswa->sks ?? 0) }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold d-block">Status Keaktifan</label>
                    @php $statusVal = old('status', $mahasiswa->status ?? 'Aktif'); @endphp
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="statusAktif" value="Aktif" {{ $statusVal == 'Aktif' ? 'checked' : '' }}>
                        <label class="form-check-label" for="statusAktif">Aktif</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="statusTidakAktif" value="Tidak Aktif" {{ $statusVal == 'Tidak Aktif' ? 'checked' : '' }}>
                        <label class="form-check-label" for="statusTidakAktif">Tidak Aktif</label>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-purple px-4">
                        {{ $isEdit ? 'Update Data' : 'Simpan Data' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection