<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Alat;
use App\Models\Kategori;

class AdminController extends Controller
{
    public function index()
    {
        $jumlahAlat = Alat::count();
        $jumlahUser = User::count();
        $jumlahKategori = Kategori::count();

        return view('admin.dashboard', compact('jumlahAlat', 'jumlahUser', 'jumlahKategori'));
    }
}
