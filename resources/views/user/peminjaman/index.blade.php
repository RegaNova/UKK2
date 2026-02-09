@extends('layouts.app')

@section('title', 'Peminjaman Saya')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col">
            <h3>Peminjaman Saya</h3>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>
    @endif

    {{-- Peminjaman Aktif --}}
    @if($peminjamanAktif)
    <div class="card border-primary mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Peminjaman Aktif</h5>
            @if($peminjamanAktif->status === 'approved')
                <span class="badge bg-light text-primary">Approved</span>
            @elseif($peminjamanAktif->status === 'belum_kembali')
                <span class="badge bg-danger">Belum Dikembalikan</span>
            @endif
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%"><strong>No. Peminjaman</strong></td>
                            <td>: #{{ $peminjamanAktif->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Pinjam</strong></td>
                            <td>: {{ $peminjamanAktif->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Durasi</strong></td>
                            <td>: {{ $peminjamanAktif->durasi_hari }} hari</td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>: 
                                @if($peminjamanAktif->status === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($peminjamanAktif->status === 'belum_kembali')
                                    <span class="badge bg-danger">Belum Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6>Alat yang Dipinjam:</h6>
                    <ul class="list-group">
                        @foreach($peminjamanAktif->details as $detail)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $detail->alat->nama }}
                                <span class="badge bg-primary rounded-pill">{{ $detail->quantity }} {{ $detail->alat->satuan }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-footer">
            @if($peminjamanAktif->status === 'approved')
                <form action="{{ route('user.peminjaman.pengembalian', $peminjamanAktif->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-warning" 
                            onclick="return confirm('Apakah Anda yakin ingin mengajukan pengembalian?')">
                        <i class="bi bi-box-arrow-in-left me-2"></i>Ajukan Pengembalian
                    </button>
                </form>
            @elseif($peminjamanAktif->status === 'menunggu_pengembalian')
                <span class="badge bg-warning text-dark p-2">
                    <i class="bi bi-clock me-1"></i>Menunggu Verifikasi Petugas
                </span>
            @endif
        </div>
    </div>
    @else
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Anda belum memiliki peminjaman aktif. 
        <a href="{{ route('user.alat.index') }}" class="alert-link">Ajukan peminjaman sekarang</a>
    </div>
    @endif

    {{-- Riwayat Peminjaman --}}
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h5>
        </div>
        <div class="card-body">
            @if($riwayatPeminjaman->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Tanggal</th>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Durasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayatPeminjaman as $key => $peminjaman)
                                <tr>
                                    <td>{{ $riwayatPeminjaman->firstItem() + $key }}</td>
                                    <td>{{ $peminjaman->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        @foreach($peminjaman->details as $detail)
                                            {{ $detail->alat->nama }}<br>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach($peminjaman->details as $detail)
                                            {{ $detail->quantity }}<br>
                                        @endforeach
                                    </td>
                                    <td>{{ $peminjaman->durasi_hari }} hari</td>
                                    <td>
                                        @if($peminjaman->status === 'pending_approval')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @elseif($peminjaman->status === 'rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @elseif($peminjaman->status === 'dikembalikan')
                                            <span class="badge bg-success">Dikembalikan</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $peminjaman->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-start mt-3">
                    {{ $riwayatPeminjaman->links() }}
                </div>
            @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size: 48px;"></i>
                    <p class="mt-2">Belum ada riwayat peminjaman</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

