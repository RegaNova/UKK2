@extends('layouts.app')

@section('title', 'Edit Alat')

@section('content')
    <div class="container mt-2">
        <div class="row">
            <div class="col-md-8">
                <h2 class="mb-4">Edit Alat</h2>

                <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data"
                    class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Nama Alat --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Alat</label>
                        <input type="text" name="name" value="{{ old('name', $alat->name) }}"
                            class="form-control
                        @error('name') is-invalid
                        @elseif(old('name') || $alat->name) is-valid
                        @enderror"
                            placeholder="Nama alat" required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        @if ((old('name') || $alat->name) && !$errors->has('name'))
                            <div class="valid-feedback">
                                Looks good!
                            </div>
                        @endif
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id"
                            class="form-select
                        @error('kategori_id') is-invalid
                        @elseif(old('kategori_id') || $alat->kategori_id) is-valid
                        @enderror"
                            required>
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

                    {{-- Jumlah --}}
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="quantity" value="{{ old('quantity', $alat->quantity) }}"
                            class="form-control
                        @error('quantity') is-invalid
                        @elseif(old('quantity') || $alat->quantity) is-valid
                        @enderror"
                            placeholder="Jumlah alat" min="1" required>

                        @error('quantity')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Denda --}}
                    <div class="mb-3">
                        <label class="form-label">Denda Per Hari (Rp)</label>
                        <input type="number" name="denda" value="{{ old('denda', $alat->denda) }}"
                            class="form-control
                        @error('denda') is-invalid
                        @elseif(old('denda') || $alat->denda) is-valid
                        @enderror"
                            placeholder="Nominal denda" min="0" required>

                        @error('denda')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Foto --}}
                    <div class="mb-3">
                        <label class="form-label">Foto Alat</label>

                        @if ($alat->foto)
                            <div class="mb-2">
                                <img src="{{ asset($alat->foto) }}" alt="{{ $alat->name }}"
                                    class="img-thumbnail" style="max-width: 200px;">
                                <div class="form-text">
                                    Foto saat ini
                                </div>
                            </div>
                        @endif

                        <input type="file" name="foto" accept="image/*"
                            class="form-control @error('foto') is-invalid @enderror">

                        <small class="text-muted">
                            Maksimal 2 MB. Format: JPG, PNG, GIF. Kosongkan jika tidak ingin mengganti foto.
                        </small>

                        @error('foto')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Button --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            Update
                        </button>
                        <a href="{{ route('alat.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Bootstrap validation JS --}}
    <script>
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
@endsection
