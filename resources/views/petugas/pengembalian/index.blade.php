@extends('layouts.app')

@section('title', 'Pengembalian Alat')

@section('content')
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col">
            <h2>Pengembalian Alat</h2>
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

    @if($peminjamanPengembalian->count() === 0)
        <div class="alert alert-info">
            Tidak ada pengembalian yang perlu diproses.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Tanggal Pinjam</th>
                        <th>User</th>
                        <th>Alat Dipinjam</th>
                        <th>Durasi</th>
                        <th style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanPengembalian as $key => $peminjaman)
                        <tr>
                            <td>{{ $peminjamanPengembalian->firstItem() + $key }}</td>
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
                                <button type="button" class="btn btn-sm btn-primary w-100" data-bs-toggle="modal" 
                                        data-bs-target="#pengembalianModal{{ $peminjaman->id }}">
                                    <i class="bi bi-check-circle me-1"></i> Proses Pengembalian
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Proses Pengembalian -->
                        <div class="modal fade" id="pengembalianModal{{ $peminjaman->id }}" tabindex="-1"
                            aria-labelledby="pengembalianModalLabel{{ $peminjaman->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title" id="pengembalianModalLabel{{ $peminjaman->id }}">Proses Pengembalian</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('petugas.pengembalian.proses', $peminjaman->id) }}" method="POST">
                                        @csrf
                                        @method('POST')
                                        <div class="modal-body">
                                            <p><strong>User:</strong> {{ $peminjaman->user->name }}</p>
                                            <p><strong>Tanggal Pinjam:</strong> {{ $peminjaman->created_at->format('d M Y H:i') }}</p>
                                            
                                            <hr>
                                            
                                            <p><strong>Alat yang dipinjam:</strong></p>
                                            <ul>
                                                @foreach($peminjaman->details as $detail)
                                                    <li>{{ $detail->alat->name }} ({{ $detail->quantity }})</li>
                                                @endforeach
                                            </ul>
                                            
                                            <hr>
                                            
                                            <div class="mb-3">
                                                <label for="kondisi" class="form-label">Kondisi Alat <span class="text-danger">*</span></label>
                                                <select class="form-select" id="kondisi" name="kondisi" required>
                                                    <option value="">-- Pilih Kondisi --</option>
                                                    <option value="baik">Baik</option>
                                                    <option value="rusak">Rusak</option>
                                                    <option value="hilang">Hilang</option>
                                                </select>
                                                <div class="form-text">Pilih kondisi alat yang dikembalikan.</div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-check-circle me-1"></i> Konfirmasi Pengembalian
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-start mt-3">
            {{ $peminjamanPengembalian->links() }}
        </div>
    @endif
</div>
@endsection
