@extends('layouts.app')

@section('title', 'Kelola Kategori')
@section('content')
    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col">
                <h2>Daftar Kategori</h2>
            </div>
            <div class="col text-end">
                <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Nama Kategori</th>
                        <th>Dibuat</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $key => $kategori)
                        <tr>
                            <td>{{ $kategoris->firstItem() + $key }}</td>
                            <td>{{ $kategori->name }}</td>
                            <td>{{ $kategori->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('kategori.edit', $kategori->id) }}"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST"
                                    style="display:inline;" onclick="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data kategori</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kategoris->count() > 0)
            <div class="d-flex justify-content-center">
                {{ $kategoris->links() }}
            </div>
        @endif
    </div>
@endsection
</div>

@if ($kategoris->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $kategoris->links('pagination::bootstrap-4') }}
    </div>
@endif
</div>
@endsection
