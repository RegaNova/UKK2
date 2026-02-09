@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h3>Dashboard Petugas</h3>
            <p class="text-muted">Selamat datang, {{ auth()->user()->name }}!</p>
        </div>
    </div>

    {{-- Statistik Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-warning bg-warning bg-opacity-10 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Menunggu Persetujuan</h6>
                            <h2 class="mb-0 text-warning">{{ $pendingCount }}</h2>
                        </div>
                        <i class="bi bi-hourglass-split text-warning" style="font-size: 2.5rem;"></i>
                    </div>
                    <a href="{{ route('petugas.approval') }}" class="btn btn-warning btn-sm mt-2">
                        Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-primary bg-primary bg-opacity-10 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Menunggu Pengembalian</h6>
                            <h2 class="mb-0 text-primary">{{ $pengembalianCount }}</h2>
                        </div>
                        <i class="bi bi-arrow-return-left text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <a href="{{ route('petugas.pengembalian') }}" class="btn btn-primary btn-sm mt-2">
                        Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-success bg-success bg-opacity-10 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Disetujui Hari Ini</h6>
                            <h2 class="mb-0 text-success">{{ $todayApproved }}</h2>
                        </div>
                        <i class="bi bi-check-circle text-success" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-info bg-info bg-opacity-10 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pengembalian Hari Ini</h6>
                            <h2 class="mb-0 text-info">{{ $todayReturned }}</h2>
                        </div>
                        <i class="bi bi-box-arrow-in-down-left text-info" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-hourglass-split me-2"></i>Persetujuan Tertunda</h5>
                </div>
                <div class="card-body">
                    @if($pendingCount > 0)
                        <p class="mb-3">Ada <strong>{{ $pendingCount }}</strong> peminjaman yang menunggu persetujuan Anda.</p>
                        <a href="{{ route('petugas.approval') }}" class="btn btn-warning">
                            <i class="bi bi-clipboard-check me-1"></i> Review Sekarang
                        </a>
                    @else
                        <p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i>Tidak ada peminjaman yang menunggu.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-arrow-return-left me-2"></i>Pengembalian Proses</h5>
                </div>
                <div class="card-body">
                    @if($pengembalianCount > 0)
                        <p class="mb-3">Ada <strong>{{ $pengembalianCount }}</strong> pengembalian yang perlu diproses.</p>
                        <a href="{{ route('petugas.pengembalian') }}" class="btn btn-primary">
                            <i class="bi bi-clipboard-check me-1"></i> Proses Sekarang
                        </a>
                    @else
                        <p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i>Tidak ada pengembalian yang menunggu.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
