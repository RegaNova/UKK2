@extends('layouts.app')

@section('title', 'Kelola Alat')

@section('content')
    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col">
                <h2>Daftar Alat</h2>
            </div>
            <div class="col text-end">
                @if (\App\Models\Kategori::count() > 0)
                    <a href="{{ route('alat.create') }}" class="btn btn-primary">+ Tambah Alat</a>
                @else
                    <button class="btn btn-primary" disabled>+ Tambah Alat</button>
                @endif
            </div>
        </div>

        @if (\App\Models\Kategori::count() === 0)
            <div class="alert alert-warning" role="alert">
                <strong>Peringatan!</strong> Anda harus membuat kategori terlebih dahulu sebelum menambah alat.
                <a href="{{ route('kategori.create') }}" class="btn btn-sm btn-warning">Buat Kategori</a>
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
                        <th style="width: 100px;">Aksi</th>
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
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('alat.edit', $alat->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('alat.destroy', $alat->id) }}" method="POST"
                                        onclick="return confirm('Hapus alat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data alat</td>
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

        @if ($alats->count() > 0)
            <div class="d-flex justify-content-start">
                {{ $alats->links() }}
            </div>
        @endif
    </div>
@endsection
