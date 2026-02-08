@extends('layouts.app')

@section('title', 'Tambah Alat')

@section('content')
<div class="container mt-2">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4">Tambah Alat</h2>

            <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Alat</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror" placeholder="Nama alat" required>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kategori_id" class="form-label">Kategori</label>
                    <select id="kategori_id" name="kategori_id"
                        class="form-control @error('kategori_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Jumlah</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}"
                        class="form-control @error('quantity') is-invalid @enderror" placeholder="Jumlah alat" min="1" required>
                    @error('quantity')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="denda" class="form-label">Denda Per Hari (Rp)</label>
                    <input type="number" id="denda" name="denda" value="{{ old('denda') }}" step="0.01"
                        class="form-control @error('denda') is-invalid @enderror" placeholder="Nominal denda" min="0" required>
                    @error('denda')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto Alat</label>
                    <input type="file" id="foto" name="foto" accept="image/*"
                        class="form-control @error('foto') is-invalid @enderror">
                    <small class="form-text text-muted">Maksimal 2 MB. Format: JPG, PNG, GIF</small>
                    @error('foto')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('alat.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
