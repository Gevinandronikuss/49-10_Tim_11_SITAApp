@extends('layouts.app')

@section('title', 'Topik & Bidang Minat — SITA Team 11')
@section('page-title', 'Modul A: Topik & Bidang Minat')
@section('page-subtitle', 'Kelola daftar topik dan bidang minat penelitian')

@section('content')
@php $role = Auth::user()->role; @endphp

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card card-formal p-4">
            <p class="text-muted mb-1 small">Total Topik Terdaftar</p>
            <h2 class="fw-bold mb-0" style="color: #4C1D95;">{{ $topiks->count() }}</h2>
        </div>
    </div>
</div>

<div class="card card-formal overflow-hidden">
    <div class="p-4 d-flex justify-content-between align-items-center border-bottom">
        <div>
            <h6 class="fw-bold mb-1">Daftar Topik & Bidang Minat</h6>
            <small class="text-muted">
                {{ $role === 'mahasiswa' ? 'Lihat daftar topik atau ajukan topik riset baru.' : 'Kelola daftar topik dan bidang minat penelitian.' }}
            </small>
        </div>
        <a href="{{ route('topik.create') }}" class="btn btn-purple px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Topik
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-purple align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 60px;">ID</th>
                    <th>Nama Topik</th>
                    <th>Jenis</th>
                    <th>Deskripsi</th>
                    @if(in_array($role, ['admin', 'dosen']))
                        <th class="text-center pe-4" style="width: 170px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($topiks as $topik)
                    <tr>
                        <td class="ps-4 text-muted">{{ $topik->id }}</td>
                        <td class="fw-semibold text-dark">{{ $topik->nama }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #EDE9FE; color: #4C1D95;">
                                {{ $topik->jenis }}
                            </span>
                        </td>
                        <td>{{ $topik->deskripsi }}</td>
                        @if(in_array($role, ['admin', 'dosen']))
                            <td class="text-center pe-4">
                                <a href="{{ route('topik.edit', $topik->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('topik.destroy', $topik->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus topik ini?')">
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
                        <td colspan="{{ in_array($role, ['admin', 'dosen']) ? 5 : 4 }}" class="text-center text-muted py-5">
                            Belum ada data topik.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection