<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ManageUserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminLogController;

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);


Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::resource('/admin/user', ManageUserController::class);
        Route::resource('/admin/kategori', KategoriController::class);
        Route::resource('/admin/alat', AlatController::class);
        Route::get('/admin/log-aktivitas', [AdminLogController::class, 'index'])->name('admin.logs.index');
        Route::get('/admin/log-aktivitas/export', [AdminLogController::class, 'export'])->name('admin.logs.export');
    });

Route::middleware('role:petugas')->group(function () {
        Route::get('/petugas/dashboard', [PetugasController::class, 'index'])->name('petugas.dashboard');
        Route::get('/petugas/approval', [PetugasController::class, 'approval'])->name('petugas.approval');
        Route::post('/petugas/approval/{id}/approve', [PetugasController::class, 'approve'])->name('petugas.approval.approve');
        Route::post('/petugas/approval/{id}/reject', [PetugasController::class, 'reject'])->name('petugas.approval.reject');
        Route::get('/petugas/pengembalian', [PetugasController::class, 'pengembalian'])->name('petugas.pengembalian');
        Route::post('/petugas/pengembalian/{id}', [PetugasController::class, 'prosesPengembalian'])->name('petugas.pengembalian.proses');
        Route::get('/petugas/log', [PetugasController::class, 'log'])->name('petugas.log');
    });

    Route::middleware('role:user')->group(function () {
        Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
        Route::get('/user/alat', [UserController::class, 'alat'])->name('user.alat.index');
        Route::get('/user/peminjaman', [UserController::class, 'peminjaman'])->name('user.peminjaman');
        Route::get('/user/peminjaman/create', [UserController::class, 'createPeminjaman'])->name('user.peminjaman.create');
        Route::post('/user/peminjaman', [UserController::class, 'storePeminjaman'])->name('user.peminjaman.store');
        Route::put('/user/peminjaman/{id}/pengembalian', [UserController::class, 'requestPengembalian'])->name('user.peminjaman.pengembalian');
        
        // API endpoint untuk get alat by kategori
        Route::get('/api/kategori/{kategori}/alats', [UserController::class, 'getAlatsByKategori'])->name('api.kategori.alats');
    });
});
