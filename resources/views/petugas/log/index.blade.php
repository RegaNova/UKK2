@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col">
            <h2>Log Aktivitas</h2>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($logs->count() === 0)
        <div class="alert alert-info">
            Belum ada aktivitas yang tercatat.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 150px;">Tanggal & Waktu</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                        <th>Keterangan</th>
                        <th>User Peminjam</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $key => $log)
                        <tr>
                            <td>{{ $logs->firstItem() + $key }}</td>
                            <td>
                                {{ $log->created_at->format('d M Y') }}<br>
                                <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                            </td>
                            <td>
                                <i class="bi bi-person-badge me-1"></i>
                                {{ $log->petugas->name }}
                            </td>
                            <td>
                                @if($log->aksi === 'approve')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i> Approve
                                    </span>
                                @elseif($log->aksi === 'reject')
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle me-1"></i> Reject
                                    </span>
                                @elseif($log->aksi === 'pengembalian')
                                    <span class="badge bg-primary">
                                        <i class="bi bi-arrow-return-left me-1"></i> Pengembalian
                                    </span>
                                @else
                                    <span class="badge bg-secondary">{{ $log->aksi }}</span>
                                @endif
                            </td>
                            <td>{{ $log->keterangan }}</td>
                            <td>
                                @if($log->peminjaman && $log->peminjaman->user)
                                    {{ $log->peminjaman->user->name }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-start mt-3">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
