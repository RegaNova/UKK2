@extends('layouts.app')

@section('title', 'Daftar Alat')

@section('content')
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col">
            <h2>Daftar Alat</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('user.peminjaman.create') }}" class="btn btn-success">
                <i class="bi bi-cart-plus me-2"></i>Pinjam Alat
            </a>
        </div>
    </div>

    @if(session('warning'))
        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Denda/hari</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alats as $key => $alat)
                    <tr>
                        <td>{{ $alats->firstItem() + $key }}</td>
                        <td>{{ $alat->name }}</td>
                        <td>{{ $alat->kategori->name ?? '-' }}</td>
                        <td>{{ $alat->quantity }}</td>
                        <td>Rp {{ number_format($alat->denda, 0, ',', '.') }}</td>
                        <td>
                            @if ($alat->foto)
                                <img src="{{ asset($alat->foto) }}" alt="{{ $alat->name }}"
                                    class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;"
                                    data-bs-toggle="modal" data-bs-target="#fotoModal{{ $alat->id }}">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data alat</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Foto --}}
    @foreach($alats as $alat)
        @if($alat->foto)
            <div class="modal fade" id="fotoModal{{ $alat->id }}" tabindex="-1"
                aria-labelledby="fotoModalLabel{{ $alat->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="fotoModalLabel{{ $alat->id }}">Foto: {{ $alat->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="{{ asset($alat->foto) }}" alt="{{ $alat->name }}"
                                class="img-fluid" style="max-height: 400px;">
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    @if($alats->count() > 0)
        <div class="d-flex justify-content-start">
            {{ $alats->links() }}
        </div>
    @endif
</div>
@endsection

