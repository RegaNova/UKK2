@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Profile User</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if($user->profile_photo)
                            <img src="{{ asset('uploads/profile/' . $user->profile_photo) }}" 
                                 alt="Profile Photo" 
                                 class="rounded-circle"
                                 style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #dee2e6;">
                        @else
                            <i class="bi bi-person-circle" style="font-size: 80px; color: #6c757d;"></i>
                        @endif
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Nama:</div>
                        <div class="col-md-8">{{ $user->name }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Email:</div>
                        <div class="col-md-8">{{ $user->email }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Role:</div>
                        <div class="col-md-8">
                            @if($user->role === 'admin')
                                <span class="badge bg-danger">Admin</span>
                            @elseif($user->role === 'petugas')
                                <span class="badge bg-warning text-dark">Petugas</span>
                            @else
                                <span class="badge bg-success">User</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Tanggal Registrasi:</div>
                        <div class="col-md-8">{{ $user->created_at->format('d M Y H:i') }}</div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

