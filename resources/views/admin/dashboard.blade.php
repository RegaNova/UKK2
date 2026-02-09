@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h3>Dashboard Admin</h3>
<p>Selamat datang di halaman admin.</p>

{{-- Stats Cards --}}
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Jumlah Alat</h5>
                        <p class="card-text display-4">{{ $jumlahAlat }}</p>
                    </div>
                    <i class="bi bi-tools" style="font-size: 48px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Jumlah User</h5>
                        <p class="card-text display-4">{{ $jumlahUser }}</p>
                    </div>
                    <i class="bi bi-people" style="font-size: 48px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Jumlah Kategori</h5>
                        <p class="card-text display-4">{{ $jumlahKategori }}</p>
                    </div>
                    <i class="bi bi-folder" style="font-size: 48px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
