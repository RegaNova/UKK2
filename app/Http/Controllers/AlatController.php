<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\AdminLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $alat = Alat::create($validated);

        // Log aktivitas admin: tambah alat
        AdminLog::createLog([
            'admin_id' => Auth::id(),
            'action' => 'alat_ditambah',
            'module' => 'alat',
            'target_type' => Alat::class,
            'target_id' => $alat->id,
            'description' => 'Tambah alat: ' . $alat->name . ' (qty: ' . $alat->quantity . ', denda: ' . $alat->denda . ')',
        ]);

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

        // Log aktivitas admin: ubah alat
        AdminLog::createLog([
            'admin_id' => Auth::id(),
            'action' => 'alat_diubah',
            'module' => 'alat',
            'target_type' => Alat::class,
            'target_id' => $alat->id,
            'description' => 'Ubah alat: ' . $alat->name . ' (qty: ' . $alat->quantity . ', denda: ' . $alat->denda . ')',
        ]);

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
        $nama = $alat->name;
        $id = $alat->id;
        $alat->delete();

        // Log aktivitas admin: hapus alat
        AdminLog::createLog([
            'admin_id' => Auth::id(),
            'action' => 'alat_dihapus',
            'module' => 'alat',
            'target_type' => Alat::class,
            'target_id' => $id,
            'description' => 'Hapus alat: ' . $nama,
        ]);
        return redirect()->route('alat.index')->with('success', 'Alat berhasil dihapus');
    }
}
