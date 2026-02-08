@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container mt-2">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4">Edit Kategori</h2>

            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $kategori->name) }}"
                        class="form-control @error('name') is-invalid @enderror" placeholder="Nama kategori" required>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
