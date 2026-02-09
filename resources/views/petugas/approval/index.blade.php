@extends('layouts.app')

@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col">
            <h2>Persetujuan Peminjaman</h2>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($peminjamanPending->count() === 0)
        <div class="alert alert-info">
            Tidak ada peminjaman yang menunggu persetujuan.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Tanggal</th>
                        <th>User</th>
                        <th>Alat</th>
                        <th>Durasi</th>
                        <th>Keterangan</th>
                        <th style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanPending as $key => $peminjaman)
                        <tr>
                            <td>{{ $peminjamanPending->firstItem() + $key }}</td>
                            <td>{{ $peminjaman->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <strong>{{ $peminjaman->user->name }}</strong><br>
                                <small class="text-muted">{{ $peminjaman->user->email }}</small>
                            </td>
                            <td>
                                @foreach($peminjaman->details as $detail)
                                    <div class="mb-1">
                                        {{ $detail->alat->name }} 
                                        <span class="badge bg-secondary">{{ $detail->quantity }}</span>
                                    </div>
                                @endforeach
                            </td>
                            <td>{{ $peminjaman->durasi_hari }} hari</td>
                            <td>
                                @if($peminjaman->keterangan)
                                    {{ $peminjaman->keterangan }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('petugas.approval.approve', $peminjaman->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" 
                                                onclick="return confirm('Setujui peminjaman ini?')">
                                            <i class="bi bi-check-lg"></i> Setuju
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" 
                                            data-bs-target="#rejectModal{{ $peminjaman->id }}">
                                        <i class="bi bi-x-lg"></i> Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Tolak -->
                        <div class="modal fade" id="rejectModal{{ $peminjaman->id }}" tabindex="-1"
                            aria-labelledby="rejectModalLabel{{ $peminjaman->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="rejectModalLabel{{ $peminjaman->id }}">Tolak Peminjaman</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('petugas.approval.reject', $peminjaman->id) }}" method="POST">
                                        @csrf
                                        @method('POST')
                                        <div class="modal-body">
                                            <p>Apakah Anda yakin ingin menolak peminjaman ini?</p>
                                            <div class="mb-3">
                                                <label for="alasan_penolakan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" 
                                                          rows="3" required placeholder="Berikan alasan penolakan..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-start mt-3">
            {{ $peminjamanPending->links() }}
        </div>
    @endif
</div>
@endsection
