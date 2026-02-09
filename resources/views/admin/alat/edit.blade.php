@extends('layouts.app')

@section('title', 'Edit Alat')

@section('content')
<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="mb-4">Edit Alat</h4>

                    <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Nama Alat --}}
                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">
                                Nama Alat
                            </label>
                            <div class="col-md-8">
                                <input type="text"
                                       name="name"
                                       value="{{ old('name', $alat->name) }}"
                                       class="form-control @error('name') is-invalid @enderror">

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Kategori --}}
                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">
                                Kategori
                            </label>
                            <div class="col-md-8">
                                <select name="kategori_id"
                                        class="form-select @error('kategori_id') is-invalid @enderror">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}"
                                            {{ old('kategori_id', $alat->kategori_id) == $kategori->id ? 'selected' : '' }}>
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
                        </div>

                        {{-- Jumlah --}}
                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">
                                Jumlah
                            </label>
                            <div class="col-md-8">
                                <input type="number"
                                       name="quantity"
                                       value="{{ old('quantity', $alat->quantity) }}"
                                       class="form-control @error('quantity') is-invalid @enderror">

                                @error('quantity')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Denda --}}
                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">
                                Denda Per Hari (Rp)
                            </label>
                            <div class="col-md-8">
                                <input type="number"
                                       name="denda"
                                       value="{{ old('denda', $alat->denda) }}"
                                       class="form-control @error('denda') is-invalid @enderror">

                                @error('denda')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Foto --}}
                        <div class="row mb-4">
                            <label class="col-md-4 col-form-label text-md-end">
                                Foto Alat
                            </label>
                            <div class="col-md-8">
                                @if ($alat->foto)
                                    <div class="mb-2">
                                        <img src="{{ asset($alat->foto) }}"
                                             class="img-thumbnail"
                                             style="max-width: 200px">
                                    </div>
                                @endif

                                <input type="file"
                                       name="foto"
                                       class="form-control @error('foto') is-invalid @enderror">

                                @error('foto')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted">
                                    JPG / PNG, maksimal 2MB
                                </small>
                            </div>
                        </div>

                        {{-- Button --}}
                        <div class="row">
                            <div class="col-md-8 offset-md-4 d-flex justify-content-end gap-2">
                                <button class="btn btn-warning">
                                    Update
                                </button>
                                <a href="{{ route('alat.index') }}" class="btn btn-secondary">
                                    Batal
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection