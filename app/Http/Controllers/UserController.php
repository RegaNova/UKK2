<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AdminLog;

class UserController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $peminjamanAktif = Peminjaman::where('user_id', $user->id)
            ->whereIn('status', ['approved', 'belum_kembali'])
            ->first();
        
        $jumlahPeminjaman = Peminjaman::where('user_id', $user->id)->count();
        $jumlahAlatTersedia = Alat::where('quantity', '>', 0)->count();

        return view('user.dashboard', compact('peminjamanAktif', 'jumlahPeminjaman', 'jumlahAlatTersedia'));
    }

    /**
     * Display list of available tools.
     */
    public function alat()
    {
        $alats = Alat::where('quantity', '>', 0)->with('kategori')->paginate(10);
        return view('user.alat.index', compact('alats'));
    }

    /**
     * Display user's peminjaman.
     */
    public function peminjaman()
    {
        $user = Auth::user();
        $peminjamanAktif = Peminjaman::where('user_id', $user->id)
            ->whereIn('status', ['approved', 'belum_kembali'])
            ->with('details.alat')
            ->first();
            
        $riwayatPeminjaman = Peminjaman::where('user_id', $user->id)
            ->whereIn('status', ['pending_approval', 'rejected', 'dikembalikan'])
            ->with('details.alat')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.peminjaman.index', compact('peminjamanAktif', 'riwayatPeminjaman'));
    }

    /**
     * Show the form for creating a new peminjaman.
     */
    public function createPeminjaman()
    {
        $user = Auth::user();
        
        // Cek apakah user sudah punya peminjaman aktif
        $peminjamanAktif = Peminjaman::where('user_id', $user->id)
            ->whereIn('status', ['pending_approval', 'approved', 'belum_kembali'])
            ->first();

        if ($peminjamanAktif) {
            return redirect()->route('user.peminjaman')
                ->with('warning', 'Anda sudah memiliki peminjaman yang masih aktif.');
        }

        $kategoris = Kategori::with(['alat' => function($query) {
            $query->where('quantity', '>', 0);
        }])->get();
        
        return view('user.peminjaman.create', compact('kategoris'));
    }

    /**
     * Store a new peminjaman request.
     */
    public function storePeminjaman(Request $request)
    {
        $user = Auth::user();
        
        // Cek apakah user sudah punya peminjaman aktif
        $peminjamanAktif = Peminjaman::where('user_id', $user->id)
            ->whereIn('status', ['pending_approval', 'approved', 'belum_kembali'])
            ->first();

        if ($peminjamanAktif) {
            return redirect()->route('user.peminjaman')
                ->with('warning', 'Anda sudah memiliki peminjaman yang masih aktif.');
        }

        // Validasi input - mengikuti struktur form: alat[...]
        $validated = $request->validate([
            'alat' => 'required|array|min:1',
            'alat.*.alat_id' => 'required|exists:alats,id',
            'alat.*.quantity' => 'required|integer|min:1',
            'durasi_hari' => 'required|integer|min:1|max:30',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $details = [];

        foreach ($request->alat as $alatItem) {
            $alatId = $alatItem['alat_id'];
            $jumlah = $alatItem['quantity'];
            
            $alat = Alat::findOrFail($alatId);
            
            if ($alat->quantity < $jumlah) {
                return back()->with('error', 'Stok ' . $alat->name . ' tidak mencukupi. Stok tersedia: ' . $alat->quantity)->withInput();
            }

            $details[] = [
                'alat_id' => $alatId,
                'quantity' => $jumlah,
            ];
        }

        if (empty($details)) {
            return back()->with('error', 'Pilih minimal satu alat.')->withInput();
        }

        // Buat peminjaman
        $peminjaman = Peminjaman::create([
            'user_id' => $user->id,
            'durasi_hari' => $request->durasi_hari,
            'status' => 'pending_approval',
            'keterangan' => $request->keterangan,
        ]);

        // Buat detail peminjaman untuk setiap alat
        foreach ($details as $detail) {
            $peminjaman->details()->create($detail);
        }

        // Log aktivitas (untuk pantauan admin)
        AdminLog::createLog([
            'admin_id' => $user->id, // actor id (user)
            'action' => 'peminjaman_diajukan',
            'module' => 'peminjaman',
            'target_type' => Peminjaman::class,
            'target_id' => $peminjaman->id,
            'description' => 'User mengajukan peminjaman #' . $peminjaman->id . ' dengan ' . count($details) . ' item.',
        ]);

        return redirect()->route('user.peminjaman')
            ->with('success', 'Permintaan peminjaman berhasil diajukan. Menunggu persetujuan petugas.');
    }

    /**
     * Request pengembalian.
     */
    public function requestPengembalian($id)
    {
        $user = Auth::user();
        $peminjaman = Peminjaman::where('user_id', $user->id)
            ->where('id', $id)
            ->where('status', 'approved')
            ->firstOrFail();

        $peminjaman->update([
            'status' => 'menunggu_pengembalian',
        ]);

        return redirect()->route('user.peminjaman')
            ->with('success', 'Pengembalian berhasil diajukan. Menunggu petugas untuk verifikasi.');
    }

    /**
     * Get alat by kategori (for AJAX).
     */
    public function getAlatsByKategori($kategori)
    {
        $alats = Alat::where('kategori_id', $kategori)
            ->where('quantity', '>', 0)
            ->get();

        return response()->json($alats);
    }
}
