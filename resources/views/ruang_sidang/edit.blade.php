@extends('layouts.app')

@section('title', 'Edit Ruang Sidang — SITA Team 11')
@section('page-title', 'Modul D: Ruang & Fasilitas Sidang')
@section('page-subtitle', 'Perbarui informasi ruangan dan fasilitas sidang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-formal p-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom">Edit Ruang Sidang</h6>

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ruang-sidang.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Ruangan</label>
                    <input type="text" name="kode_ruangan" class="form-control" value="{{ old('kode_ruangan', $data->kode_ruangan) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Gedung</label>
                    <input type="text" name="nama_gedung" class="form-control" value="{{ old('nama_gedung', $data->nama_gedung) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" class="form-control" min="1" value="{{ old('kapasitas', $data->kapasitas) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold d-block">Fasilitas Tersedia</label>
                    @foreach(['Proyektor', 'AC', 'PC', 'Papan Tulis', 'Wi-Fi'] as $fas)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="fasilitas[]" value="{{ $fas }}" id="editFas{{ $loop->index }}" {{ in_array($fas, $fasilitas_array) ? 'checked' : '' }}>
                            <label class="form-check-label" for="editFas{{ $loop->index }}">{{ $fas }}</label>
                        </div>
                    @endforeach
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Ruangan</label>
                    <select name="status_ruangan" class="form-select" required>
                        <option value="Tersedia" {{ $data->status_ruangan == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Tidak Tersedia" {{ $data->status_ruangan == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('ruang.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-purple px-4">Update Ruang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection