@extends('layouts.app')

@section('title', 'Tambah Alat')

@section('content')
<div class="container mt-3">
    <div class="row justify-content-center">
        {{-- FORM FULL KE KANAN --}}
        <div class="col-md-10">

            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="mb-4">Tambah Alat</h4>

                    <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            {{-- Nama Alat --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Alat</label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Nama alat">

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Kategori --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori_id"
                                    class="form-select @error('kategori_id') is-invalid @enderror">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}"
                                            {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('kategori_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Jumlah --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="quantity" value="{{ old('quantity') }}"
                                    class="form-control @error('quantity') is-invalid @enderror"
                                    min="1">

                                @error('quantity')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Denda --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Denda Per Hari (Rp)</label>
                                <input type="number" name="denda" value="{{ old('denda') }}"
                                    class="form-control @error('denda') is-invalid @enderror"
                                    min="0">

                                @error('denda')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Foto --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Foto Alat</label>
                                <input type="file" name="foto"
                                    class="form-control @error('foto') is-invalid @enderror">

                                @error('foto')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted">
                                    Maksimal 2 MB. JPG, PNG, GIF
                                </small>
                            </div>
                        </div>

                        {{-- BUTTON KANAN --}}
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ route('alat.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection