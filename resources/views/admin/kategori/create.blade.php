@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="container mt-2">
        <div class="row">
            <div class="col-md-8">
                <h2 class="mb-4">Tambah Kategori Baru</h2>

                <form action="{{ route('kategori.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf

                    {{-- Nama Kategori --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control
                        @error('name') is-invalid
                        @elseif(old('name')) is-valid
                        @enderror"
                            placeholder="Nama kategori" required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        @if (old('name') && !$errors->has('name'))
                            <div class="valid-feedback">
                                Looks good!
                            </div>
                        @endif
                    </div>

                    {{-- Button --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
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
