@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="mb-4">Edit Kategori</h4>

                    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="name"
                                value="{{ old('name', $kategori->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Nama kategori">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-warning">Update</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection