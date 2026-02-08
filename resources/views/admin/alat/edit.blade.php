@extends('layouts.app')

@section('title', 'Edit Alat')

@section('content')
<div class="container mt-2">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4">Edit Alat</h2>

            <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Alat</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $alat->name) }}"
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
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $alat->kategori_id) == $kategori->id ? 'selected' : '' }}>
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
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $alat->quantity) }}"
                        class="form-control @error('quantity') is-invalid @enderror" placeholder="Jumlah alat" min="1" required>
                    @error('quantity')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="denda" class="form-label">Denda Per Hari (Rp)</label>
                    <input type="number" id="denda" name="denda" value="{{ old('denda', $alat->denda) }}" step="0.01"
                        class="form-control @error('denda') is-invalid @enderror" placeholder="Nominal denda" min="0" required>
                    @error('denda')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto Alat</label>
                    @if($alat->foto)
                    <div class="mb-2">
                        <img src="{{ asset('uploads/alat/' . $alat->foto) }}" alt="{{ $alat->name }}" style="max-width: 200px; max-height: 200px;">
                        <br>
                        <small class="text-muted">Foto saat ini</small>
                    </div>
                    @endif
                    <input type="file" id="foto" name="foto" accept="image/*"
                        class="form-control @error('foto') is-invalid @enderror">
                    <small class="form-text text-muted">Maksimal 2 MB. Format: JPG, PNG, GIF. Biarkan kosong untuk tidak mengubah foto.</small>
                    @error('foto')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="{{ route('alat.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
