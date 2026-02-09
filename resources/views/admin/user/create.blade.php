@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
    <div class="container mt-2">
        <div class="row">
            <div class="col-md-8">
                <h2 class="mb-4">Tambah User Baru</h2>

                <form action="{{ route('user.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control
                        @error('name') is-invalid
                        @elseif(old('name')) is-valid
                        @enderror"
                            placeholder="Nama lengkap" required>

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

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control
                        @error('email') is-invalid
                        @elseif(old('email')) is-valid
                        @enderror"
                            placeholder="Email aktif" required>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role"
                            class="form-select
                        @error('role') is-invalid
                        @elseif(old('role')) is-valid
                        @enderror"
                            required>
                            <option value="">-- Pilih Role --</option>
                            <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                            <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User</option>
                        </select>

                        @error('role')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                            class="form-control
                        @error('password') is-invalid
                        @elseif(old('password')) is-valid
                        @enderror"
                            placeholder="Minimal 6 karakter" required>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Button --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                        <a href="{{ route('user.index') }}" class="btn btn-secondary">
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
