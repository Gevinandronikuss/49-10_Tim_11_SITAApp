@extends('layouts.app')

@section('title', 'Tambah Ruang Sidang — SITA Team 11')
@section('page-title', 'Modul D: Ruang & Fasilitas Sidang')
@section('page-subtitle', 'Formulir penambahan ruang sidang dan kelengkapan fasilitas')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-formal p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom">Tambah Ruang Sidang Baru</h6>

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ruang-sidang.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Ruangan</label>
                    <input type="text" name="kode_ruangan" class="form-control" placeholder="Contoh: TULT-0702" value="{{ old('kode_ruangan') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Gedung</label>
                    <input type="text" name="nama_gedung" class="form-control" placeholder="Contoh: Telkom University Landmark Tower" value="{{ old('nama_gedung') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" class="form-control" min="1" value="{{ old('kapasitas', 10) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold d-block">Fasilitas Tersedia</label>
                    @foreach(['Proyektor', 'AC', 'PC', 'Papan Tulis', 'Wi-Fi'] as $fas)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="fasilitas[]" value="{{ $fas }}" id="fas{{ $loop->index }}">
                            <label class="form-check-label" for="fas{{ $loop->index }}">{{ $fas }}</label>
                        </div>
                    @endforeach
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Ruangan</label>
                    <select name="status_ruangan" class="form-select" required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Tidak Tersedia">Tidak Tersedia</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('ruang.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-purple px-4">Simpan Ruang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection