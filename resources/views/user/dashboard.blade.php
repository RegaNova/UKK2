@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<h3>Dashboard User</h3>
<p>Selamat datang, {{ auth()->user()->name }}!</p>

{{-- Stats Cards --}}
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Alat Tersedia</h5>
                        <p class="card-text display-4">{{ $jumlahAlatTersedia }}</p>
                    </div>
                    <i class="bi bi-tools" style="font-size: 48px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Total Peminjaman</h5>
                        <p class="card-text display-4">{{ $jumlahPeminjaman }}</p>
                    </div>
                    <i class="bi bi-journal-check" style="font-size: 48px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Status Peminjaman</h5>
                        @if($peminjamanAktif)
                            <p class="card-text mt-2">
                                @if($peminjamanAktif->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($peminjamanAktif->status === 'belum_kembali')
                                    <span class="badge bg-danger">Belum Kembali</span>
                                @endif
                            </p>
                        @else
                            <p class="card-text mt-2">
                                <span class="badge bg-secondary">Tidak Ada</span>
                            </p>
                        @endif
                    </div>
                    <i class="bi bi-clock-history" style="font-size: 48px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Peminjaman Aktif Info --}}
@if($peminjamanAktif)
<div class="card mt-4 border-primary">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Peminjaman Aktif</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Status:</strong> 
                    @if($peminjamanAktif->status === 'approved')
                        <span class="badge bg-success">Disetujui</span>
                    @elseif($peminjamanAktif->status === 'belum_kembali')
                        <span class="badge bg-danger">Belum Dikembalikan</span>
                    @endif
                </p>
                <p><strong>Durasi:</strong> {{ $peminjamanAktif->durasi_hari }} hari</p>
                <p><strong>Tanggal Pinjam:</strong> {{ $peminjamanAktif->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="col-md-6">
                <strong>Alat yang Dipinjam:</strong>
                <ul class="mt-2">
                    @foreach($peminjamanAktif->details as $detail)
                        <li>{{ $detail->alat->nama }} ({{ $detail->quantity }} {{ $detail->alat->satuan }})</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ route('user.peminjaman') }}" class="btn btn-primary">
            <i class="bi bi-eye me-2"></i>Lihat Detail
        </a>
    </div>
</div>
@endif

{{-- Quick Actions --}}
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Ajukan Peminjaman</h5>
            </div>
            <div class="card-body">
                <p>Pilih alat yang tersedia dan ajukan peminjaman baru.</p>
                @if($peminjamanAktif)
                    <button class="btn btn-secondary" disabled>
                        <i class="bi bi-x-circle me-2"></i>Anda Sudah Punya Peminjaman Aktif
                    </button>
                @else
                    <a href="{{ route('user.alat.index') }}" class="btn btn-success">
                        <i class="bi bi-arrow-right me-2"></i>Pilih Alat
                    </a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-journal-bookmark me-2"></i>Peminjaman Saya</h5>
            </div>
            <div class="card-body">
                <p>Lihat riwayat dan status peminjaman Anda.</p>
                <a href="{{ route('user.peminjaman') }}" class="btn btn-info text-white">
                    <i class="bi bi-arrow-right me-2"></i>Lihat Peminjaman
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
