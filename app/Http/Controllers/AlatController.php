<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    /**
     * Display a listing of alats.
     */
    public function index()
    {
        $alats = Alat::with('kategori')->paginate(10);
        return view('admin.alat.index', compact('alats'));
    }

    /**
     * Show the form for creating a new alat.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.alat.create', compact('kategoris'));
    }

    /**
     * Store a newly created alat in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'quantity' => 'required|integer|min:1',
            'denda' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Nama alat wajib diisi',
            'name.max' => 'Nama alat maksimal 255 karakter',
            'kategori_id.required' => 'Kategori wajib dipilih',
            'kategori_id.exists' => 'Kategori tidak valid',
            'quantity.required' => 'Jumlah wajib diisi',
            'quantity.integer' => 'Jumlah harus berupa angka',
            'quantity.min' => 'Jumlah minimal 1',
            'denda.required' => 'Denda wajib diisi',
            'denda.numeric' => 'Denda harus berupa angka',
            'denda.min' => 'Denda minimal 0',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'foto.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/alat'), $filename);
            $validated['foto'] = 'uploads/alat/' . $filename;
        }

        Alat::create($validated);

        return redirect()->route('alat.index')->with('success', 'Alat berhasil ditambahkan');
    }

    /**
     * Show the form for editing an alat.
     */
    public function edit(Alat $alat)
    {
        $kategoris = Kategori::all();
        return view('admin.alat.edit', compact('alat', 'kategoris'));
    }

    /**
     * Update the specified alat in database.
     */
    public function update(Request $request, Alat $alat)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'quantity' => 'required|integer|min:1',
            'denda' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Nama alat wajib diisi',
            'name.max' => 'Nama alat maksimal 255 karakter',
            'kategori_id.required' => 'Kategori wajib dipilih',
            'kategori_id.exists' => 'Kategori tidak valid',
            'quantity.required' => 'Jumlah wajib diisi',
            'quantity.integer' => 'Jumlah harus berupa angka',
            'quantity.min' => 'Jumlah minimal 1',
            'denda.required' => 'Denda wajib diisi',
            'denda.numeric' => 'Denda harus berupa angka',
            'denda.min' => 'Denda minimal 0',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'foto.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        if ($request->hasFile('foto')) {
            if ($alat->foto && file_exists(public_path($alat->foto))) {
                unlink(public_path($alat->foto));
            }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/alat'), $filename);
            $validated['foto'] = 'uploads/alat/' . $filename;
        }

        $alat->update($validated);

        return redirect()->route('alat.index')->with('success', 'Alat berhasil diperbarui');
    }

    /**
     * Delete the specified alat from database.
     */
    public function destroy(Alat $alat)
    {
        if ($alat->foto && file_exists(public_path($alat->foto))) {
            unlink(public_path($alat->foto));
        }
        $alat->delete();
        return redirect()->route('alat.index')->with('success', 'Alat berhasil dihapus');
    }
}
