@extends('layouts.app')

@section('title', 'Ruang & Fasilitas Sidang — SITA Team 11')
@section('page-title', 'Modul D: Ruang & Fasilitas Sidang')
@section('page-subtitle', 'Kelola data ruang sidang, gedung, kapasitas, dan fasilitas')

@section('content')
@php $role = Auth::user()->role; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h6 class="fw-bold mb-0">Daftar Ruang Sidang</h6>
        <small class="text-muted">Total {{ count($ruangs ?? []) }} ruang terdaftar dalam sistem</small>
    </div>
    @if(in_array($role, ['admin', 'dosen']))
        <a href="{{ url('/ruang/create') }}" class="btn btn-purple px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Ruang
        </a>
    @endif
</div>

<div class="card card-formal overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover table-purple align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" width="60">No</th>
                    <th>Kode Ruangan</th>
                    <th>Nama Gedung</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    @if(in_array($role, ['admin', 'dosen']))
                        <th class="text-center pe-4" width="170">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($ruangs ?? [] as $index => $ruang)
                    <tr>
                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                        <td class="fw-semibold text-dark">{{ $ruang->kode_ruangan }}</td>
                        <td>{{ $ruang->nama_gedung }}</td>
                        <td>{{ $ruang->kapasitas }} Orang</td>
                        <td>{{ $ruang->fasilitas }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2 {{ $ruang->status_ruangan == 'Tersedia' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $ruang->status_ruangan }}
                            </span>
                        </td>
                        @if(in_array($role, ['admin', 'dosen']))
                            <td class="text-center pe-4">
                                <a href="{{ url('/ruang/' . $ruang->id . '/edit') }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ url('/ruang/' . $ruang->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ruang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ in_array($role, ['admin', 'dosen']) ? 7 : 6 }}" class="text-center py-5 text-muted">
                            Belum ada data ruang sidang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection