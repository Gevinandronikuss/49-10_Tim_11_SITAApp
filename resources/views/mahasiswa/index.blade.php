@extends('layouts.app')

@section('title', 'Data Mahasiswa — SITA Team 11')
@section('page-title', 'Modul C: Data Mahasiswa')
@section('page-subtitle', 'Daftar mahasiswa peserta Tugas Akhir beserta kelayakan mengikuti sidang')

@section('content')
@php $role = Auth::user()->role; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h6 class="fw-bold mb-0">Daftar Mahasiswa</h6>
        <small class="text-muted">Total {{ $mahasiswa->count() }} mahasiswa terdaftar dalam sistem</small>
    </div>
    @if($role === 'admin')
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-purple px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
        </a>
    @endif
</div>

<div class="card card-formal overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover table-purple align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Angkatan</th>
                    <th>SKS Lulus</th>
                    <th>Status</th>
                    <th>Status Sidang</th>
                    @if($role === 'admin')
                        <th class="text-center pe-4" style="width: 170px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswa as $m)
                    <tr>
                        <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-semibold text-dark">{{ $m->nama }}</td>
                        <td><span class="font-monospace small">{{ $m->nim }}</span></td>
                        <td>{{ $m->angkatan }}</td>
                        <td>{{ $m->sks }}</td>
                        <td>{{ $m->status }}</td>
                        <td>
                            @php($ok = $m->sks >= \App\Models\Mahasiswa::MIN_SKS_SIDANG)
                            <span class="badge rounded-pill px-3 py-2 {{ $ok ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}" title="{{ $m->status_sidang }}">
                                {{ $ok ? 'Dapat mengikuti sidang' : 'Tidak bisa mengikuti sidang' }}
                            </span>
                        </td>
                        @if($role === 'admin')
                            <td class="text-center pe-4">
                                <a href="{{ route('mahasiswa.edit', $m) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form method="post" action="{{ route('mahasiswa.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Hapus data ini?');">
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
                        <td colspan="{{ $role === 'admin' ? 8 : 7 }}" class="text-center text-muted py-5">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection